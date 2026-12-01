<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PremiumPayment;
use App\Models\User;
use App\Services\Payments\MidtransException;
use App\Services\Payments\MidtransGateway;
use App\Services\Payments\PremiumPayments;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class PremiumPaymentController extends Controller
{
    public function __construct(
        private readonly PremiumPayments $payments,
        private readonly MidtransGateway $midtrans,
    ) {}

    public function plans(Request $request): JsonResponse
    {
        $user = $request->user();
        $plans = collect(config('premium.plans', []))
            ->map(static fn (array $plan, string $key) => [
                'key' => $key,
                'name' => $plan['name'],
                'days' => (int) $plan['days'],
                'amount' => (int) $plan['amount'],
                'description' => $plan['description'],
                'recommended' => (bool) ($plan['recommended'] ?? false),
            ])
            ->values();

        $pendingPayment = PremiumPayment::query()
            ->where('user_id', $user->id)
            ->where('status', PremiumPayment::PENDING)
            ->where('expires_at', '>', now())
            ->latest('id')
            ->first();

        return response()->json([
            'success' => true,
            'data' => [
                'payment_available' => $this->midtrans->isConfigured(),
                'is_premium' => $user->hasActivePremium(),
                'premium_until' => $user->premium_until?->toIso8601String(),
                'plans' => $plans,
                'pending_payment' => $pendingPayment ? $this->serializePayment($pendingPayment) : null,
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->role === 'pengguna', 403, 'Hanya akun pengguna yang dapat berlangganan Premium.');

        $data = $request->validate([
            'plan' => ['required', 'string', Rule::in(array_keys(config('premium.plans', [])))],
            'doctor_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        if (! $this->midtrans->isConfigured()) {
            return response()->json([
                'success' => false,
                'message' => 'Pembayaran Premium belum tersedia di server.',
            ], 503);
        }

        $doctor = isset($data['doctor_id'])
            ? User::query()
                ->where('role', 'dokter')
                ->where('doctor_verification_status', 'approved')
                ->findOrFail((int) $data['doctor_id'])
            : null;

        $payment = $this->payments->createOrResume($user, $data['plan'], $doctor)->refresh();

        return response()->json([
            'success' => true,
            'message' => 'Pesanan pembayaran berhasil disiapkan.',
            'data' => [
                'payment' => $this->serializePayment($payment),
                'snap_client_key' => config('services.midtrans.client_key'),
                'snap_script_url' => $this->midtrans->snapScriptUrl(),
            ],
        ], 201);
    }

    public function show(Request $request, PremiumPayment $payment): JsonResponse
    {
        $this->checkOwner($request, $payment);
        $user = $request->user()->fresh();

        return response()->json([
            'success' => true,
            'data' => [
                'payment' => $this->serializePayment($payment),
                'payment_available' => $this->midtrans->isConfigured(),
                'snap_client_key' => config('services.midtrans.client_key'),
                'snap_script_url' => $this->midtrans->snapScriptUrl(),
                'is_premium' => $user->hasActivePremium(),
                'premium_until' => $user->premium_until?->toIso8601String(),
            ],
        ]);
    }

    public function checkout(Request $request, PremiumPayment $payment): JsonResponse
    {
        $this->checkOwner($request, $payment);

        $validated = $request->validate([
            'payment_method' => ['nullable', 'string', 'max:40'],
        ]);
        $enabledPayments = $this->mapPaymentMethodToSnapChannels($validated['payment_method'] ?? null);

        try {
            $returnUrl = route('payments.midtrans.mobile-return', ['order_id' => $payment->order_id]);
            $checkout = $this->payments->checkout($payment, $returnUrl, $enabledPayments);
        } catch (MidtransException $exception) {
            Log::warning($exception->getMessage(), ['order_id' => $payment->order_id]);

            return response()->json([
                'success' => false,
                'message' => 'Checkout Midtrans belum bisa dibuka. Silakan coba lagi.',
            ], 503);
        }

        if ($checkout === null) {
            return response()->json([
                'success' => false,
                'message' => 'Pesanan ini tidak lagi menunggu pembayaran.',
                'data' => [
                    'payment' => $this->serializePayment($payment->fresh()),
                ],
            ], 409);
        }

        return response()->json([
            'success' => true,
            'data' => [
                'snap_token' => $this->midtrans->popupToken($checkout),
                'redirect_url' => $checkout->checkout_url,
                'return_url' => route('payments.midtrans.mobile-return', ['order_id' => $checkout->order_id]),
                'payment' => $this->serializePayment($checkout),
            ],
        ])->header('Cache-Control', 'no-store');
    }

    public function refreshStatus(Request $request, PremiumPayment $payment): JsonResponse
    {
        $this->checkOwner($request, $payment);

        try {
            $this->payments->synchronize($payment);
        } catch (MidtransException $exception) {
            Log::warning($exception->getMessage(), ['order_id' => $payment->order_id]);

            return response()->json([
                'success' => false,
                'message' => 'Status pembayaran belum bisa diperiksa. Silakan coba lagi.',
            ], 503);
        }

        $freshPayment = $payment->fresh();
        $freshUser = $request->user()->fresh();

        return response()->json([
            'success' => true,
            'message' => $freshPayment->status === PremiumPayment::PAID
                ? 'Pembayaran berhasil dikonfirmasi. Akun Premium sudah aktif.'
                : 'Status pembayaran berhasil diperbarui.',
            'data' => [
                'payment' => $this->serializePayment($freshPayment),
                'is_premium' => $freshUser->hasActivePremium(),
                'premium_until' => $freshUser->premium_until?->toIso8601String(),
            ],
        ]);
    }

    /** @return list<string> */
    private function mapPaymentMethodToSnapChannels(?string $method): array
    {
        return match ($method) {
            'qris' => ['other_qris', 'gopay'],
            'gopay' => ['gopay'],
            'shopeepay' => ['shopeepay'],
            'bca_va' => ['bca_va'],
            'bni_va' => ['bni_va'],
            'mandiri_va' => ['echannel'],
            'bri_va' => ['bri_va'],
            'permata_va' => ['permata_va'],
            'bsi_va' => ['other_va'],
            'credit_card' => ['credit_card'],
            'alfamart' => ['alfamart'],
            'indomaret' => ['indomaret'],
            'akulaku' => ['akulaku'],
            'kredivo' => ['kredivo'],
            default => [],
        };
    }

    private function checkOwner(Request $request, PremiumPayment $payment): void
    {
        abort_unless($request->user()->id === $payment->user_id, 404);
    }

    /** @return array<string, mixed> */
    private function serializePayment(PremiumPayment $payment): array
    {
        return [
            'order_id' => $payment->order_id,
            'plan' => $payment->plan,
            'plan_name' => $payment->plan_name,
            'days' => $payment->days,
            'amount' => $payment->amount,
            'status' => $payment->status ?? PremiumPayment::PENDING,
            'doctor_id' => $payment->doctor_id,
            'checkout_url' => $payment->checkout_url,
            'expires_at' => $payment->expires_at?->toIso8601String(),
            'paid_at' => $payment->paid_at?->toIso8601String(),
            'is_expired' => $payment->expires_at?->isPast() ?? false,
        ];
    }
}
