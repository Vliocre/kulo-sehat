<?php

namespace App\Http\Controllers;

use App\Models\PremiumPayment;
use App\Models\User;
use App\Services\Payments\MidtransException;
use App\Services\Payments\MidtransGateway;
use App\Services\Payments\PremiumPayments;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class PremiumPaymentController extends Controller
{
    public function __construct(
        private readonly PremiumPayments $payments,
        private readonly MidtransGateway $midtrans,
    ) {}

    public function index(Request $request): View
    {
        return view('premium.index', [
            'user' => $request->user(),
            'selectedDoctor' => $request->filled('doctor') ? $this->approvedDoctor($request->integer('doctor')) : null,
            'plans' => config('premium.plans'),
            'paymentAvailable' => $this->midtrans->isConfigured(),
            'snapClientKey' => config('services.midtrans.client_key'),
            'snapScriptUrl' => $this->midtrans->snapScriptUrl(),
            'pendingPayment' => PremiumPayment::query()
                ->where('user_id', $request->user()->id)
                ->where('status', PremiumPayment::PENDING)
                ->latest('id')->first(),
        ]);
    }

    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'plan' => ['required', 'string', Rule::in(array_keys(config('premium.plans')))],
            'doctor_id' => ['nullable', 'integer', 'exists:users,id'],
            'payment_method' => ['nullable', 'string', 'max:40'],
        ]);

        $doctor = isset($data['doctor_id']) ? $this->approvedDoctor((int) $data['doctor_id']) : null;

        if (! $this->midtrans->isConfigured()) {
            $message = 'Pembayaran Premium belum tersedia.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 503);
            }

            return back()->withErrors(['payment' => $message]);
        }

        $payment = $this->payments->createOrResume($request->user(), $data['plan'], $doctor);

        if ($request->expectsJson()) {
            try {
                $returnUrl = route('premium.register', ['cek' => $payment->order_id]);
                $channels = $this->resolveEnabledPayments($data['payment_method'] ?? null);
                $checkout = $this->payments->checkout($payment, $returnUrl, $channels);
            } catch (MidtransException $exception) {
                Log::warning($exception->getMessage(), ['order_id' => $payment->order_id]);

                return response()->json([
                    'message' => 'Pembayaran belum bisa dibuka saat ini. Silakan coba lagi atau pilih metode lain.',
                ], 503);
            }

            if ($checkout === null) {
                return response()->json([
                    'message' => 'Pesanan ini sudah kedaluwarsa atau telah diselesaikan. Muat ulang halaman untuk membuat pesanan baru.',
                ], 409);
            }

            return response()->json([
                'order_id' => $checkout->order_id,
                'snap_token' => $this->midtrans->popupToken($checkout),
                'redirect_url' => $checkout->checkout_url,
                'refresh_url' => route('premium.payments.refresh', $checkout),
            ])->header('Cache-Control', 'no-store');
        }

        return to_route('premium.payments.show', $payment);
    }

    public function show(Request $request, PremiumPayment $payment): View|RedirectResponse
    {
        $this->checkOwner($request, $payment);

        if ($request->boolean('kembali')) {
            return to_route('premium.register', ['cek' => $payment->order_id]);
        }

        return view('premium.payment', [
            'payment' => $payment,
            'paymentAvailable' => $this->midtrans->isConfigured(),
            'snapClientKey' => config('services.midtrans.client_key'),
            'snapScriptUrl' => $this->midtrans->snapScriptUrl(),
            'returnedFromCheckout' => false,
        ]);
    }

    public function checkout(Request $request, PremiumPayment $payment): RedirectResponse|JsonResponse
    {
        $this->checkOwner($request, $payment);

        try {
            $returnUrl = route('premium.payments.show', ['payment' => $payment, 'kembali' => 1]);
            $channels = $this->resolveEnabledPayments($request->input('payment_method'));
            $checkout = $this->payments->checkout($payment, $returnUrl, $channels);
        } catch (MidtransException $exception) {
            Log::warning($exception->getMessage(), ['order_id' => $payment->order_id]);
            $message = 'Checkout Midtrans belum bisa dibuka. Silakan coba lagi.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 503);
            }

            return to_route('premium.payments.show', $payment)
                ->withErrors(['payment' => $message]);
        }

        if ($request->expectsJson()) {
            if ($checkout === null) {
                return response()->json(['status_url' => route('premium.payments.show', $payment)], 409);
            }

            return response()->json([
                'snap_token' => $this->midtrans->popupToken($checkout),
                'redirect_url' => $checkout->checkout_url,
            ])->header('Cache-Control', 'no-store');
        }

        return $checkout === null ? to_route('premium.payments.show', $payment) : redirect()->away($checkout->checkout_url);
    }

    public function refreshStatus(Request $request, PremiumPayment $payment): RedirectResponse|JsonResponse
    {
        $this->checkOwner($request, $payment);

        try {
            $this->payments->synchronize($payment);
        } catch (MidtransException $exception) {
            Log::warning($exception->getMessage(), ['order_id' => $payment->order_id]);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Status pembayaran belum bisa diperiksa. Silakan coba lagi.',
                ], 503);
            }

            return to_route('premium.payments.show', $payment)
                ->withErrors(['payment' => 'Status pembayaran belum bisa diperiksa. Silakan coba lagi.']);
        }

        if ($request->expectsJson()) {
            $fresh = $payment->fresh();
            $user = $request->user()->fresh();

            return response()->json([
                'status' => $fresh->status,
                'is_premium' => $user->hasActivePremium(),
                'message' => match ($fresh->status) {
                    PremiumPayment::PAID => 'Pembayaran berhasil dikonfirmasi. Akun Helavio Plus sudah aktif.',
                    PremiumPayment::EXPIRED => 'Pesanan sebelumnya kedaluwarsa. Kamu bisa langsung membuat pembayaran baru.',
                    PremiumPayment::CANCELLED => 'Pembayaran sebelumnya dibatalkan. Kamu bisa langsung coba lagi.',
                    default => 'Pembayaran belum selesai. Pilih metode lain atau klik Bayar Sekarang lagi kapan saja.',
                },
            ])->header('Cache-Control', 'no-store');
        }

        return to_route('premium.payments.show', $payment)->with('statusChecked', true);
    }

    private function checkOwner(Request $request, PremiumPayment $payment): void
    {
        abort_unless($request->user()->id === $payment->user_id, 404);
    }

    /** @return list<string> */
    private function resolveEnabledPayments(?string $method): array
    {
        return match ($method) {
            'qris' => ['other_qris', 'gopay', 'shopeepay'],
            'bca_va' => ['bca_va'],
            'mandiri_bill', 'mandiri_va' => ['echannel'],
            'bri_va' => ['bri_va'],
            'bni_va' => ['bni_va'],
            default => [],
        };
    }

    private function approvedDoctor(int $id): User
    {
        return User::query()->where('role', 'dokter')
            ->where('doctor_verification_status', 'approved')->findOrFail($id);
    }
}
