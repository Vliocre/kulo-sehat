<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Buat dan Aktifkan Akun Premium - Helavio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(!empty($paymentAvailable) && !empty($snapClientKey) && !empty($snapScriptUrl))
        <script src="{{ $snapScriptUrl }}" data-client-key="{{ $snapClientKey }}" defer></script>
    @endif
    <style>
        [x-cloak]{display:none!important}
    </style>
</head>
<body class="min-h-screen bg-[#F4F8F7] font-sans text-[#0F2623] antialiased">
<x-public-navbar />

@php
    $planMeta = [];
    $defaultTaglines = [
        'monthly' => 'Chat dokter umum & spesialis tanpa antre',
        'quarterly' => 'Pilihan paling hemat untuk pemantauan kesehatan keluarga',
        'yearly' => 'Prioritas respons dokter & arsip rekam chat',
    ];
    foreach ($plans as $planKey => $planItem) {
        $planMeta[$planKey] = [
            'name' => $planItem['name'],
            'days' => (int) $planItem['days'],
            'amount' => (int) $planItem['amount'],
            'formattedAmount' => 'Rp' . number_format($planItem['amount'], 0, ',', '.'),
            'description' => $planItem['description'] ?? '',
            'recommended' => !empty($planItem['recommended']),
            'tagline' => $defaultTaglines[$planKey] ?? 'Chat privat, foto terenkripsi, dan arsip rekam chat',
        ];
    }
    $defaultPlanKey = array_key_exists('quarterly', $planMeta) ? 'quarterly' : array_key_first($planMeta);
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
    $doctorInitials = $selectedDoctor
        ? strtoupper(collect(explode(' ', trim($selectedDoctor->name)))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode(''))
        : '';
@endphp

