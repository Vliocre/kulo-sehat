<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PremiumPayment;
use App\Services\Payments\MidtransException;
use App\Services\Payments\PremiumPayments;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class MidtransNotificationController extends Controller
{
    public function __invoke(Request $request, PremiumPayments $payments): Response
    {
        $orderId = $request->input('order_id');

        if (! is_string($orderId) || preg_match('/^premium-[0-9a-f-]{36}$/D', $orderId) !== 1) {
            return response()->noContent();
        }

        $payment = PremiumPayment::query()->where('order_id', $orderId)->first();

        if ($payment === null) {
            return response()->noContent();
        }

        try {
            // Treat the notification as a signal and use authenticated status data from Midtrans.
            $payments->synchronize($payment);
        } catch (MidtransException $exception) {
            Log::warning($exception->getMessage(), ['order_id' => $orderId]);

            return response('Status pembayaran belum dapat diverifikasi.', 503);
        }

        return response()->noContent();
    }
}
