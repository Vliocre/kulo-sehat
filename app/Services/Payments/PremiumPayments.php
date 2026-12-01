<?php

namespace App\Services\Payments;

use App\Models\Keluhan;
use App\Models\PremiumPayment;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PremiumPayments
{
    public function __construct(private readonly MidtransGateway $midtrans) {}

    public function createOrResume(User $user, string $planKey, ?User $doctor): PremiumPayment
    {
        $plan = config("premium.plans.{$planKey}");

        return DB::transaction(function () use ($user, $doctor, $plan, $planKey) {
            User::query()->lockForUpdate()->findOrFail($user->id);

            return PremiumPayment::query()
                ->where('user_id', $user->id)
                ->where('doctor_id', $doctor?->id)
                ->where('plan', $planKey)
                ->where('status', PremiumPayment::PENDING)
                ->where('expires_at', '>', now())
                ->latest('id')
                ->first() ?? PremiumPayment::create([
                    'user_id' => $user->id,
                    'doctor_id' => $doctor?->id,
                    'order_id' => 'premium-'.Str::uuid(),
                    'plan' => $planKey,
                    'plan_name' => $plan['name'],
                    'days' => $plan['days'],
                    'amount' => $plan['amount'],
                    'expires_at' => now()->addDay(),
                ]);
        }, 3);
    }

    /** @param list<string> $enabledPayments */
    public function checkout(
        PremiumPayment $payment,
        string $returnUrl,
        array $enabledPayments = [],
    ): ?PremiumPayment {
        if ($payment->expires_at->isPast()) {
            $this->synchronize($payment);

            return null;
        }

        return DB::transaction(function () use ($payment, $returnUrl, $enabledPayments) {
            $current = PremiumPayment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($current->status !== PremiumPayment::PENDING || $current->expires_at->isPast()) {
                return null;
            }

            $channels = array_values(array_filter($enabledPayments, 'is_string'));
            $channelSig = implode(',', $channels);
            $cacheKey = "premium_checkout_channels:{$current->id}";

            if ($current->checkout_url === null) {
                $current->update($this->midtrans->createCheckout($current, $returnUrl, $channels));
                if ($channelSig !== '') {
                    Cache::put($cacheKey, $channelSig, now()->addDay());
                }

                return $current;
            }

            // Midtrans binds each order_id permanently to its initial Snap token's enabled_payments.
            // If the user switches payment method on an unpaid order, rotate to a fresh order_id.
            if ($channelSig !== '' && Cache::get($cacheKey) !== $channelSig) {
                $current->update(['status' => PremiumPayment::CANCELLED]);

                $fresh = PremiumPayment::create([
                    'user_id' => $current->user_id,
                    'doctor_id' => $current->doctor_id,
                    'order_id' => 'premium-'.Str::uuid(),
                    'plan' => $current->plan,
                    'plan_name' => $current->plan_name,
                    'days' => $current->days,
                    'amount' => $current->amount,
                    'expires_at' => now()->addDay(),
                ]);
                $fresh->update($this->midtrans->createCheckout($fresh, $returnUrl, $channels));
                Cache::put("premium_checkout_channels:{$fresh->id}", $channelSig, now()->addDay());

                return $fresh;
            }

            return $current;
        });
    }

    public function synchronize(PremiumPayment $payment): void
    {
        if ($payment->status === PremiumPayment::PAID) {
            return;
        }

        $remote = $this->midtrans->transactionStatus($payment->order_id);

        if ($remote !== null) {
            $amount = $remote['gross_amount'] ?? null;

            if (($remote['order_id'] ?? null) !== $payment->order_id
                || ($remote['currency'] ?? 'IDR') !== 'IDR'
                || (! is_int($amount) && ! is_string($amount))
                || preg_match('/^'.$payment->amount.'(?:\.0+)?$/D', (string) $amount) !== 1) {
                throw new MidtransException('ID pesanan, mata uang, atau nominal Midtrans tidak cocok.');
            }
        }

        $status = match ($remote['transaction_status'] ?? null) {
            'settlement', 'capture' => (string) ($remote['status_code'] ?? '') === '200'
                && (! isset($remote['fraud_status']) || $remote['fraud_status'] === 'accept')
                ? PremiumPayment::PAID : null,
            'expire' => PremiumPayment::EXPIRED,
            'cancel' => PremiumPayment::CANCELLED,
            null => $payment->expires_at->isPast() ? PremiumPayment::EXPIRED : null,
            // A declined attempt can be followed by a successful payment for the same Snap order.
            default => null,
        };

        if ($status === null) {
            return;
        }

        DB::transaction(function () use ($payment, $status) {
            $current = PremiumPayment::query()->lockForUpdate()->find($payment->id);

            if ($current === null || $current->status === PremiumPayment::PAID) {
                return;
            }

            if ($status === PremiumPayment::PAID) {
                $this->grantPremium($current);
                $current->paid_at = now();
            } elseif ($current->status !== PremiumPayment::PENDING) {
                return;
            }

            $current->status = $status;
            $current->save();
        }, 3);
    }

    private function grantPremium(PremiumPayment $payment): void
    {
        $user = User::query()->lockForUpdate()->findOrFail($payment->user_id);
        $startsAt = now();

        if ($user->hasActivePremium()) {
            $startsAt = $user->premium_until->copy();
        } else {
            Keluhan::query()->where('user_id', $user->id)
                ->where('jenis', 'premium')
                ->whereIn('premium_status', ['requested', 'active'])
                ->update(['premium_status' => 'paused', 'premium_ended_at' => $startsAt]);
        }

        $user->update(['premium_until' => $startsAt->addDays($payment->days)->endOfDay()]);
    }
}
