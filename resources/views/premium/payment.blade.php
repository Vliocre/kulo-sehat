<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran Premium - Helavio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if($paymentAvailable && filled($snapClientKey) && $payment->status === \App\Models\PremiumPayment::PENDING && $payment->expires_at->isFuture())
        <script src="{{ $snapScriptUrl }}" data-client-key="{{ $snapClientKey }}" defer></script>
    @endif
</head>
<body class="min-h-screen bg-emerald-50/60 font-sans text-slate-900 antialiased">
<x-public-navbar :show-search="false" />

<main class="mx-auto max-w-2xl px-4 pb-16 pt-32 sm:px-6">
    <section class="rounded-[28px] border border-emerald-100 bg-white p-6 shadow-sm sm:p-9">
        <h1 class="text-3xl font-bold sm:text-4xl">Pembayaran Premium</h1>
        <p class="mt-4 text-sm font-semibold text-emerald-800">{{ $payment->plan_name }} · {{ $payment->days }} hari</p>
        <p class="mt-1 text-2xl font-bold">Rp{{ number_format($payment->amount, 0, ',', '.') }}</p>
        <p class="mt-3 break-all text-sm text-slate-600">Pesanan {{ $payment->order_id }}</p>

        @if($errors->has('payment'))
            <p role="alert" class="mt-6 rounded-2xl bg-rose-50 px-4 py-3 text-sm text-rose-800">{{ $errors->first('payment') }}</p>
        @endif

        @if($payment->status === \App\Models\PremiumPayment::PAID)
            <p role="status" class="mt-6 rounded-2xl bg-emerald-50 px-4 py-3 text-sm text-emerald-900">Pembayaran berhasil. Masa aktif Premium sudah diperbarui.</p>
            <a href="{{ route('doctors.index', ['doctor' => $payment->doctor_id]) }}" class="mt-5 inline-flex rounded-xl bg-emerald-800 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-900">Lanjut ke pilihan dokter</a>
        @elseif($payment->status === \App\Models\PremiumPayment::PENDING)
            <p role="status" class="mt-6 rounded-2xl bg-amber-50 px-4 py-3 text-sm text-amber-900">
                @if(!$paymentAvailable)
                    Pembayaran Premium belum tersedia.
                @elseif(session('statusChecked'))
                    Midtrans belum mengonfirmasi pembayaran. Coba periksa kembali beberapa saat lagi.
                @elseif($payment->checkout_url)
                    Menunggu konfirmasi pembayaran dari Midtrans.
                @else
                    Selesaikan pembayaran untuk mengaktifkan paket ini.
                @endif
            </p>

            @if($paymentAvailable)
                <div class="mt-5 flex flex-wrap gap-3">
                    @if($payment->expires_at->isFuture())
                        <form method="POST" action="{{ route('premium.payments.checkout', $payment) }}" data-snap-checkout>
                            @csrf
                            <button class="rounded-xl bg-emerald-800 px-5 py-3 text-sm font-bold text-white hover:bg-emerald-900 disabled:opacity-60" type="submit">
                                {{ $payment->checkout_url ? 'Lanjutkan pembayaran' : 'Pilih metode pembayaran' }}
                            </button>
                        </form>
                    @endif
                    <form id="check-payment-status" method="POST" action="{{ route('premium.payments.refresh', $payment) }}">
                        @csrf
                        <button class="rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-900 hover:bg-emerald-50" type="submit">Periksa status</button>
                    </form>
                </div>
                <p id="snap-checkout-error" role="alert" class="mt-4 rounded-2xl bg-rose-50 px-4 py-3 text-sm text-rose-800" hidden></p>
            @endif
        @else
            <p role="status" class="mt-6 rounded-2xl bg-slate-100 px-4 py-3 text-sm text-slate-700">
                {{ $payment->status === \App\Models\PremiumPayment::EXPIRED ? 'Pesanan ini kedaluwarsa.' : 'Pembayaran dibatalkan.' }} Pilih paket untuk membuat pesanan baru.
            </p>
        @endif

        <a class="mt-6 block text-sm font-semibold text-emerald-800 hover:underline" href="{{ route('premium.register', ['doctor' => $payment->doctor_id]) }}">Kembali ke pilihan paket</a>
    </section>
</main>

@if($returnedFromCheckout && $paymentAvailable && $payment->status === \App\Models\PremiumPayment::PENDING)
    <script>document.getElementById('check-payment-status').requestSubmit();</script>
@endif
</body>
</html>
