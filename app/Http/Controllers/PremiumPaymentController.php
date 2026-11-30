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
            'pendingPayment' => PremiumPayment::query()
                ->where('user_id', $request->user()->id)
                ->where('status', PremiumPayment::PENDING)
                ->latest('id')->first(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'plan' => ['required', 'string', Rule::in(array_keys(config('premium.plans')))],
            'doctor_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $doctor = isset($data['doctor_id']) ? $this->approvedDoctor((int) $data['doctor_id']) : null;

        if (! $this->midtrans->isConfigured()) {
            return back()->withErrors(['payment' => 'Pembayaran Premium belum tersedia.']);
        }

        $payment = $this->payments->createOrResume($request->user(), $data['plan'], $doctor);

        return to_route('premium.payments.show', $payment);
    }

    public function show(Request $request, PremiumPayment $payment): View
    {
        $this->checkOwner($request, $payment);

        return view('premium.payment', [
            'payment' => $payment,
            'paymentAvailable' => $this->midtrans->isConfigured(),
            'snapClientKey' => config('services.midtrans.client_key'),
            'snapScriptUrl' => $this->midtrans->snapScriptUrl(),
            'returnedFromCheckout' => $request->boolean('kembali'),
        ]);
    }

    public function checkout(Request $request, PremiumPayment $payment): RedirectResponse|JsonResponse
    {
        $this->checkOwner($request, $payment);

        try {
            $returnUrl = route('premium.payments.show', ['payment' => $payment, 'kembali' => 1]);
            $checkout = $this->payments->checkout($payment, $returnUrl);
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

    public function refreshStatus(Request $request, PremiumPayment $payment): RedirectResponse
    {
        $this->checkOwner($request, $payment);

        try {
            $this->payments->synchronize($payment);
        } catch (MidtransException $exception) {
            Log::warning($exception->getMessage(), ['order_id' => $payment->order_id]);

            return to_route('premium.payments.show', $payment)
                ->withErrors(['payment' => 'Status pembayaran belum bisa diperiksa. Silakan coba lagi.']);
        }

        return to_route('premium.payments.show', $payment)->with('statusChecked', true);
    }

    private function checkOwner(Request $request, PremiumPayment $payment): void
    {
        abort_unless($request->user()->id === $payment->user_id, 404);
    }

    private function approvedDoctor(int $id): User
    {
        return User::query()->where('role', 'dokter')
            ->where('doctor_verification_status', 'approved')->findOrFail($id);
    }
}
