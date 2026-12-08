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
    <style>
        [x-cloak]{display:none!important}
    </style>
</head>
<body class="min-h-screen bg-[#F4F8F7] font-sans text-[#0F2623] antialiased">
<x-public-navbar />

@php
    $paymentChannels = [
        [
            'key' => 'qris',
            'name' => 'QRIS',
            'desc' => 'GoPay, OVO, DANA, ShopeePay, dan mobile banking',
            'logo' => asset('images/payments/qris.svg'),
            'logo_alt' => 'QRIS',
            'logo_class' => 'h-5',
            'partners' => [
                ['src' => asset('images/payments/gopay.webp'), 'alt' => 'GoPay', 'class' => 'h-3.5'],
                ['src' => asset('images/payments/ovo.svg'), 'alt' => 'OVO', 'class' => 'h-3'],
                ['src' => asset('images/payments/dana.svg'), 'alt' => 'DANA', 'class' => 'h-3'],
            ],
        ],
        [
            'key' => 'bca_va',
            'name' => 'BCA Virtual Account',
            'desc' => 'Verifikasi otomatis melalui m-BCA dan KlikBCA',
            'logo' => asset('images/payments/bca.svg'),
            'logo_alt' => 'BCA',
            'logo_class' => 'h-5',
            'partners' => [],
        ],
        [
            'key' => 'mandiri_bill',
            'name' => 'Mandiri Bill',
            'desc' => 'Pembayaran cepat via Livin by Mandiri',
            'logo' => asset('images/payments/mandiri.svg'),
            'logo_alt' => 'Bank Mandiri',
            'logo_class' => 'h-5',
            'partners' => [],
        ],
        [
            'key' => 'bri_va',
            'name' => 'BRI VA',
            'desc' => 'Transfer langsung via BRImo atau ATM BRI',
            'logo' => asset('images/payments/bri.svg'),
            'logo_alt' => 'BRI',
            'logo_class' => 'h-5',
            'partners' => [],
        ],
        [
            'key' => 'bni_va',
            'name' => 'BNI VA',
            'desc' => 'Pembayaran melalui wondr by BNI atau ATM BNI',
            'logo' => asset('images/payments/bni.svg'),
            'logo_alt' => 'BNI',
            'logo_class' => 'h-4',
            'partners' => [],
        ],
    ];
    $statusBadge = match ($payment->status) {
        \App\Models\PremiumPayment::PAID => ['label' => 'Lunas', 'class' => 'bg-[#ECFDF3] text-[#15803D]'],
        \App\Models\PremiumPayment::PENDING => ['label' => 'Menunggu', 'class' => 'bg-[#FFF7E6] text-[#92400E]'],
        \App\Models\PremiumPayment::EXPIRED => ['label' => 'Kedaluwarsa', 'class' => 'bg-[#F1F5F4] text-[#6E8580]'],
        default => ['label' => 'Dibatalkan', 'class' => 'bg-[#FEF2F2] text-[#DC2626]'],
    };
@endphp

