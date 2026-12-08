<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="aos-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Helavio</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    >
    <style>
        [x-cloak] { display: none !important; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        .hospital-map {
            height: 400px;
            min-height: 340px;
            width: 100%;
        }

        .hospital-map__status[data-tone="loading"] {
            background-color: #EDF5F3;
            color: #0B6357;
        }
        .hospital-map__status[data-tone="success"] {
            background-color: #ECFDF3;
            color: #15803D;
        }
        .hospital-map__status[data-tone="error"] {
            background-color: #FEF2F2;
            color: #DC2626;
        }

        .hospital-map__list-item {
            background-color: transparent;
            border-radius: 12px;
            transition: background-color 150ms ease;
        }
        .hospital-map__list-item:hover,
        .hospital-map__list-item:focus-visible {
            background-color: #F4F8F7;
            outline: none;
        }
        .hospital-map__list-item.is-active {
            background-color: #EDF5F3;
        }

        .hospital-map__skeleton {
            background-color: #EDF5F3;
            animation: aliceShimmer 1.4s ease-in-out infinite;
        }

        /* Helavio Green Map Theme */
        .helavio-map .leaflet-container,
        .leaflet-container.helavio-map {
            font-family: inherit;
            background: #DFF0EA;
        }
        .helavio-map .leaflet-tile-pane {
            filter: grayscale(100%) sepia(34%) hue-rotate(124deg) saturate(1.75) brightness(1.01) contrast(1.06);
        }
        .helavio-map .leaflet-control-zoom {
            border: 1px solid #DCE8E5 !important;
            border-radius: 12px !important;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(11, 99, 87, 0.14) !important;
            margin-top: 12px !important;
            margin-right: 12px !important;
        }
        .helavio-map .leaflet-control-zoom a {
            width: 34px !important;
            height: 34px !important;
            line-height: 34px !important;
            color: #0B6357 !important;
            background-color: rgba(255, 255, 255, 0.96) !important;
            font-weight: 700 !important;
            font-size: 16px !important;
            border-bottom-color: #DCE8E5 !important;
            transition: background-color 150ms ease, color 150ms ease;
        }
        .helavio-map .leaflet-control-zoom a:hover {
            background-color: #EDF5F3 !important;
            color: #09544A !important;
        }
        .helavio-map .leaflet-control-attribution {
            display: none !important;
        }
        .leaflet-popup-content-wrapper {
            border-radius: 16px;
            border: 1px solid #DCE8E5;
            box-shadow: 0 14px 32px rgba(11, 99, 87, 0.16);
        }
        .leaflet-popup-tip {
            box-shadow: none;
            border: 1px solid #DCE8E5;
        }
        .leaflet-popup-content {
            margin: 13px 15px;
            min-width: 220px;
        }
        .hospital-popup__link {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            margin-top: 4px;
            padding: 6px 12px;
            border-radius: 9px;
            background-color: #0B6357;
            color: #FFFFFF !important;
            font-weight: 600;
            text-decoration: none;
            transition: background-color 150ms ease;
        }
        .hospital-popup__link:hover {
            background-color: #09544A;
            text-decoration: none;
        }

        .hospital-marker,
        .user-marker {
            background: transparent;
            border: 0;
        }
        .hospital-marker__pin {
            position: relative;
            width: 30px;
            height: 30px;
            border-radius: 9999px;
            background-color: #0B6357;
            border: 2.5px solid #FFFFFF;
            box-shadow: 0 6px 14px rgba(11, 99, 87, 0.34);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #FFFFFF;
            transition: transform 160ms ease, background-color 160ms ease;
        }
        .hospital-marker__pin:hover {
            transform: scale(1.1);
            background-color: #09544A;
        }
        @keyframes helavioUserPulse {
            0%   { transform: scale(1); opacity: 0.55; }
            100% { transform: scale(2.4); opacity: 0; }
        }
        .user-marker__wrap {
            position: relative;
            width: 22px;
            height: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .user-marker__pulse {
            position: absolute;
            inset: 2px;
            border-radius: 9999px;
            background-color: #10B981;
            animation: helavioUserPulse 2.1s cubic-bezier(0.22, 1, 0.36, 1) infinite;
        }
        .user-marker__pin {
            position: relative;
            width: 15px;
            height: 15px;
            border-radius: 9999px;
            background-color: #0B6357;
            border: 3px solid #FFFFFF;
            box-shadow: 0 4px 12px rgba(11, 99, 87, 0.38);
        }

        @media (prefers-reduced-motion: reduce) {
            .hospital-map__skeleton,
            .user-marker__pulse {
                animation: none !important;
            }
        }
    </style>
</head>
<body class="bg-[#F4F8F7] text-[#0F2623] font-sans antialiased min-h-screen flex flex-col">

    <x-public-navbar />

    @php
        $ageRangeLabels = [
            'bayi' => 'Bayi (0 - 5 tahun)',
            'remaja' => 'Remaja (12 - 18 tahun)',
            'dewasa' => 'Dewasa (19 - 59 tahun)',
            'lansia' => 'Lansia (60+ tahun)',
        ];

        $rawGuideCategories = !empty($topicCategories)
            ? $topicCategories
            : [
                'bayi' => 'Bayi',
                'remaja' => 'Remaja',
                'dewasa' => 'Dewasa',
                'lansia' => 'Lansia',
            ];

        $ageSubtitles = [
            'bayi' => '0 - 5 tahun',
            'remaja' => '12 - 18 tahun',
            'dewasa' => '19 - 59 tahun',
            'lansia' => '60+ tahun',
        ];

        $orderedSlugs = ['bayi', 'remaja', 'dewasa', 'lansia'];
        $guideCategories = [];
        foreach ($orderedSlugs as $orderedSlug) {
            if (array_key_exists($orderedSlug, $rawGuideCategories)) {
                $guideCategories[$orderedSlug] = $rawGuideCategories[$orderedSlug];
            }
        }
        foreach ($rawGuideCategories as $slug => $label) {
            if (!array_key_exists($slug, $guideCategories)) {
                $guideCategories[$slug] = $label;
            }
        }

        $diseases = [
            ['name' => 'Stroke', 'slug' => 'stroke', 'category' => 'dewasa', 'desc' => 'Kenali tanda FAST dan penanganan darurat dalam jam emas.'],
            ['name' => 'Demam', 'slug' => 'demam', 'category' => 'dewasa', 'desc' => 'Pantau suhu tubuh, hidrasi, dan kapan perlu periksa dokter.'],
            ['name' => 'Hipertensi', 'slug' => 'hipertensi', 'category' => 'dewasa', 'desc' => 'Kelola tekanan darah harian lewat pola makan dan aktivitas.'],
            ['name' => 'Diabetes', 'slug' => 'diabetes', 'category' => 'dewasa', 'desc' => 'Pahami kontrol gula darah serta pencegahan komplikasi dini.'],
            ['name' => 'GERD', 'slug' => 'gerd', 'category' => 'dewasa', 'desc' => 'Atasi refluks asam lambung dengan kebiasaan makan teratur.'],
            ['name' => 'Asma', 'slug' => 'asma', 'category' => 'dewasa', 'desc' => 'Kenali pemicu sesak, mengi, serta penggunaan inhaler kontrol.'],
            ['name' => 'Migrain', 'slug' => 'migrain', 'category' => 'dewasa', 'desc' => 'Sakit kepala berdenyut, sensitif cahaya; cukup tidur dan hidrasi.'],
            ['name' => 'Anemia', 'slug' => 'anemia', 'category' => 'dewasa', 'desc' => 'Lemas dan pucat; cek kadar hemoglobin serta asupan zat besi.'],
            ['name' => 'Diare', 'slug' => 'diare', 'category' => 'dewasa', 'desc' => 'Jaga cairan oralit dan waspadai tanda dehidrasi berat.'],
        ];
    @endphp

    <main class="flex-1 py-7 pb-12">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0 space-y-6">

            {{-- Hero Section (Solid #0B6357) --}}
            <section class="relative z-20 rounded-[24px] bg-[#0B6357] px-6 py-8 sm:px-9 sm:py-10 lg:px-11 lg:py-11 text-white">
                <div class="grid lg:grid-cols-[1.3fr_0.85fr] gap-8 lg:gap-10 items-center">
                    <div>
                        <span class="inline-flex items-center rounded-full bg-[#09544A] px-3.5 py-1.5 text-xs font-semibold text-[#D6EAE6]">
                            Panduan &amp; Artikel
                        </span>
                        <h1 class="mt-4 text-3xl sm:text-[34px] lg:text-[38px] font-bold leading-[1.18] tracking-tight text-white">
                            Konsultasi Kesehatan dengan Ahli, Kapan Saja, Di Mana Saja
                        </h1>
                        <p class="mt-3.5 text-sm sm:text-[15px] leading-relaxed text-[#D6EAE6] max-w-xl">
                            Akses panduan medis tepercaya, artikel pilihan dokter, dan layanan kesehatan terdekat dalam satu tempat.
                        </p>
                        <div class="mt-6 flex flex-wrap items-center gap-3">
                            <a href="#artikel"
                               class="inline-flex items-center justify-center rounded-[10px] bg-white px-5 py-2.5 text-sm font-semibold text-[#0B6357] hover:bg-[#EDF5F3] transition">
                                Lihat Artikel
                            </a>
                            <a href="{{ route('topics.all') }}"
                               class="inline-flex items-center justify-center rounded-[10px] bg-[#09544A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#07443C] transition">
                                Lihat Panduan
                            </a>
                        </div>
                    </div>

                    {{-- Right Inner Box (#09544A) --}}
                    <div class="rounded-[18px] bg-[#09544A] p-5 sm:p-6">
                        <p class="block text-sm font-semibold text-white">
                            Pilih Kategori Panduan
                        </p>
                        <p class="mt-1 text-xs text-[#BBDAD4]">
                            Sesuaikan panduan penyakit dengan rentang usia
                        </p>

                        {{-- Custom Animated Helavio Dropdown --}}
                        <div x-data="{ open: false, activeSlug: 'dewasa', activeLabel: 'Dewasa', activeRange: '19 - 59 tahun' }"
                             @click.away="open = false"
                             @keydown.escape.window="open = false"
                             class="relative mt-3.5">
                            <button type="button"
                                    id="topic-category-select"
                                    @click="open = !open"
                                    :aria-expanded="open"
                                    class="w-full flex items-center justify-between gap-3 rounded-[12px] bg-white px-4 py-3 text-left transition hover:bg-[#F7FBFA] focus:outline-none">
                                <span class="flex items-center gap-2 min-w-0">
                                    <span class="text-[13.5px] font-semibold text-[#0F2623] truncate" x-text="activeLabel">Dewasa</span>
                                    <span x-show="activeRange"
                                          class="rounded-full bg-[#EDF5F3] px-2.5 py-0.5 text-[11px] font-medium text-[#0B6357] shrink-0"
                                          x-text="activeRange">19 - 59 tahun</span>
                                </span>
                                <svg class="w-4 h-4 text-[#6E8580] shrink-0 transition-transform duration-200"
                                     :class="{ 'rotate-180 text-[#0B6357]': open }"
                                     fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19 9-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="open"
                                 x-cloak
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 -translate-y-1.5 scale-[0.98]"
                                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                 x-transition:leave-end="opacity-0 -translate-y-1 scale-[0.98]"
                                 class="absolute left-0 right-0 top-full mt-2 z-50 rounded-[14px] bg-white p-1.5 shadow-[0_14px_34px_rgba(6,54,48,0.24)]">
                                @foreach($guideCategories as $slug => $label)
                                    @php $range = $ageSubtitles[$slug] ?? ''; @endphp
                                    <a href="{{ route('topics.all') . '#category-' . $slug }}"
                                       @click="activeSlug = '{{ $slug }}'; activeLabel = '{{ $label }}'; activeRange = '{{ $range }}'; open = false"
                                       :class="activeSlug === '{{ $slug }}' ? 'bg-[#EDF5F3] text-[#0B6357]' : 'text-[#0F2623] hover:bg-[#F4F8F7]'"
                                       class="flex items-center justify-between gap-3 rounded-[10px] px-3 py-2.5 transition">
                                        <span class="flex items-center gap-2.5 min-w-0">
                                            <span class="text-[13.5px] font-semibold truncate">{{ $label }}</span>
                                            @if($range !== '')
                                                <span class="text-[11.5px] font-medium text-[#6E8580] shrink-0">{{ $range }}</span>
                                            @endif
                                        </span>
                                        <svg x-show="activeSlug === '{{ $slug }}'"
                                             class="w-4 h-4 text-[#0B6357] shrink-0"
                                             fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <svg x-show="activeSlug !== '{{ $slug }}'"
                                             class="w-3.5 h-3.5 text-[#9BB4AE] shrink-0"
                                             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-3.5 flex flex-wrap gap-2">
                            @foreach($guideCategories as $slug => $label)
                                <a href="{{ route('categories.show', $slug) }}"
                                   class="inline-flex items-center rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $slug === 'dewasa' ? 'bg-white text-[#0B6357] hover:bg-[#EDF5F3]' : 'bg-[#0B6357] text-[#D6EAE6] hover:bg-white hover:text-[#0B6357]' }}">
                                    {{ $label }}
                                </a>
                            @endforeach
                        </div>

                        <a href="{{ route('topics.all') }}"
                           class="mt-4 inline-flex items-center gap-1 text-xs font-medium text-[#D6EAE6] hover:text-white transition">
                            Buka semua topik panduan
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>
            </section>

            {{-- Keluhan Premium Strip (Solid #09544A) --}}
            <section class="rounded-[20px] bg-[#09544A] px-6 py-6 sm:px-9 sm:py-7 lg:px-11 text-white">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-[#0B6357] px-3 py-1 text-[11px] font-semibold text-[#D6EAE6]">
                                Keluhan Premium
                            </span>
                            <span class="inline-flex items-center rounded-full bg-white/10 px-2.5 py-1 text-[11px] font-medium text-[#D6EAE6]">
                                {{ auth()->user()->hasActivePremium() ? 'Premium aktif' : 'Helavio Plus' }}
                            </span>
                        </div>
                        <h2 class="mt-2.5 text-xl sm:text-[22px] font-bold leading-snug text-white">
                            Berkomunikasi lebih leluasa dengan dokter pilihan
                        </h2>
                        <div class="mt-2.5 flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs font-medium text-[#BBDAD4]">
                            <span>&#10003; Chat berkelanjutan</span>
                            <span>&#10003; Lampiran privat</span>
                            <span>&#10003; Riwayat tersimpan</span>
                        </div>
                    </div>

                    <div class="shrink-0">
                        @if($activePremiumConsultation)
                            <a href="{{ route('premium.conversations.show', $activePremiumConsultation) }}"
                               class="inline-flex items-center justify-center rounded-[10px] bg-white px-6 py-3 text-sm font-semibold text-[#0B6357] hover:bg-[#EDF5F3] transition whitespace-nowrap">
                                Buka konsultasi aktif
                            </a>
                        @else
                            <a href="{{ route('premium.register') }}"
                               class="inline-flex items-center justify-center rounded-[10px] bg-white px-6 py-3 text-sm font-semibold text-[#0B6357] hover:bg-[#EDF5F3] transition whitespace-nowrap">
                                Buat Akun Helavio Plus
                            </a>
                        @endif
                    </div>
                </div>
            </section>

            {{-- Peta Layanan Terdekat (Flat White Card) --}}
            <section id="peta-faskes" data-aos-disabled class="rounded-[24px] bg-white p-6 sm:p-8">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-xl sm:text-[22px] font-bold text-[#0F2623]">
                            Peta Layanan Terdekat
                        </h2>
                        <p class="mt-1 text-sm text-[#6E8580]">
                            Temukan rumah sakit dan klinik di sekitar Anda
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <span
                            data-map-status
                            data-tone="loading"
                            class="hospital-map__status inline-flex items-center rounded-full px-3.5 py-1.5 text-xs font-semibold"
                        >
                            Menyiapkan peta layanan terdekat...
                        </span>
                        <button
                            type="button"
                            data-map-refresh
                            class="inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#09544A] transition"
                        >
                            Gunakan Lokasi Saya
                        </button>
                    </div>
                </div>

                <div class="mt-6 grid lg:grid-cols-[0.86fr_1.14fr] gap-6 items-start">
                    {{-- Left Column: 3 Metric Tiles + Hospital List --}}
                    <div>
                        <div class="grid grid-cols-3 gap-3">
                            <div class="rounded-[14px] bg-[#EDF5F3] px-3.5 py-3">
                                <p class="text-[11px] font-medium text-[#6E8580]">Lokasi Aktif</p>
                                <p data-map-location class="mt-1 text-sm font-bold text-[#0F2623] truncate">Mendeteksi...</p>
                            </div>
                            <div class="rounded-[14px] bg-[#EDF5F3] px-3.5 py-3">
                                <p class="text-[11px] font-medium text-[#6E8580]">Rumah Sakit</p>
                                <p data-map-count class="mt-1 text-sm font-bold text-[#0F2623]">0 tersedia</p>
                            </div>
                            <div class="rounded-[14px] bg-[#EDF5F3] px-3.5 py-3">
                                <p class="text-[11px] font-medium text-[#6E8580]">Terdekat</p>
                                <p data-map-nearest class="mt-1 text-sm font-bold text-[#0B6357] truncate">Belum tersedia</p>
                            </div>
                        </div>

                        <div data-hospital-list class="mt-4 divide-y divide-[#EDF5F3]">
                            <div class="py-2"><div class="hospital-map__skeleton h-[64px] rounded-[12px]"></div></div>
                            <div class="py-2"><div class="hospital-map__skeleton h-[64px] rounded-[12px]"></div></div>
                            <div class="py-2"><div class="hospital-map__skeleton h-[64px] rounded-[12px]"></div></div>
                        </div>
                    </div>

                    {{-- Right Column: Helavio Green Styled Leaflet Map --}}
                    <div class="helavio-map relative overflow-hidden rounded-[20px] border border-[#DCE8E5] bg-[#DFF0EA] shadow-[0_10px_28px_rgba(11,99,87,0.08)]">
                        <div class="pointer-events-none absolute left-3 top-3 z-[500] inline-flex items-center gap-2 rounded-full border border-[#DCE8E5] bg-white/95 px-3.5 py-1.5 text-[11.5px] font-bold text-[#0B6357] shadow-[0_6px_16px_rgba(11,99,87,0.12)] backdrop-blur-sm">
                            <span class="h-2 w-2 rounded-full bg-[#10B981]"></span>
                            <span class="font-brand text-[12.5px] tracking-tight">Helavio</span>
                            <span class="font-medium text-[#6E8580]">Maps</span>
                        </div>
                        <div id="hospital-map" class="hospital-map helavio-map"></div>
                        <div class="absolute bottom-3 left-3 right-3 z-[500] flex items-center justify-between gap-3 rounded-[12px] border border-[#DCE8E5] bg-white/95 px-4 py-2.5 text-xs text-[#425C57] shadow-[0_8px_20px_rgba(11,99,87,0.10)] backdrop-blur-sm">
                            <span class="flex min-w-0 items-center gap-2">
                                <span class="h-2 w-2 shrink-0 rounded-full bg-[#0B6357]"></span>
                                <span data-map-hint class="truncate font-medium">Sedang mengambil lokasi Anda...</span>
                            </span>
                            <span class="shrink-0 rounded-full bg-[#EDF5F3] px-2.5 py-0.5 text-[10.5px] font-semibold text-[#0B6357]">Helavio &middot; Esri</span>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Penyakit Umum Horizontal Slider --}}
            <section class="pt-2">
                <div class="flex items-center justify-between gap-4 mb-4">
                    <h2 class="text-lg sm:text-[20px] font-bold text-[#0F2623]">
                        Penyakit Umum: Kenali gejala dan langkah awal
                    </h2>
                    <div class="flex items-center gap-3 shrink-0">
                        <div class="hidden sm:flex items-center gap-1.5">
                            <button
                                type="button"
                                data-disease-scroll="left"
                                aria-label="Geser ke kiri"
                                class="h-8 w-8 rounded-full bg-white text-[#0B6357] hover:bg-[#EDF5F3] transition flex items-center justify-center"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                            </button>
                            <button
                                type="button"
                                data-disease-scroll="right"
                                aria-label="Geser ke kanan"
                                class="h-8 w-8 rounded-full bg-white text-[#0B6357] hover:bg-[#EDF5F3] transition flex items-center justify-center"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            </button>
                        </div>
                        <a href="{{ route('topics.all') }}"
                           class="inline-flex items-center gap-1 text-sm font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                            Lihat semua
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                </div>

                <div data-disease-slider class="flex gap-4 overflow-x-auto pb-2 snap-x snap-mandatory no-scrollbar">
                    @foreach ($diseases as $disease)
                        <a href="{{ route('topics.show', ['category' => $disease['category'], 'topic' => $disease['slug']]) }}"
                           class="min-w-[216px] sm:min-w-[224px] max-w-[224px] snap-start rounded-[20px] bg-white p-5 flex flex-col justify-between gap-4 hover:bg-[#FAFDFC] transition">
                            <div>
                                <h3 class="text-[15px] font-bold text-[#0F2623]">{{ $disease['name'] }}</h3>
                                <p class="mt-2 text-xs leading-relaxed text-[#425C57]">{{ $disease['desc'] }}</p>
                            </div>
                            <span class="inline-flex items-center gap-1 text-xs font-semibold text-[#0B6357]">
                                Pelajari
                                <span aria-hidden="true">&rarr;</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </section>

            {{-- Artikel dan Tips Terbaru --}}
            <section id="artikel" class="pt-2">
                <div class="flex items-center justify-between gap-4 mb-4">
                    <h2 class="text-lg sm:text-[20px] font-bold text-[#0F2623]">
                        Artikel dan Tips Terbaru
                    </h2>
                    <a href="{{ route('articles.public.index') }}"
                       class="inline-flex items-center gap-1 text-sm font-semibold text-[#0B6357] hover:text-[#09544A] transition shrink-0">
                        Semua artikel
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                </div>

                @php
                    $dashboardFallbackImages = [
                        asset('images/articles/nutrisi-seimbang.jpg'),
                        asset('images/articles/konsultasi-dokter.jpg'),
                        asset('images/articles/kesehatan-keluarga.jpg'),
                    ];
                @endphp
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @forelse ($latestArticles as $article)
                        <article class="rounded-[20px] bg-white overflow-hidden flex flex-col">
                            <a href="{{ route('articles.public.show', $article->slug) }}" class="block h-[176px] bg-[#E5EFEA] overflow-hidden">
                                <img
                                    src="{{ $article->image ? asset('storage/' . $article->image) : $dashboardFallbackImages[$loop->index % count($dashboardFallbackImages)] }}"
                                    alt="{{ $article->title }}"
                                    class="w-full h-full object-cover"
                                    loading="lazy"
                                >
                            </a>
                            <div class="p-5 flex flex-col flex-1">
                                <span class="self-start rounded-full bg-[#EDF5F3] px-3 py-1 text-[11px] font-semibold text-[#0B6357]">
                                    {{ $article->category->name ?? 'Artikel' }}
                                </span>
                                <h3 class="mt-3 text-base font-bold leading-snug text-[#0F2623]">
                                    <a href="{{ route('articles.public.show', $article->slug) }}" class="hover:text-[#0B6357] transition">
                                        {{ $article->title }}
                                    </a>
                                </h3>
                                <p class="mt-2 text-xs leading-relaxed text-[#425C57] line-clamp-3">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 125) }}
                                </p>
                                <div class="mt-auto pt-4">
                                    <a href="{{ route('articles.public.show', $article->slug) }}"
                                       class="inline-flex items-center gap-1 text-xs font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                                        Baca selengkapnya
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full rounded-[20px] bg-white py-12 text-center text-sm text-[#6E8580]">
                            Belum ada artikel yang dipublikasikan.
                        </div>
                    @endforelse
                </div>
            </section>

            {{-- Bottom CTA Banner (Solid #0B6357) --}}
            <section class="pt-2">
                <div class="rounded-[24px] bg-[#0B6357] px-6 py-7 sm:px-9 sm:py-8 lg:px-11 text-white flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
                    <div>
                        <h3 class="text-xl sm:text-[22px] font-bold text-white">
                            Butuh jawaban cepat untuk keluhan kesehatan Anda?
                        </h3>
                        <p class="mt-1.5 text-sm text-[#D6EAE6]">
                            Mulai konsultasi dengan dokter pilihan atau gunakan Alice AI untuk skrining awal.
                        </p>
                    </div>
                    <div class="shrink-0">
                        <a href="{{ route('keluhan.index') }}"
                           class="inline-flex items-center justify-center rounded-[10px] bg-white px-6 py-3 text-sm font-semibold text-[#0B6357] hover:bg-[#EDF5F3] transition whitespace-nowrap">
                            Mulai Konsultasi
                        </a>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <x-site-footer />

    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
        crossorigin=""
    ></script>
    <script>
        (() => {
            const slider = document.querySelector('[data-disease-slider]');
            const controls = document.querySelectorAll('[data-disease-scroll]');
            if (slider) {
                controls.forEach(btn => {
                    btn.addEventListener('click', () => {
                        const dir = btn.dataset.diseaseScroll === 'left' ? -1 : 1;
                        slider.scrollBy({ left: dir * 240, behavior: 'smooth' });
                    });
                });
            }

            const mapContainer = document.getElementById('hospital-map');
            if (!mapContainer || typeof window.L === 'undefined') {
                return;
            }

            const fallbackLocation = {
                lat: -6.1754,
                lng: 106.8272,
                label: 'Jakarta Pusat',
            };

            const mapStatus = document.querySelector('[data-map-status]');
            const mapLocation = document.querySelector('[data-map-location]');
            const mapCount = document.querySelector('[data-map-count]');
            const mapNearest = document.querySelector('[data-map-nearest]');
            const mapHint = document.querySelector('[data-map-hint]');
            const listContainer = document.querySelector('[data-hospital-list]');
            const refreshButton = document.querySelector('[data-map-refresh]');

            const map = L.map(mapContainer, {
                zoomControl: false,
                attributionControl: true,
            }).setView([fallbackLocation.lat, fallbackLocation.lng], 13);

            L.control.zoom({ position: 'topright' }).addTo(map);

            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 19,
                attribution: 'Tiles &copy; Esri - Source: Esri, OpenStreetMap contributors',
            }).addTo(map);

            const hospitalLayer = L.layerGroup().addTo(map);
            let userMarker = null;
            let hospitalMarkers = [];
            let activeHospitalId = null;
            let currentLocation = { ...fallbackLocation };
            let requestId = 0;
            let hospitals = [];

            const userIcon = L.divIcon({
                className: 'user-marker',
                html: '<div class="user-marker__wrap"><span class="user-marker__pulse"></span><span class="user-marker__pin"></span></div>',
                iconSize: [22, 22],
                iconAnchor: [11, 11],
            });

            const hospitalIcon = L.divIcon({
                className: 'hospital-marker',
                html: '<div class="hospital-marker__pin"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg></div>',
                iconSize: [30, 30],
                iconAnchor: [15, 15],
                popupAnchor: [0, -16],
            });

            const escapeHtml = (value) => String(value ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');

            const setStatus = (message, tone = 'loading') => {
                if (!mapStatus) return;
                mapStatus.textContent = message;
                mapStatus.dataset.tone = tone;
            };

            const setHint = (message) => {
                if (mapHint) {
                    mapHint.textContent = message;
                }
            };

            const renderSkeletonList = () => {
                if (!listContainer) return;
                listContainer.innerHTML = `
                    <div class="py-2"><div class="hospital-map__skeleton h-[64px] rounded-[12px]"></div></div>
                    <div class="py-2"><div class="hospital-map__skeleton h-[64px] rounded-[12px]"></div></div>
                    <div class="py-2"><div class="hospital-map__skeleton h-[64px] rounded-[12px]"></div></div>
                `;
            };

            const distanceKm = (from, to) => {
                const toRadians = (value) => (value * Math.PI) / 180;
                const earthRadius = 6371;
                const deltaLat = toRadians(to.lat - from.lat);
                const deltaLng = toRadians(to.lng - from.lng);
                const a =
                    Math.sin(deltaLat / 2) ** 2 +
                    Math.cos(toRadians(from.lat)) *
                    Math.cos(toRadians(to.lat)) *
                    Math.sin(deltaLng / 2) ** 2;
                return earthRadius * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            };

            const formatDistance = (distance) => {
                if (distance < 1) {
                    return `${Math.round(distance * 1000)} m`;
                }
                return `${distance.toFixed(1)} km`;
            };

            const updateStats = () => {
                if (mapLocation) {
                    mapLocation.textContent = currentLocation.label;
                }
                if (mapCount) {
                    mapCount.textContent = `${hospitals.length} tersedia`;
                }
                if (mapNearest) {
                    mapNearest.textContent = hospitals[0]
                        ? `${formatDistance(hospitals[0].distance)}`
                        : 'Belum tersedia';
                }
            };

            const focusHospital = (id, shouldFly = true) => {
                const target = hospitals.find((hospital) => hospital.id === id);
                if (!target) {
                    return;
                }

                activeHospitalId = id;

                document.querySelectorAll('[data-hospital-item]').forEach((item) => {
                    item.classList.toggle('is-active', item.dataset.hospitalItem === id);
                });

                const marker = hospitalMarkers.find((entry) => entry.id === id)?.marker;
                if (marker) {
                    marker.openPopup();
                    if (shouldFly) {
                        map.flyTo([target.lat, target.lng], Math.max(map.getZoom(), 15), {
                            duration: 1.0,
                        });
                    }
                }

                setHint(`Menampilkan ${hospitals.length} fasilitas kesehatan terdekat - ${target.name}`);
            };

            const renderHospitalList = () => {
                if (!listContainer) {
                    return;
                }

                if (!hospitals.length) {
                    listContainer.innerHTML = `
                        <div class="rounded-[14px] bg-[#F4F8F7] px-4 py-5 text-xs leading-relaxed text-[#6E8580]">
                            Belum ada rumah sakit yang ditemukan di area ini. Coba gunakan lokasi Anda lagi atau geser peta ke wilayah lain.
                        </div>
                    `;
                    return;
                }

                listContainer.innerHTML = hospitals.slice(0, 4).map((hospital, index) => `
                    <div class="py-1.5">
                        <div
                            role="button"
                            tabindex="0"
                            data-hospital-item="${hospital.id}"
                            class="hospital-map__list-item ${index === 0 ? 'is-active' : ''} flex items-center justify-between gap-3 px-3.5 py-3 cursor-pointer"
                        >
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-[#0F2623] truncate">
                                    ${escapeHtml(hospital.name)} &middot; <span class="text-[#0B6357]">${formatDistance(hospital.distance)}</span>
                                </p>
                                <p class="mt-0.5 text-xs text-[#6E8580] truncate">
                                    ${hospital.emergency ? 'IGD 24 Jam' : escapeHtml(hospital.openLabel)} &middot; ${escapeHtml(hospital.address)}
                                </p>
                            </div>
                            <a
                                href="https://www.google.com/maps/dir/?api=1&destination=${hospital.lat},${hospital.lng}"
                                target="_blank"
                                rel="noopener noreferrer"
                                data-hospital-route
                                class="shrink-0 text-xs font-semibold text-[#0B6357] hover:text-[#09544A] transition"
                            >
                                Rute &rarr;
                            </a>
                        </div>
                    </div>
                `).join('');

                document.querySelectorAll('[data-hospital-item]').forEach((item) => {
                    item.addEventListener('click', (event) => {
                        if (event.target.closest('[data-hospital-route]')) return;
                        focusHospital(item.dataset.hospitalItem);
                    });
                    item.addEventListener('keydown', (event) => {
                        if (event.key === 'Enter' || event.key === ' ') {
                            event.preventDefault();
                            focusHospital(item.dataset.hospitalItem);
                        }
                    });
                });
            };

            const renderHospitalsOnMap = () => {
                hospitalLayer.clearLayers();
                hospitalMarkers = [];

                hospitals.forEach((hospital) => {
                    const marker = L.marker([hospital.lat, hospital.lng], { icon: hospitalIcon })
                        .bindPopup(`
                            <div class="space-y-1.5">
                                <p class="text-sm font-bold text-[#0F2623]">${escapeHtml(hospital.name)}</p>
                                <p class="text-xs text-[#425C57]">${escapeHtml(hospital.address)}</p>
                                <p class="text-xs font-semibold text-[#0B6357]">${formatDistance(hospital.distance)} dari titik Anda</p>
                                <a
                                    class="hospital-popup__link text-xs inline-block pt-1"
                                    href="https://www.google.com/maps/dir/?api=1&destination=${hospital.lat},${hospital.lng}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    Buka rute di Google Maps &rarr;
                                </a>
                            </div>
                        `)
                        .addTo(hospitalLayer);

                    marker.on('click', () => focusHospital(hospital.id, false));
                    hospitalMarkers.push({ id: hospital.id, marker });
                });
            };

            const normalizeHospital = (element) => {
                const latitude = element.lat ?? element.center?.lat;
                const longitude = element.lon ?? element.center?.lon;

                if (!latitude || !longitude) {
                    return null;
                }

                const tags = element.tags ?? {};
                const street = [tags['addr:street'], tags['addr:housenumber']].filter(Boolean).join(' ');
                const city = [tags['addr:suburb'], tags['addr:city'], tags['addr:state']].filter(Boolean).join(', ');
                const fallbackAddress = tags.operator || tags['contact:website'] || 'Alamat belum tersedia';

                return {
                    id: `${element.type}-${element.id}`,
                    lat: latitude,
                    lng: longitude,
                    name: tags.name || tags['name:id'] || 'Rumah Sakit',
                    address: [street, city].filter(Boolean).join(', ') || fallbackAddress,
                    emergency: tags.emergency === 'yes',
                    openLabel: tags.opening_hours ? `Jam: ${tags.opening_hours}` : 'Cek jam operasional',
                };
            };

            const updateUserMarker = () => {
                if (!userMarker) {
                    userMarker = L.marker([currentLocation.lat, currentLocation.lng], { icon: userIcon })
                        .addTo(map)
                        .bindPopup('Lokasi Anda saat ini');
                    return;
                }

                userMarker.setLatLng([currentLocation.lat, currentLocation.lng]);
            };

            const fetchWithTimeout = async (url, options = {}, timeoutMs = 7000) => {
                const controller = new AbortController();
                const timer = window.setTimeout(() => controller.abort(), timeoutMs);
                try {
                    return await fetch(url, { ...options, signal: controller.signal });
                } finally {
                    window.clearTimeout(timer);
                }
            };

            const fetchViaOverpass = async (lat, lng) => {
                const query = `[out:json][timeout:10];(nwr["amenity"~"hospital|clinic"](around:12000,${lat},${lng}););out center 20;`;
                const endpoints = [
                    'https://overpass-api.de/api/interpreter',
                    'https://overpass.kumi.systems/api/interpreter',
                ];

                for (const endpoint of endpoints) {
                    try {
                        const attempt = await fetchWithTimeout(endpoint, {
                            method: 'POST',
                            headers: { 'Content-Type': 'text/plain;charset=UTF-8' },
                            body: query,
                        }, 6500);
                        if (!attempt.ok) continue;
                        const data = await attempt.json();
                        const items = (data.elements ?? []).map(normalizeHospital).filter(Boolean);
                        if (items.length) return items;
                    } catch (_) {}
                }

                return [];
            };

            const fetchViaPhoton = async (lat, lng) => {
                const queries = ['rumah sakit', 'puskesmas', 'klinik'];
                const requests = queries.map((term) => (
                    fetchWithTimeout(
                        `https://photon.komoot.io/api/?q=${encodeURIComponent(term)}&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}&limit=6`,
                        { headers: { 'Accept': 'application/json' } },
                        6500
                    )
                        .then((res) => (res.ok ? res.json() : { features: [] }))
                        .catch(() => ({ features: [] }))
                ));

                const responses = await Promise.all(requests);
                const results = [];

                responses.forEach((payload) => {
                    (payload.features ?? []).forEach((feature, idx) => {
                        const coords = feature?.geometry?.coordinates;
                        const props = feature?.properties ?? {};
                        if (!Array.isArray(coords) || coords.length < 2) return;
                        const lngVal = Number(coords[0]);
                        const latVal = Number(coords[1]);
                        if (!Number.isFinite(latVal) || !Number.isFinite(lngVal)) return;

                        const name = props.name || 'Fasilitas Kesehatan';
                        const address = [props.street, props.district, props.city || props.county, props.state]
                            .filter(Boolean)
                            .join(', ') || 'Indonesia';
                        const osmValue = String(props.osm_value || '').toLowerCase();

                        results.push({
                            id: `photon-${props.osm_id || idx}-${latVal.toFixed(4)}`,
                            lat: latVal,
                            lng: lngVal,
                            name,
                            address,
                            emergency: osmValue === 'hospital' || /rsud|rumah sakit/i.test(name),
                            openLabel: osmValue === 'clinic' ? 'Klinik / Puskesmas' : 'Fasilitas Kesehatan',
                        });
                    });
                });

                return results;
            };

            const fetchHospitals = async (lat, lng) => {
                const thisRequest = ++requestId;
                renderSkeletonList();
                setStatus('Mencari fasilitas kesehatan di sekitar Anda...', 'loading');
                setHint('Mengambil data fasilitas kesehatan terdekat...');

                try {
                    let rawItems = await fetchViaOverpass(lat, lng);
                    if (!rawItems.length) {
                        rawItems = await fetchViaPhoton(lat, lng);
                    }

                    if (thisRequest !== requestId) {
                        return;
                    }

                    const seen = new Set();
                    hospitals = rawItems
                        .filter((hospital) => {
                            const key = `${hospital.name.toLowerCase()}-${hospital.lat.toFixed(3)}-${hospital.lng.toFixed(3)}`;
                            if (seen.has(key)) {
                                return false;
                            }
                            seen.add(key);
                            return true;
                        })
                        .map((hospital) => ({
                            ...hospital,
                            distance: distanceKm({ lat, lng }, hospital),
                        }))
                        .filter((hospital) => hospital.distance <= 80)
                        .sort((first, second) => first.distance - second.distance)
                        .slice(0, 6);

                    renderHospitalsOnMap();
                    renderHospitalList();
                    updateStats();

                    if (hospitals.length) {
                        setStatus(`${hospitals.length} faskes terdekat ditemukan`, 'success');
                        focusHospital(hospitals[0].id, false);
                    } else {
                        setStatus('Belum ada faskes di area ini', 'error');
                        setHint('Coba geser peta ke area lain atau gunakan lokasi Anda lagi.');
                    }
                } catch (error) {
                    if (thisRequest !== requestId) {
                        return;
                    }

                    hospitals = [];
                    renderHospitalList();
                    updateStats();
                    setStatus('Tidak dapat memuat data faskes saat ini', 'error');
                    setHint('Periksa koneksi internet lalu coba lagi beberapa saat.');
                }
            };

            const useLocation = (location, shouldFly = true) => {
                currentLocation = location;
                updateUserMarker();
                updateStats();

                if (shouldFly) {
                    map.flyTo([location.lat, location.lng], 13, { duration: 1.0 });
                }

                fetchHospitals(location.lat, location.lng);
            };

            const detectLocation = () => {
                if (!navigator.geolocation) {
                    setStatus('Memakai Jakarta sebagai acuan', 'error');
                    setHint('Geolokasi tidak tersedia. Menampilkan rumah sakit sekitar Jakarta.');
                    useLocation(fallbackLocation, true);
                    return;
                }

                setStatus('Meminta akses lokasi Anda...', 'loading');

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        useLocation({
                            lat: position.coords.latitude,
                            lng: position.coords.longitude,
                            label: 'Lokasi Anda',
                        });
                    },
                    () => {
                        setStatus('Memakai Jakarta sebagai acuan', 'error');
                        setHint('Aktifkan izin lokasi untuk hasil terdekat yang lebih akurat.');
                        useLocation(fallbackLocation, true);
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 300000,
                    }
                );
            };

            refreshButton?.addEventListener('click', detectLocation);

            detectLocation();
        })();
    </script>

    <x-ai-orb />
</body>
</html>
