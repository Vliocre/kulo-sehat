@extends('layouts.app')

@section('title', 'Kalkulator BMI')

@section('content')
    @php
        $bmiResult = session('bmi_result');
        $latestHistory = isset($weightHistories) && $weightHistories->isNotEmpty() ? $weightHistories->first() : null;

        $displayBmi = $bmiResult['bmi'] ?? ($latestHistory ? round((float) $latestHistory->bmi, 1) : null);
        $displayHeight = old('tinggi', $latestHistory ? (float) $latestHistory->height : null);
        $displayWeight = old('berat', $latestHistory ? (float) $latestHistory->weight : null);
        $displayGender = old('gender', 'Pria');

        $rawCategory = $bmiResult['category'] ?? ($latestHistory->bmi_category ?? null);

        $categoryMeta = match ($rawCategory) {
            'Kurus' => [
                'badge' => 'Berat Kurang',
                'badge_bg' => 'bg-[#DBEAFE] text-[#1D4ED8]',
                'slug' => 'kurus',
                'key' => 'kurus',
                'tips' => [
                    'Tambahkan asupan kalori padat gizi dari protein hewani, kacang-kacangan, dan karbohidrat kompleks.',
                    'Makan lebih sering dalam porsi kecil 5 hingga 6 kali sehari agar kebutuhan energi terpenuhi.',
                    'Lakukan latihan kekuatan ringan secara rutin untuk membangun massa otot secara sehat.',
                ],
            ],
            'Ideal' => [
                'badge' => 'Berat Ideal',
                'badge_bg' => 'bg-[#D8F5E3] text-[#0B6357]',
                'slug' => 'ideal',
                'key' => 'ideal',
                'tips' => [
                    'Pertahankan pola makan seimbang dengan protein cukup dan sayur harian.',
                    'Lakukan aktivitas fisik sedang minimal 150 menit setiap minggu.',
                    'Cek ulang berat badan sebulan sekali dan pantau kualitas tidur.',
                ],
            ],
            'Gemuk' => [
                'badge' => 'Berat Berlebih',
                'badge_bg' => 'bg-[#FEF3C7] text-[#92400E]',
                'slug' => 'gemuk',
                'key' => 'gemuk',
                'tips' => [
                    'Kurangi minuman manis dan camilan olahan, lalu perbanyak serat dari sayur serta buah segar.',
                    'Targetkan aktivitas aerobik seperti jalan cepat atau bersepeda minimal 30 menit per hari.',
                    'Pantau porsi makan harian dan hindari makan besar menjelang jam tidur.',
                ],
            ],
            'Obesitas' => [
                'badge' => 'Obesitas',
                'badge_bg' => 'bg-[#FEE2E2] text-[#B91C1C]',
                'slug' => 'obesitas',
                'key' => 'obesitas',
                'tips' => [
                    'Konsultasikan rencana penurunan berat badan bertahap bersama dokter atau ahli gizi.',
                    'Mulai olahraga berdampak rendah seperti jalan santai atau berenang untuk menjaga sendi.',
                    'Periksa rutin tekanan darah, gula darah, dan profil lipid untuk mencegah komplikasi.',
                ],
            ],
            default => [
                'badge' => 'Siap Dihitung',
                'badge_bg' => 'bg-white/20 text-white',
                'slug' => 'ideal',
                'key' => null,
                'tips' => [
                    'Pertahankan pola makan seimbang dengan protein cukup dan sayur harian.',
                    'Lakukan aktivitas fisik sedang minimal 150 menit setiap minggu.',
                    'Cek ulang berat badan sebulan sekali dan pantau kualitas tidur.',
                ],
            ],
        };

        $articleSlug = $bmiResult['article_slug'] ?? $categoryMeta['slug'];

        $idealMin = null;
        $idealMax = null;
        if ($displayHeight && (float) $displayHeight > 0) {
            $hMeters = ((float) $displayHeight) / 100;
            $idealMin = number_format(18.5 * $hMeters * $hMeters, 1);
            $idealMax = number_format(24.9 * $hMeters * $hMeters, 1);
        }

        // Compute marker position (%) across the 4 equal visual segments:
        // [0..25%]: <18.5 (12..18.5), [25..50%]: 18.5..24.9, [50..75%]: 25..29.9, [75..100%]: 30..40
        $markerPercent = null;
        if ($displayBmi !== null) {
            $b = (float) $displayBmi;
            if ($b < 18.5) {
                $markerPercent = max(4, min(23, (($b - 12) / (18.5 - 12)) * 25));
            } elseif ($b < 25) {
                $markerPercent = 25 + (($b - 18.5) / (25 - 18.5)) * 25;
            } elseif ($b < 30) {
                $markerPercent = 50 + (($b - 25) / (30 - 25)) * 25;
            } else {
                $markerPercent = min(96, 75 + (($b - 30) / 10) * 25);
            }
        }
    @endphp

    <x-public-navbar />

    <div class="relative z-10 min-h-screen bg-transparent pb-4">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0 pt-9 space-y-7">

            {{-- Page Header --}}
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#0B6357]">
                    ALAT KESEHATAN
                </p>
                <h1 class="mt-1.5 text-[28px] sm:text-[32px] font-bold text-[#0F2623] tracking-[-0.02em] leading-tight">
                    Kalkulator Indeks Massa Tubuh (BMI)
                </h1>
                <p class="mt-2 text-[14.5px] text-[#425C57]">
                    Hitung kategori berat badan ideal berdasarkan tinggi, berat, dan usia untuk panduan kesehatan harian.
                </p>
            </div>

            {{-- 2-Column Main Cards --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">

                {{-- LEFT CARD: Input Form --}}
                <div class="bg-white rounded-[20px] p-6 sm:p-8">
                    <div>
                        <h2 class="text-[20px] font-bold text-[#0F2623]">Data Tubuh</h2>
                        <p class="mt-1 text-[13px] text-[#6E8580]">Masukkan data terkini untuk hasil perhitungan yang akurat.</p>
                    </div>

                    @if (session('success'))
                        <div class="mt-4 rounded-[12px] bg-[#EDF5F3] px-4 py-3 text-[13px] font-medium text-[#0B6357]">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="mt-4 rounded-[12px] bg-[#FEF2F2] px-4 py-3 text-[13px] font-medium text-[#DC2626]">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('kalkulator') }}"
                          x-data="{ gender: '{{ $displayGender }}' }"
                          class="mt-6 space-y-5">
                        @csrf

                        {{-- Jenis Kelamin Segmented Toggle --}}
                        <div>
                            <span class="block text-[13px] font-semibold text-[#0F2623] mb-2">Jenis Kelamin</span>
                            <div class="grid grid-cols-2 gap-1 rounded-[12px] bg-[#EDF5F3] p-1">
                                <label class="cursor-pointer">
                                    <input type="radio"
                                           name="gender"
                                           value="Pria"
                                           x-model="gender"
                                           class="sr-only"
                                           {{ $displayGender === 'Pria' ? 'checked' : '' }}>
                                    <span :class="gender === 'Pria' ? 'bg-white text-[#0B6357] font-semibold' : 'text-[#425C57] font-medium hover:text-[#0F2623]'"
                                          class="flex items-center justify-center rounded-[9px] py-2.5 text-[13.5px] transition">
                                        Laki-laki
                                    </span>
                                </label>
                                <label class="cursor-pointer">
                                    <input type="radio"
                                           name="gender"
                                           value="Wanita"
                                           x-model="gender"
                                           class="sr-only"
                                           {{ $displayGender === 'Wanita' ? 'checked' : '' }}>
                                    <span :class="gender === 'Wanita' ? 'bg-white text-[#0B6357] font-semibold' : 'text-[#425C57] font-medium hover:text-[#0F2623]'"
                                          class="flex items-center justify-center rounded-[9px] py-2.5 text-[13.5px] transition">
                                        Perempuan
                                    </span>
                                </label>
                            </div>
                        </div>

                        {{-- Tinggi Badan --}}
                        <div>
                            <label for="tinggi" class="block text-[13px] font-semibold text-[#0F2623] mb-2">Tinggi Badan</label>
                            <div class="flex items-center h-[48px] rounded-[12px] border border-[#DCE8E5] bg-white px-4 focus-within:border-[#0B6357] focus-within:ring-1 focus-within:ring-[#0B6357] transition">
                                <input type="number"
                                       step="0.1"
                                       min="1"
                                       max="250"
                                       id="tinggi"
                                       name="tinggi"
                                       value="{{ $displayHeight }}"
                                       placeholder="172"
                                       required
                                       class="w-full border-0 p-0 bg-transparent text-[15px] font-semibold text-[#0F2623] placeholder-[#94A8A4] focus:ring-0">
                                <span class="text-[13px] font-medium text-[#6E8580] shrink-0 ms-2">cm</span>
                            </div>
                        </div>

                        {{-- Berat Badan --}}
                        <div>
                            <label for="berat" class="block text-[13px] font-semibold text-[#0F2623] mb-2">Berat Badan</label>
                            <div class="flex items-center h-[48px] rounded-[12px] border border-[#DCE8E5] bg-white px-4 focus-within:border-[#0B6357] focus-within:ring-1 focus-within:ring-[#0B6357] transition">
                                <input type="number"
                                       step="0.1"
                                       min="1"
                                       max="300"
                                       id="berat"
                                       name="berat"
                                       value="{{ $displayWeight }}"
                                       placeholder="66"
                                       required
                                       class="w-full border-0 p-0 bg-transparent text-[15px] font-semibold text-[#0F2623] placeholder-[#94A8A4] focus:ring-0">
                                <span class="text-[13px] font-medium text-[#6E8580] shrink-0 ms-2">kg</span>
                            </div>
                        </div>

                        {{-- Usia --}}
                        <div>
                            <label for="usia" class="block text-[13px] font-semibold text-[#0F2623] mb-2">Usia</label>
                            <div class="flex items-center h-[48px] rounded-[12px] border border-[#DCE8E5] bg-white px-4 focus-within:border-[#0B6357] focus-within:ring-1 focus-within:ring-[#0B6357] transition">
                                <input type="number"
                                       min="1"
                                       max="120"
                                       id="usia"
                                       name="usia"
                                       value="{{ old('usia') }}"
                                       placeholder="27"
                                       class="w-full border-0 p-0 bg-transparent text-[15px] font-semibold text-[#0F2623] placeholder-[#94A8A4] focus:ring-0">
                                <span class="text-[13px] font-medium text-[#6E8580] shrink-0 ms-2">tahun</span>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full rounded-[12px] bg-[#0B6357] py-3.5 text-[14.5px] font-semibold text-white hover:bg-[#09544A] transition">
                            Hitung BMI
                        </button>
                    </form>

                    {{-- Quiet Clinical Note --}}
                    <div class="mt-5 rounded-[12px] bg-[#EDF5F3] px-4 py-3.5">
                        <p class="text-[12px] leading-[1.55] text-[#425C57]">
                            Catatan: BMI adalah indikator awal dan tidak menggantikan evaluasi komposisi tubuh dari dokter.
                        </p>
                    </div>
                </div>

                {{-- RIGHT CARD: Result, Scale, Recommendations, Alice AI --}}
                <div id="resultCard" class="bg-white rounded-[20px] p-6 sm:p-8">
                    {{-- Solid Teal Score Block --}}
                    <div class="rounded-[16px] bg-[#0B6357] p-6 text-white">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.12em] text-[#9ED6CD]">
                            SKOR BMI ANDA
                        </p>
                        <div class="mt-2.5 flex items-center gap-4 flex-wrap">
                            <span id="bmiValue" class="text-[44px] font-bold leading-none tracking-[-0.02em] text-white">
                                {{ $displayBmi !== null ? number_format((float) $displayBmi, 1) : '--' }}
                            </span>
                            <span id="kategori"
                                  class="inline-flex items-center rounded-full px-3.5 py-1 text-[12.5px] font-bold {{ $categoryMeta['badge_bg'] }}">
                                {{ $categoryMeta['badge'] }}
                            </span>
                        </div>
                        <p id="idealRangeText" class="mt-3.5 text-[13px] text-white/80">
                            @if ($idealMin && $idealMax)
                                Rentang berat ideal untuk tinggi {{ rtrim(rtrim(number_format((float) $displayHeight, 1, '.', ''), '0'), '.') }} cm: {{ $idealMin }} - {{ $idealMax }} kg
                            @else
                                Masukkan tinggi dan berat badan untuk melihat rentang berat ideal Anda.
                            @endif
                        </p>
                    </div>

                    {{-- Skala Kategori BMI --}}
                    <div class="mt-6 pb-5 border-b border-[#DCE8E5]">
                        <h3 class="text-[13.5px] font-bold text-[#0F2623] mb-3.5">Skala Kategori BMI</h3>

                        <div class="relative">
                            <div class="grid grid-cols-4 gap-1.5">
                                <div class="h-2.5 rounded-full bg-[#2563EB]"></div>
                                <div class="h-2.5 rounded-full bg-[#15803D]"></div>
                                <div class="h-2.5 rounded-full bg-[#D97706]"></div>
                                <div class="h-2.5 rounded-full bg-[#DC2626]"></div>
                            </div>
                            <span id="bmiMarker"
                                  style="left: {{ $markerPercent !== null ? number_format($markerPercent, 1, '.', '') . '%' : '37.5%' }};"
                                  class="{{ $markerPercent !== null ? '' : 'hidden' }} absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-4 h-4 rounded-full bg-[#0B6357] border-[2.5px] border-white transition-all duration-300"></span>
                        </div>

                        <div class="mt-2.5 grid grid-cols-4 gap-1.5 text-[11px]">
                            <span id="scaleLabelKurus" class="{{ $categoryMeta['key'] === 'kurus' ? 'font-bold text-[#2563EB]' : 'text-[#6E8580]' }}">
                                Kurus (&lt;18.5)
                            </span>
                            <span id="scaleLabelIdeal" class="{{ $categoryMeta['key'] === 'ideal' ? 'font-bold text-[#15803D]' : 'text-[#6E8580]' }}">
                                Ideal (18.5-24.9)
                            </span>
                            <span id="scaleLabelGemuk" class="{{ $categoryMeta['key'] === 'gemuk' ? 'font-bold text-[#D97706]' : 'text-[#6E8580]' }}">
                                Berlebih (25-29.9)
                            </span>
                            <span id="scaleLabelObesitas" class="{{ $categoryMeta['key'] === 'obesitas' ? 'font-bold text-[#DC2626]' : 'text-[#6E8580]' }}">
                                Obesitas (&gt;=30)
                            </span>
                        </div>
                    </div>

                    {{-- Rekomendasi Harian --}}
                    <div class="mt-5">
                        <h3 class="text-[13.5px] font-bold text-[#0F2623] mb-3">Rekomendasi Harian</h3>
                        <ul id="recommendationsList" class="space-y-2.5 text-[13px] leading-[1.55] text-[#425C57]">
                            @foreach ($categoryMeta['tips'] as $tip)
                                <li class="flex items-start gap-2.5">
                                    <span class="mt-2 h-1.5 w-1.5 rounded-full bg-[#0B6357] shrink-0"></span>
                                    <span>{{ $tip }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <div class="mt-4">
                            <a id="articleCta"
                               href="{{ $displayBmi !== null ? route('articles.public.index', ['category' => $articleSlug, 'from' => 'kalkulator']) : route('articles.public.index') }}"
                               class="inline-flex items-center gap-1.5 text-[12.5px] font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                                <span>{{ $rawCategory ? 'Baca Artikel Kategori ' . $rawCategory : 'Lihat Artikel Kesehatan' }}</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    {{-- Alice AI CTA Box --}}
                    <div class="mt-6 rounded-[14px] bg-[#EDF5F3] px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <p class="text-[13.5px] font-bold text-[#0F2623]">Ingin rencana nutrisi personal?</p>
                            <p id="alicePromptText" class="mt-0.5 text-[12px] text-[#425C57]">
                                @if ($displayBmi !== null)
                                    Diskusikan hasil BMI {{ number_format((float) $displayBmi, 1) }} ini bersama Alice AI.
                                @else
                                    Diskusikan target berat badan dan pola makan harianmu bersama Alice AI.
                                @endif
                            </p>
                        </div>
                        <a href="{{ Auth::check() ? route('ai-assistant.index') : route('login') }}"
                           class="shrink-0 inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-4 py-2.5 text-[13px] font-semibold text-white hover:bg-[#09544A] transition">
                            Tanya Alice AI
                        </a>
                    </div>
                </div>
            </div>

            {{-- Riwayat Berat Badan Card --}}
            <div class="bg-white rounded-[20px] p-6 sm:p-8">
                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#0B6357]">RIWAYAT BERAT BADAN</p>
                        <h2 class="mt-1 text-[20px] font-bold text-[#0F2623]">Catatan BMI Terbaru</h2>
                    </div>
                    @guest
                        <a href="{{ route('login') }}"
                           class="inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-4 py-2.5 text-[13px] font-semibold text-white hover:bg-[#09544A] transition">
                            Masuk untuk menyimpan
                        </a>
                    @endguest
                </div>

                <div class="mt-5 overflow-x-auto">
                    @auth
                        @if (isset($weightHistories) && $weightHistories->isNotEmpty())
                            <table class="w-full min-w-[620px] text-left text-[13.5px]">
                                <thead>
                                    <tr class="border-b border-[#DCE8E5] text-[11px] font-bold uppercase tracking-[0.1em] text-[#6E8580]">
                                        <th class="py-3 pr-4">Tanggal</th>
                                        <th class="py-3 pr-4">Tinggi</th>
                                        <th class="py-3 pr-4">Berat</th>
                                        <th class="py-3 pr-4">BMI</th>
                                        <th class="py-3">Kategori</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#DCE8E5]">
                                    @foreach ($weightHistories as $history)
                                        <tr>
                                            <td class="py-3.5 pr-4 text-[#425C57]">
                                                {{ \Carbon\Carbon::parse($history->recorded_at)->isoFormat('D MMM YYYY, HH:mm') }}
                                            </td>
                                            <td class="py-3.5 pr-4 font-semibold text-[#0F2623]">
                                                {{ number_format($history->height, 0) }} cm
                                            </td>
                                            <td class="py-3.5 pr-4 font-semibold text-[#0F2623]">
                                                {{ number_format($history->weight, 1) }} kg
                                            </td>
                                            <td class="py-3.5 pr-4 font-bold text-[#0B6357]">
                                                {{ number_format($history->bmi, 1) }}
                                            </td>
                                            <td class="py-3.5 text-[#425C57]">
                                                {{ $history->bmi_category }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="rounded-[12px] bg-[#EDF5F3] px-4 py-5 text-[13.5px] text-[#425C57]">
                                Belum ada riwayat. Isi formulir di atas lalu klik Hitung BMI untuk menyimpan catatan pertama Anda.
                            </div>
                        @endif
                    @else
                        <div class="rounded-[12px] bg-[#EDF5F3] px-4 py-5 text-[13.5px] text-[#425C57]">
                            Kalkulator dapat digunakan semua pengunjung. Masuk ke akun Helavio untuk menyimpan riwayat berat badan secara otomatis.
                        </div>
                    @endauth
                </div>
            </div>

        </div>
    </div>

    <x-site-footer />

    <script>
        function hitungBMI() {
            const tinggiInput = document.getElementById('tinggi');
            const beratInput = document.getElementById('berat');
            const tinggiCm = parseFloat(tinggiInput?.value || '');
            const beratKg = parseFloat(beratInput?.value || '');

            if (!tinggiCm || !beratKg || tinggiCm <= 0 || beratKg <= 0) {
                return;
            }

            const tinggiM = tinggiCm / 100;
            const bmiNum = beratKg / (tinggiM * tinggiM);
            const bmiFixed = bmiNum.toFixed(1);
            const idealMin = (18.5 * tinggiM * tinggiM).toFixed(1);
            const idealMax = (24.9 * tinggiM * tinggiM).toFixed(1);

            let badge = 'Berat Ideal';
            let badgeClass = 'bg-[#D8F5E3] text-[#0B6357]';
            let kategoriLabel = 'Ideal';
            let articleSlug = 'ideal';
            let activeKey = 'ideal';
            let markerPct = 37.5;
            let tips = [
                'Pertahankan pola makan seimbang dengan protein cukup dan sayur harian.',
                'Lakukan aktivitas fisik sedang minimal 150 menit setiap minggu.',
                'Cek ulang berat badan sebulan sekali dan pantau kualitas tidur.'
            ];

            if (bmiNum < 18.5) {
                badge = 'Berat Kurang';
                badgeClass = 'bg-[#DBEAFE] text-[#1D4ED8]';
                kategoriLabel = 'Kurus';
                articleSlug = 'kurus';
                activeKey = 'kurus';
                markerPct = Math.max(4, Math.min(23, ((bmiNum - 12) / (18.5 - 12)) * 25));
                tips = [
                    'Tambahkan asupan kalori padat gizi dari protein hewani, kacang-kacangan, dan karbohidrat kompleks.',
                    'Makan lebih sering dalam porsi kecil 5 hingga 6 kali sehari agar kebutuhan energi terpenuhi.',
                    'Lakukan latihan kekuatan ringan secara rutin untuk membangun massa otot secara sehat.'
                ];
            } else if (bmiNum < 25) {
                markerPct = 25 + ((bmiNum - 18.5) / (25 - 18.5)) * 25;
            } else if (bmiNum < 30) {
                badge = 'Berat Berlebih';
                badgeClass = 'bg-[#FEF3C7] text-[#92400E]';
                kategoriLabel = 'Gemuk';
                articleSlug = 'gemuk';
                activeKey = 'gemuk';
                markerPct = 50 + ((bmiNum - 25) / (30 - 25)) * 25;
                tips = [
                    'Kurangi minuman manis dan camilan olahan, lalu perbanyak serat dari sayur serta buah segar.',
                    'Targetkan aktivitas aerobik seperti jalan cepat atau bersepeda minimal 30 menit per hari.',
                    'Pantau porsi makan harian dan hindari makan besar menjelang jam tidur.'
                ];
            } else {
                badge = 'Obesitas';
                badgeClass = 'bg-[#FEE2E2] text-[#B91C1C]';
                kategoriLabel = 'Obesitas';
                articleSlug = 'obesitas';
                activeKey = 'obesitas';
                markerPct = Math.min(96, 75 + ((bmiNum - 30) / 10) * 25);
                tips = [
                    'Konsultasikan rencana penurunan berat badan bertahap bersama dokter atau ahli gizi.',
                    'Mulai olahraga berdampak rendah seperti jalan santai atau berenang untuk menjaga sendi.',
                    'Periksa rutin tekanan darah, gula darah, dan profil lipid untuk mencegah komplikasi.'
                ];
            }

            const bmiValueEl = document.getElementById('bmiValue');
            const kategoriEl = document.getElementById('kategori');
            const idealRangeEl = document.getElementById('idealRangeText');
            const markerEl = document.getElementById('bmiMarker');
            const recsEl = document.getElementById('recommendationsList');
            const articleCtaEl = document.getElementById('articleCta');
            const alicePromptEl = document.getElementById('alicePromptText');

            if (bmiValueEl) bmiValueEl.textContent = bmiFixed;
            if (kategoriEl) {
                kategoriEl.textContent = badge;
                kategoriEl.className = 'inline-flex items-center rounded-full px-3.5 py-1 text-[12.5px] font-bold ' + badgeClass;
            }
            if (idealRangeEl) {
                idealRangeEl.textContent = 'Rentang berat ideal untuk tinggi ' + tinggiCm + ' cm: ' + idealMin + ' - ' + idealMax + ' kg';
            }
            if (markerEl) {
                markerEl.style.left = markerPct.toFixed(1) + '%';
                markerEl.classList.remove('hidden');
            }

            const labelMap = {
                kurus: ['scaleLabelKurus', 'font-bold text-[#2563EB]'],
                ideal: ['scaleLabelIdeal', 'font-bold text-[#15803D]'],
                gemuk: ['scaleLabelGemuk', 'font-bold text-[#D97706]'],
                obesitas: ['scaleLabelObesitas', 'font-bold text-[#DC2626]']
            };

            Object.entries(labelMap).forEach(([key, [id, activeClass]]) => {
                const el = document.getElementById(id);
                if (el) el.className = key === activeKey ? activeClass : 'text-[#6E8580]';
            });

            if (recsEl) {
                recsEl.innerHTML = tips.map((tip) => (
                    '<li class="flex items-start gap-2.5">' +
                        '<span class="mt-2 h-1.5 w-1.5 rounded-full bg-[#0B6357] shrink-0"></span>' +
                        '<span>' + tip + '</span>' +
                    '</li>'
                )).join('');
            }

            if (articleCtaEl) {
                articleCtaEl.href = "{{ route('articles.public.index') }}" + '?category=' + articleSlug + '&from=kalkulator';
                const ctaSpan = articleCtaEl.querySelector('span');
                if (ctaSpan) ctaSpan.textContent = 'Baca Artikel Kategori ' + kategoriLabel;
            }

            if (alicePromptEl) {
                alicePromptEl.textContent = 'Diskusikan hasil BMI ' + bmiFixed + ' ini bersama Alice AI.';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            const tinggiInput = document.getElementById('tinggi');
            const beratInput = document.getElementById('berat');

            [tinggiInput, beratInput].forEach(function (input) {
                if (input) {
                    input.addEventListener('input', hitungBMI);
                }
            });
        });
    </script>
@endsection