<main class="py-8 sm:py-9">
    <div
        class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-0"
        x-data="{
            channels: @js($paymentChannels),
            selectedChannel: 'bca_va',
            get currentChannel() {
                return this.channels.find((c) => c.key === this.selectedChannel) || this.channels[0];
            }
        }"
    >
        {{-- SOLID TEAL HELAVIO PLUS HEADER STRIP --}}
        <section class="rounded-[20px] bg-[#0B6357] px-7 py-6 text-white sm:px-8 sm:py-7">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="inline-flex rounded-full bg-[#09544A] px-3.5 py-1 text-[11.5px] font-semibold text-white/95">Helavio Plus · Pembayaran</span>
                    <h1 class="mt-3 text-[24px] font-bold leading-snug tracking-tight text-white sm:text-[26px]">
                        Pembayaran {{ $payment->plan_name }}
                    </h1>
                    <p class="mt-1.5 break-all text-[13.5px] text-white/80">
                        Pesanan {{ $payment->order_id }} · Durasi {{ $payment->days }} hari
                    </p>
                </div>
                <span class="self-start rounded-full px-3.5 py-1 text-[12px] font-bold sm:self-center {{ $statusBadge['class'] }}">
                    {{ $statusBadge['label'] }}
                </span>
            </div>
        </section>

        @if($errors->has('payment'))
            <p role="alert" class="mt-5 rounded-[14px] border border-[#FECACA] bg-[#FEF2F2] px-5 py-3.5 text-[13.5px] font-medium text-[#DC2626]">
                {{ $errors->first('payment') }}
            </p>
        @endif

        <section class="mt-6 grid items-start gap-5 lg:grid-cols-[1.52fr_1fr]">
            {{-- LEFT COLUMN: STATUS & MIDTRANS CHANNELS --}}
            <div class="rounded-[20px] bg-white p-6 sm:p-7">
                @if($payment->status === \App\Models\PremiumPayment::PAID)
                    <div role="status" class="rounded-[14px] bg-[#ECFDF3] p-5 text-[#15803D]">
                        <h2 class="text-[17px] font-bold">Pembayaran Berhasil Diverifikasi</h2>
                        <p class="mt-1 text-[13.5px] leading-relaxed">
                            Pembayaran berhasil. Masa aktif Premium sudah diperbarui dan siap digunakan untuk konsultasi dokter.
                        </p>
                    </div>

                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a href="{{ route('doctors.index', ['doctor' => $payment->doctor_id]) }}" class="inline-flex items-center justify-center rounded-[12px] bg-[#0B6357] px-6 py-3 text-[14px] font-semibold text-white transition hover:bg-[#09544A]">
                            Lanjut ke pilihan dokter
                        </a>
                        <a href="{{ route('premium.conversations.index') }}" class="inline-flex items-center justify-center rounded-[12px] bg-[#EDF5F3] px-5 py-3 text-[14px] font-semibold text-[#0B6357] transition hover:bg-[#DCECE8]">
                            Buka Chat Premium
                        </a>
                    </div>
                @elseif($payment->status === \App\Models\PremiumPayment::PENDING)
                    <h2 class="text-[18px] font-bold text-[#0F2623]">Pilih Metode Pembayaran</h2>
                    <p class="mt-1 text-[13px] text-[#6E8580]">Aktivasi otomatis segera setelah pembayaran terverifikasi.</p>

                    <p role="status" class="mt-4 rounded-[12px] bg-[#FFF7E6] px-4 py-3 text-[13px] font-medium text-[#92400E]">
                        @if(!$paymentAvailable)
                            Pembayaran Premium belum tersedia.
                        @elseif(session('statusChecked'))
                            Pembayaran belum terkonfirmasi. Coba periksa kembali beberapa saat lagi.
                        @elseif($payment->checkout_url)
                            Menunggu konfirmasi pembayaran.
                        @else
                            Selesaikan pembayaran untuk mengaktifkan paket ini.
                        @endif
                    </p>

                    <div class="mt-5 space-y-3" role="radiogroup" aria-label="Metode pembayaran">
                        @foreach($paymentChannels as $channel)
                            <button
                                type="button"
                                role="radio"
                                :aria-checked="selectedChannel === '{{ $channel['key'] }}'"
                                @click="selectedChannel = '{{ $channel['key'] }}'"
                                :class="selectedChannel === '{{ $channel['key'] }}' ? 'border-[#0B6357] bg-[#EDF5F3]' : 'border-[#DCE8E5] bg-white hover:border-[#0B6357]/40'"
                                class="flex w-full items-center justify-between gap-3 rounded-[14px] border-[1.5px] px-4 py-3.5 text-left transition"
                            >
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <span
                                        :class="selectedChannel === '{{ $channel['key'] }}' ? 'border-[#0B6357] bg-[#0B6357]' : 'border-[#DCE8E5] bg-white'"
                                        class="flex h-[18px] w-[18px] shrink-0 items-center justify-center rounded-full border-2 transition"
                                    >
                                        <span x-show="selectedChannel === '{{ $channel['key'] }}'" class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                    </span>
                                    <span class="flex h-10 w-[76px] shrink-0 items-center justify-center rounded-[10px] border border-[#DCE8E5]/90 bg-white px-2 py-1.5">
                                        <img src="{{ $channel['logo'] }}" alt="{{ $channel['logo_alt'] }}" class="{{ $channel['logo_class'] }} w-auto max-w-full object-contain" loading="lazy">
                                    </span>
                                    <div class="min-w-0">
                                        <p
                                            :class="selectedChannel === '{{ $channel['key'] }}' ? 'text-[#0B6357]' : 'text-[#0F2623]'"
                                            class="text-[14px] font-bold"
                                        >{{ $channel['name'] }}</p>
                                        <p class="mt-0.5 text-[12.5px] text-[#6E8580]">{{ $channel['desc'] }}</p>
                                        @if(!empty($channel['partners']))
                                            <div class="mt-2 flex flex-wrap items-center gap-1.5">
                                                @foreach($channel['partners'] as $partner)
                                                    <span class="inline-flex h-6 items-center rounded-[6px] border border-[#DCE8E5]/80 bg-white px-2">
                                                        <img src="{{ $partner['src'] }}" alt="{{ $partner['alt'] }}" class="{{ $partner['class'] }} w-auto object-contain" loading="lazy">
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <span
                                    x-show="selectedChannel === '{{ $channel['key'] }}'"
                                    x-cloak
                                    class="shrink-0 text-[12.5px] font-bold text-[#0B6357]"
                                >Dipilih</span>
                            </button>
                        @endforeach
                    </div>
                @else
                    <div role="status" class="rounded-[14px] bg-[#F4F8F7] p-5 text-[#425C57]">
                        <h2 class="text-[17px] font-bold text-[#0F2623]">
                            {{ $payment->status === \App\Models\PremiumPayment::EXPIRED ? 'Pesanan Kedaluwarsa' : 'Pembayaran Dibatalkan' }}
                        </h2>
                        <p class="mt-1 text-[13.5px] leading-relaxed">
                            {{ $payment->status === \App\Models\PremiumPayment::EXPIRED ? 'Pesanan ini kedaluwarsa.' : 'Pembayaran dibatalkan.' }} Pilih paket untuk membuat pesanan baru.
                        </p>
                    </div>
                    <div class="mt-5">
                        <a href="{{ route('premium.register', ['doctor' => $payment->doctor_id]) }}" class="inline-flex items-center justify-center rounded-[12px] bg-[#0B6357] px-6 py-3 text-[14px] font-semibold text-white transition hover:bg-[#09544A]">
                            Pilih Paket Baru
                        </a>
                    </div>
                @endif
            </div>

            {{-- RIGHT COLUMN: ORDER SUMMARY & SNAP ACTIONS --}}
            <div class="rounded-[20px] bg-white p-6 sm:p-7">
                <h2 class="text-[18px] font-bold text-[#0F2623]">Ringkasan Pesanan</h2>
                <div class="my-4 border-t border-[#DCE8E5]"></div>

                <dl class="space-y-3 text-[13.5px]">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-[#6E8580]">Paket</dt>
                        <dd class="font-semibold text-[#0F2623]">{{ $payment->plan_name }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-[#6E8580]">Durasi aktif</dt>
                        <dd class="font-medium text-[#0F2623]">{{ $payment->days }} hari</dd>
                    </div>
                    @if($payment->status === \App\Models\PremiumPayment::PENDING)
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#6E8580]">Metode</dt>
                            <dd class="font-medium text-[#0F2623]" x-text="currentChannel.name">BCA Virtual Account</dd>
                        </div>
                    @endif
                    <div class="flex items-start justify-between gap-3">
                        <dt class="shrink-0 text-[#6E8580]">ID Pesanan</dt>
                        <dd class="break-all text-right font-mono text-[12px] text-[#425C57]">{{ $payment->order_id }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-[#6E8580]">Harga paket</dt>
                        <dd class="font-medium text-[#0F2623]">Rp{{ number_format($payment->amount, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-[#6E8580]">Biaya layanan</dt>
                        <dd class="font-semibold text-[#15803D]">Gratis</dd>
                    </div>
                </dl>

                <div class="my-5 border-t border-[#DCE8E5]"></div>

                <div class="flex items-center justify-between gap-3">
                    <span class="text-[15px] font-bold text-[#0F2623]">Total Pembayaran</span>
                    <strong class="text-[22px] font-extrabold text-[#0B6357]">Rp{{ number_format($payment->amount, 0, ',', '.') }}</strong>
                </div>

                @if($payment->status === \App\Models\PremiumPayment::PENDING && $paymentAvailable)
                    <div class="mt-5 space-y-2.5">
                        @if($payment->expires_at->isFuture())
                            <form method="POST" action="{{ route('premium.payments.checkout', $payment) }}" data-snap-checkout>
                                @csrf
                                <button
                                    type="submit"
                                    class="w-full rounded-[12px] bg-[#0B6357] px-5 py-3.5 text-[14px] font-semibold text-white transition hover:bg-[#09544A] disabled:opacity-60"
                                >
                                    {{ $payment->checkout_url ? 'Lanjutkan Pembayaran' : 'Bayar Sekarang' }}
                                </button>
                            </form>
                        @endif
                        <form id="check-payment-status" method="POST" action="{{ route('premium.payments.refresh', $payment) }}">
                            @csrf
                            <button
                                type="submit"
                                class="w-full rounded-[12px] bg-[#EDF5F3] px-5 py-3 text-[13.5px] font-semibold text-[#0B6357] transition hover:bg-[#DCECE8]"
                            >
                                Cek Status Pembayaran
                            </button>
                        </form>
                    </div>
                    <p id="snap-checkout-error" role="alert" class="mt-4 rounded-[12px] bg-[#FEF2F2] px-4 py-3 text-[13px] font-medium text-[#DC2626]" hidden></p>
                @endif

                <a href="{{ route('premium.register', ['doctor' => $payment->doctor_id]) }}" class="mt-5 block text-center text-[13px] font-semibold text-[#0B6357] transition hover:underline">
                    Kembali ke pilihan paket
                </a>
            </div>
        </section>
    </div>
</main>

<x-ai-orb />

@if($returnedFromCheckout && $paymentAvailable && $payment->status === \App\Models\PremiumPayment::PENDING)
    <script>document.getElementById('check-payment-status').requestSubmit();</script>
@endif
</body>
</html>