<main class="py-8 sm:py-9">
    <div
        class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-0"
        x-data="{
            plans: @js($planMeta),
            channels: @js($paymentChannels),
            activePlan: @js($defaultPlanKey),
            selectedChannel: 'bca_va',
            get currentPlan() {
                return this.plans[this.activePlan] || Object.values(this.plans)[0];
            },
            get currentChannel() {
                return this.channels.find((c) => c.key === this.selectedChannel) || this.channels[0];
            }
        }"
    >
        {{-- SOLID TEAL HELAVIO PLUS HEADER STRIP --}}
        <section class="rounded-[20px] bg-[#0B6357] px-7 py-6 text-white sm:px-8 sm:py-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div class="max-w-3xl">
                    <span class="inline-flex rounded-full bg-[#09544A] px-3.5 py-1 text-[11.5px] font-semibold text-white/95">Helavio Plus</span>
                    <h1 class="mt-3 text-[24px] font-bold leading-snug tracking-tight text-white sm:text-[26px]">
                        Konsultasi langsung dokter terverifikasi tanpa batas antrean
                    </h1>
                    <p class="mt-1.5 text-[13.5px] text-white/80">
                        Chat privat &amp; foto · Sinkron web &amp; Android · Pembayaran aman &amp; instan
                    </p>
                </div>

                @if($selectedDoctor)
                    <div class="inline-flex items-center gap-3 self-start rounded-[14px] bg-[#09544A] px-4 py-3 lg:self-auto">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-[13px] font-bold text-[#0B6357]">{{ $doctorInitials }}</span>
                        <div class="min-w-0">
                            <span class="block text-[11.5px] text-white/75">Dokter pilihan Anda</span>
                            <strong class="block truncate text-[14px] font-semibold text-white">{{ $selectedDoctor->name }}</strong>
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- STATUS & VALIDATION BANNERS --}}
        @if($errors->any())
            <div class="mt-5 rounded-[14px] border border-[#FECACA] bg-[#FEF2F2] px-5 py-3.5 text-[13.5px] text-[#DC2626]">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        @if(!$paymentAvailable && !$errors->has('payment'))
            <p class="mt-5 rounded-[14px] border border-[#FDE68A] bg-[#FFF7E6] px-5 py-3.5 text-[13.5px] font-medium text-[#92400E]" role="status">
                Pembayaran Premium belum tersedia.
            </p>
        @endif

        @if($pendingPayment)
            <div class="mt-5 flex flex-wrap items-center justify-between gap-3 rounded-[14px] bg-white px-5 py-3.5 text-[13.5px] text-[#0F2623]">
                <span class="flex items-center gap-2.5">
                    <span class="rounded-full bg-[#FFF7E6] px-2.5 py-0.5 text-[11.5px] font-bold text-[#92400E]">Menunggu</span>
                    <span><strong>{{ $pendingPayment->plan_name }}</strong> menunggu konfirmasi pembayaran.</span>
                </span>
                <button type="button"
                        data-inline-refresh="{{ route('premium.payments.refresh', $pendingPayment) }}"
                        class="font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                    Cek status &rarr;
                </button>
            </div>
        @endif

        @if($user->hasActivePremium())
            <div class="mt-5 flex flex-col gap-1.5 rounded-[14px] border border-[#DCE8E5] bg-[#EDF5F3] px-5 py-3.5 text-[13.5px] text-[#0F2623] sm:flex-row sm:items-center sm:justify-between">
                <div><strong>Akun Anda sudah Premium.</strong> Masa aktif saat ini sampai {{ $user->premium_until->translatedFormat('d M Y') }}.</div>
                <span class="font-semibold text-[#0B6357]">Paket baru akan menambah masa aktif.</span>
            </div>
        @endif

        {{-- 3-COLUMN FLAT WHITE PLAN CARDS --}}
        <section class="mt-6 grid gap-5 lg:grid-cols-3">
            @foreach($plans as $key => $plan)
                @php
                    $tagline = $planMeta[$key]['tagline'];
                @endphp
                <article
                    role="button"
                    tabindex="0"
                    @click="activePlan = '{{ $key }}'"
                    @keydown.enter.prevent="activePlan = '{{ $key }}'"
                    @keydown.space.prevent="activePlan = '{{ $key }}'"
                    :class="activePlan === '{{ $key }}' ? 'border-[#0B6357]' : 'border-transparent hover:border-[#DCE8E5]'"
                    class="flex cursor-pointer flex-col rounded-[20px] border-2 bg-white p-6 transition focus:outline-none focus:ring-2 focus:ring-[#0B6357]/30"
                >
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="text-[15.5px] font-bold text-[#0F2623]">{{ $plan['name'] }}</h2>
                        @if(!empty($plan['recommended']))
                            <span class="rounded-full bg-[#FFF7E6] px-3 py-1 text-[11.5px] font-bold text-[#92400E]">Hemat 12%</span>
                        @endif
                    </div>

                    <div class="mt-3 flex items-baseline gap-1.5">
                        <strong
                            :class="activePlan === '{{ $key }}' ? 'text-[#0B6357]' : 'text-[#0F2623]'"
                            class="text-[30px] font-extrabold leading-none tracking-tight transition"
                        >Rp{{ number_format($plan['amount'], 0, ',', '.') }}</strong>
                        <span class="text-[13.5px] text-[#6E8580]">/ {{ $plan['days'] }} hari</span>
                    </div>

                    <p class="mt-3.5 min-h-[42px] flex-1 text-[13.5px] leading-[1.55] text-[#425C57]">
                        {{ $plan['description'] }}
                    </p>

                    <div class="mt-5 pt-1">
                        <span
                            x-show="activePlan === '{{ $key }}'"
                            x-cloak
                            class="inline-flex rounded-[10px] bg-[#EDF5F3] px-3.5 py-1.5 text-[12.5px] font-bold text-[#0B6357]"
                        >Paket Dipilih</span>
                        <p
                            x-show="activePlan !== '{{ $key }}'"
                            class="text-[12.5px] font-semibold text-[#0B6357]"
                        >{{ $tagline }}</p>
                    </div>
                </article>
            @endforeach
        </section>

        {{-- 2-COLUMN CHECKOUT SECTION --}}
        <section class="mt-6 grid items-start gap-5 lg:grid-cols-[1.52fr_1fr]">
            {{-- LEFT: PAYMENT METHOD SELECTION --}}
            <div class="rounded-[20px] bg-white p-6 sm:p-7">
                <h2 class="text-[18px] font-bold text-[#0F2623]">Pilih Metode Pembayaran</h2>
                <p class="mt-1 text-[13px] text-[#6E8580]">Aktivasi otomatis segera setelah pembayaran terverifikasi.</p>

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
            </div>

            {{-- RIGHT: ORDER SUMMARY & SUBMIT --}}
            <div class="rounded-[20px] bg-white p-6 sm:p-7">
                <h2 class="text-[18px] font-bold text-[#0F2623]">Ringkasan Pesanan</h2>
                <div class="my-4 border-t border-[#DCE8E5]"></div>

                <dl class="space-y-3 text-[13.5px]">
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-[#6E8580]">Paket</dt>
                        <dd class="font-semibold text-[#0F2623]" x-text="currentPlan.name">{{ $planMeta[$defaultPlanKey]['name'] }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-[#6E8580]">Durasi aktif</dt>
                        <dd class="font-medium text-[#0F2623]" x-text="currentPlan.days + ' hari'">{{ $planMeta[$defaultPlanKey]['days'] }} hari</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-[#6E8580]">Metode</dt>
                        <dd class="font-medium text-[#0F2623]" x-text="currentChannel.name">BCA Virtual Account</dd>
                    </div>
                    @if($selectedDoctor)
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-[#6E8580]">Dokter pilihan</dt>
                            <dd class="font-medium text-[#0F2623]">{{ $selectedDoctor->name }}</dd>
                        </div>
                    @endif
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-[#6E8580]">Harga paket</dt>
                        <dd class="font-medium text-[#0F2623]" x-text="currentPlan.formattedAmount">{{ $planMeta[$defaultPlanKey]['formattedAmount'] }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <dt class="text-[#6E8580]">Biaya layanan</dt>
                        <dd class="font-semibold text-[#15803D]">Gratis</dd>
                    </div>
                </dl>

                <div class="my-5 border-t border-[#DCE8E5]"></div>

                <div class="flex items-center justify-between gap-3">
                    <span class="text-[15px] font-bold text-[#0F2623]">Total Pembayaran</span>
                    <strong class="text-[22px] font-extrabold text-[#0B6357]" x-text="currentPlan.formattedAmount">{{ $planMeta[$defaultPlanKey]['formattedAmount'] }}</strong>
                </div>

                <p id="inline-pay-status" class="mt-4 hidden rounded-[12px] px-4 py-3 text-[13px] font-medium"></p>

                <form id="premium-pay-form" method="POST" action="{{ route('premium.activate') }}" class="mt-5">
                    @csrf
                    <input type="hidden" name="plan" :value="activePlan" value="{{ $defaultPlanKey }}">
                    <input type="hidden" name="payment_method" :value="selectedChannel" value="bca_va">
                    @if($selectedDoctor)
                        <input type="hidden" name="doctor_id" value="{{ $selectedDoctor->id }}">
                    @endif
                    <button
                        id="premium-pay-submit"
                        type="submit"
                        @disabled(!$paymentAvailable)
                        class="w-full rounded-[12px] bg-[#0B6357] px-5 py-3.5 text-[14px] font-semibold text-white transition hover:bg-[#09544A] disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        Bayar Sekarang
                    </button>
                </form>

                <button
                    type="button"
                    id="inline-refresh-btn"
                    data-inline-refresh="{{ $pendingPayment ? route('premium.payments.refresh', $pendingPayment) : '' }}"
                    class="{{ $pendingPayment ? '' : 'hidden ' }}mt-2.5 w-full rounded-[12px] bg-[#EDF5F3] px-5 py-3 text-[13.5px] font-semibold text-[#0B6357] transition hover:bg-[#DCECE8]"
                >
                    Cek Status Pembayaran
                </button>
                @if(!$pendingPayment)
                    <a id="inline-doctors-link" href="{{ route('doctors.index') }}" class="mt-2.5 flex w-full items-center justify-center rounded-[12px] bg-[#EDF5F3] px-5 py-3 text-[13.5px] font-semibold text-[#0B6357] transition hover:bg-[#DCECE8]">
                        Lihat Daftar Dokter
                    </a>
                @endif
            </div>
        </section>
    </div>
</main>

<x-ai-orb />

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('premium-pay-form');
    const btn = document.getElementById('premium-pay-submit');
    const statusEl = document.getElementById('inline-pay-status');
    const refreshBtn = document.getElementById('inline-refresh-btn');
    const doctorsLink = document.getElementById('inline-doctors-link');
    if (!form || !btn) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const originalBtnText = btn.textContent.trim();

    const syncRefreshControls = (refreshUrl) => {
        if (!refreshUrl) return;
        document.querySelectorAll('[data-inline-refresh]').forEach((el) => {
            el.setAttribute('data-inline-refresh', refreshUrl);
        });
        if (refreshBtn) {
            refreshBtn.setAttribute('data-inline-refresh', refreshUrl);
            refreshBtn.classList.remove('hidden');
        }
        if (doctorsLink) {
            doctorsLink.classList.add('hidden');
        }
    };

    const showStatus = (msg, tone = 'error') => {
        if (!statusEl) return;
        statusEl.textContent = msg;
        statusEl.className = 'mt-4 rounded-[12px] px-4 py-3 text-[13px] font-medium ' + (
            tone === 'success'
                ? 'bg-[#ECFDF3] text-[#15803D]'
                : tone === 'warning'
                    ? 'bg-[#FFF7E6] text-[#92400E]'
                    : 'bg-[#FEF2F2] text-[#DC2626]'
        );
    };

    const checkStatusInPlace = async (refreshUrl, triggerBtn = null) => {
        if (!refreshUrl) return;
        const prevText = triggerBtn ? triggerBtn.textContent.trim() : null;
        if (triggerBtn) {
            triggerBtn.disabled = true;
            triggerBtn.textContent = 'Memeriksa status...';
        }
        try {
            const res = await fetch(refreshUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken,
                },
                credentials: 'same-origin',
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                showStatus(data.message || 'Status pembayaran belum bisa diperiksa.', 'error');
                return;
            }
            if (data.status === 'paid' || data.is_premium) {
                showStatus(data.message || 'Pembayaran berhasil! Akun Helavio Plus sudah aktif.', 'success');
                setTimeout(() => window.location.reload(), 1200);
            } else {
                showStatus(data.message || 'Pembayaran belum selesai. Kamu bisa memilih metode lain atau klik Bayar Sekarang lagi.', 'warning');
            }
        } catch (_) {
            showStatus('Koneksi terputus saat memeriksa status pembayaran.', 'error');
        } finally {
            if (triggerBtn && prevText !== null) {
                triggerBtn.disabled = false;
                triggerBtn.textContent = prevText;
            }
        }
    };

    document.querySelectorAll('[data-inline-refresh]').forEach((el) => {
        el.addEventListener('click', () => {
            checkStatusInPlace(el.getAttribute('data-inline-refresh'), el);
        });
    });

    form.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (statusEl) statusEl.classList.add('hidden');

        btn.disabled = true;
        btn.textContent = 'Menyiapkan pembayaran...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: new FormData(form),
                credentials: 'same-origin',
            });

            const data = await response.json().catch(() => ({}));

            if (!response.ok) {
                showStatus(data.message || 'Pembayaran belum bisa dibuka saat ini. Silakan coba lagi.', 'error');
                return;
            }

            if (data.refresh_url) {
                syncRefreshControls(data.refresh_url);
            }

            if (window.snap && typeof window.snap.pay === 'function' && data.snap_token) {
                const refreshUrl = data.refresh_url;
                window.snap.pay(data.snap_token, {
                    onSuccess: () => checkStatusInPlace(refreshUrl),
                    onPending: () => checkStatusInPlace(refreshUrl),
                    onError: () => showStatus('Pembayaran gagal diproses. Silakan coba metode lain.', 'error'),
                    onClose: () => {
                        showStatus('Pembayaran dibatalkan atau belum diselesaikan. Kamu bisa pilih metode lain dan klik Bayar Sekarang lagi.', 'warning');
                    },
                });
                return;
            }

            if (data.redirect_url) {
                window.location.assign(data.redirect_url);
                return;
            }

            showStatus('Tautan pembayaran tidak tersedia. Silakan coba lagi.', 'error');
        } catch (_) {
            showStatus('Koneksi terputus saat menyiapkan pembayaran. Silakan coba lagi.', 'error');
        } finally {
            btn.disabled = false;
            btn.textContent = originalBtnText;
        }
    });
});
</script>
</body>
</html>
