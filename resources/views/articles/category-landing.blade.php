<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kategori {{ $categoryName }} - Helavio</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F4F8F7] text-[#0F2623] font-sans antialiased min-h-screen flex flex-col">

    <x-public-navbar :show-search="false" :active-category-slug="$categorySlug" />

    @php
        $categoryLower = strtolower($categoryName);
        $ageTabs = [
            'bayi' => 'Bayi',
            'remaja' => 'Remaja',
            'dewasa' => 'Dewasa',
            'lansia' => 'Lansia',
        ];
    @endphp

    <main class="flex-1 py-8 pb-16" x-data="{ query: '' }">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0 space-y-6">

            {{-- Header & Controls --}}
            <section>
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center rounded-full bg-[#EDF5F3] px-3.5 py-1 text-xs font-semibold text-[#0B6357]">
                            Kelompok Usia {{ $categoryName }}
                        </span>
                        <h1 class="mt-2.5 text-2xl sm:text-[28px] font-bold tracking-tight text-[#0F2623]">
                            Panduan Topik Penyakit {{ $categoryName }}
                        </h1>
                        <p class="mt-1.5 text-sm text-[#6E8580] max-w-2xl">
                            Kenali gejala umum, langkah perawatan awal di rumah, dan tanda bahaya IGD khusus untuk {{ $categoryLower }}.
                        </p>
                    </div>
                    <a href="{{ route('articles.public.index', ['category' => $categorySlug, 'view' => 'list']) }}"
                       class="inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#09544A] transition shrink-0">
                        Artikel {{ $categoryName }}
                    </a>
                </div>

                {{-- Search + Age Navigation Tabs --}}
                <div class="mt-5 flex flex-col sm:flex-row sm:items-center gap-3">
                    <div class="w-full sm:w-[340px]">
                        <input
                            type="text"
                            x-model="query"
                            placeholder="Cari topik untuk {{ $categoryLower }}..."
                            aria-label="Cari topik {{ $categoryLower }}"
                            class="w-full rounded-[12px] border border-[#DCE8E5] bg-white px-4 py-2.5 text-sm text-[#0F2623] placeholder-[#6E8580] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357] focus:outline-none transition"
                        >
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <a href="{{ route('topics.all') }}"
                           class="rounded-full bg-white px-4 py-2 text-xs sm:text-[13px] font-semibold text-[#425C57] hover:text-[#0B6357] transition">
                            Semua
                        </a>
                        @foreach ($ageTabs as $tabSlug => $tabLabel)
                            <a href="{{ route('categories.show', $tabSlug) }}"
                               class="rounded-full px-4 py-2 text-xs sm:text-[13px] font-semibold transition {{ $categorySlug === $tabSlug ? 'bg-[#0B6357] text-white' : 'bg-white text-[#425C57] hover:text-[#0B6357]' }}">
                                {{ $tabLabel }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Topic Cards Grid --}}
            <section id="topik">
                @if (!empty($cards))
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                        @foreach ($cards as $item)
                            @php
                                $slug = $item['slug'] ?? $categorySlug;
                                $label = $item['label'] ?? $categoryName;
                            @endphp
                            <a
                                href="{{ route('topics.show', ['category' => $categorySlug, 'topic' => $slug]) }}"
                                x-show="!query.trim() || @js(strtolower($label)).includes(query.trim().toLowerCase())"
                                class="rounded-[20px] bg-white p-6 flex flex-col justify-between gap-5 hover:bg-[#FAFDFC] transition"
                            >
                                <div>
                                    <p class="text-xs font-medium text-[#6E8580]">
                                        {{ $categoryName }} &middot; Panduan Topik
                                    </p>
                                    <h2 class="mt-2 text-lg font-bold text-[#0F2623] leading-snug">
                                        {{ $label }}
                                    </h2>
                                    <p class="mt-2 text-sm leading-relaxed text-[#425C57]">
                                        Pelajari gejala umum, perawatan awal di rumah, pencegahan, dan tanda bahaya IGD untuk {{ strtolower($label) }}.
                                    </p>
                                </div>

                                <span class="inline-flex items-center gap-1 text-xs font-semibold text-[#0B6357]">
                                    Lihat panduan
                                    <span aria-hidden="true">&rarr;</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-[20px] bg-white px-6 py-14 text-center">
                        <p class="text-base font-bold text-[#0F2623]">
                            Belum ada topik khusus untuk kategori {{ $categoryName }}
                        </p>
                        <p class="mt-1.5 text-sm text-[#6E8580]">
                            Buka seluruh panduan topik atau daftar artikel untuk melihat materi kesehatan lainnya.
                        </p>
                        <div class="mt-5 flex flex-wrap justify-center gap-3">
                            <a href="{{ route('topics.all') }}"
                               class="inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#09544A] transition">
                                Semua Panduan Topik
                            </a>
                            <a href="{{ route('articles.public.index', ['category' => $categorySlug, 'view' => 'list']) }}"
                               class="inline-flex items-center justify-center rounded-[10px] bg-[#EDF5F3] px-5 py-2.5 text-sm font-semibold text-[#0B6357] hover:bg-[#DCECE8] transition">
                                Daftar Artikel
                            </a>
                        </div>
                    </div>
                @endif
            </section>

            {{-- 3-Minute Summary & Alice AI Strip --}}
            <section class="grid lg:grid-cols-[1.35fr_0.65fr] gap-5 pt-2">
                <div class="rounded-[24px] bg-white p-6 sm:p-8">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0B6357]">Ringkasan 3 Menit</p>
                    <h2 class="mt-2 text-xl font-bold text-[#0F2623]">
                        Langkah cepat membaca panduan {{ $categoryLower }}
                    </h2>
                    <div class="mt-5 grid sm:grid-cols-3 gap-4">
                        <div class="rounded-[14px] bg-[#F4F8F7] p-4">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#EDF5F3] text-xs font-bold text-[#0B6357]">01</span>
                            <p class="mt-3 text-sm font-bold text-[#0F2623]">Gejala Umum</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#425C57]">Pahami tanda awal yang sering muncul dan pola perkembangannya.</p>
                        </div>
                        <div class="rounded-[14px] bg-[#F4F8F7] p-4">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#EDF5F3] text-xs font-bold text-[#0B6357]">02</span>
                            <p class="mt-3 text-sm font-bold text-[#0F2623]">Perawatan Awal</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#425C57]">Langkah aman yang bisa dilakukan di rumah sebelum pemeriksaan dokter.</p>
                        </div>
                        <div class="rounded-[14px] bg-[#FEF2F2] p-4">
                            <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-white text-xs font-bold text-[#DC2626]">03</span>
                            <p class="mt-3 text-sm font-bold text-[#DC2626]">Tanda Bahaya IGD</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#425C57]">Kenali batas darurat yang mengharuskan penanganan medis segera.</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-[24px] bg-[#0B6357] p-6 sm:p-8 text-white flex flex-col justify-between">
                    <div>
                        <span class="inline-flex items-center rounded-full bg-[#09544A] px-3 py-1 text-[11px] font-semibold text-[#D6EAE6]">
                            Skrining Awal
                        </span>
                        <h3 class="mt-3 text-xl font-bold text-white leading-snug">
                            Masih ragu dengan gejala yang dialami?
                        </h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#D6EAE6]">
                            Tanyakan langsung pada Alice AI atau pilih dokter terverifikasi untuk konsultasi lebih lanjut.
                        </p>
                    </div>
                    <div class="mt-6 flex flex-wrap gap-2.5">
                        <a href="{{ route('ai-assistant.index', ['prompt' => 'Bantu skrining gejala kesehatan untuk kelompok usia ' . $categoryLower . '.']) }}"
                           class="inline-flex items-center justify-center rounded-[10px] bg-white px-4 py-2.5 text-sm font-semibold text-[#0B6357] hover:bg-[#EDF5F3] transition">
                            Tanya Alice AI
                        </a>
                        <a href="{{ route('doctors.index') }}"
                           class="inline-flex items-center justify-center rounded-[10px] bg-[#09544A] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#07443C] transition">
                            Pilih Dokter
                        </a>
                    </div>
                </div>
            </section>

        </div>
    </main>

    <x-site-footer />

    <x-ai-orb />
</body>
</html>
