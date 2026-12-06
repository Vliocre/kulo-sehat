<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Helavio - Layanan Kesehatan Terpadu</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important;}</style>
</head>
<body class="font-sans antialiased bg-[#F4F8F7] text-[#0F2623] min-h-screen flex flex-col">

    <x-public-navbar />

    @php
        $user = Auth::user();
        $isDoctor = $user && $user->isApprovedDoctor();
        $isAdmin = $user && $user->isAdmin();

        $keluhanUrl = !$user
            ? route('login')
            : ($isDoctor ? route('dokter.keluhan') : ($isAdmin ? route('admin.keluhan') : route('keluhan.index')));

        $dokterUrl = !$user
            ? route('login')
            : ($isDoctor ? route('doctor.dashboard') : ($isAdmin ? route('admin.dashboard') : route('doctors.index')));

        $fallbackArticleImages = [
            asset('images/articles/nutrisi-seimbang.jpg'),
            asset('images/articles/konsultasi-dokter.jpg'),
            asset('images/articles/kesehatan-keluarga.jpg'),
        ];

        $fallbackArticles = [
            [
                'category' => 'NUTRISI & GAYA HIDUP',
                'title' => 'Mengatur Pola Makan Seimbang untuk Menjaga Berat Ideal',
                'author' => 'dr. Nadia Larasati',
                'read_time' => '5 menit baca',
                'image' => $fallbackArticleImages[0],
                'url' => route('articles.public.index'),
            ],
            [
                'category' => 'KESEHATAN KULIT',
                'title' => 'Kapan Ruam Kulit Perlu Diperiksa Langsung oleh Dokter',
                'author' => 'dr. Dimas Pratama, Sp.KK',
                'read_time' => '4 menit baca',
                'image' => $fallbackArticleImages[1],
                'url' => route('articles.public.index'),
            ],
            [
                'category' => 'KESEHATAN KELUARGA',
                'title' => 'Tanda Bahaya Demam pada Anak yang Perlu Diwaspadai',
                'author' => 'dr. Rina Wijaya, Sp.A',
                'read_time' => '6 menit baca',
                'image' => $fallbackArticleImages[2],
                'url' => route('articles.public.index'),
            ],
        ];

        $hasArticles = isset($latestArticles) && $latestArticles->isNotEmpty();
    @endphp

    <main class="flex-1">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0 pt-7 pb-14 space-y-7">

            @if (session('status'))
                <div class="rounded-[14px] bg-[#EDF5F3] px-5 py-3.5 text-[13.5px] font-medium text-[#0B6357]">
                    {{ session('status') }}
                </div>
            @endif

            {{-- HERO CARD --}}
            <section class="rounded-[24px] bg-[#0B6357] p-7 sm:p-10 lg:p-12">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                    {{-- Left Hero Copy --}}
                    <div class="lg:col-span-7">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#9ED6CD]">
                            LAYANAN KESEHATAN TERPADU
                        </p>
                        <h1 class="mt-3 text-[30px] sm:text-[38px] lg:text-[42px] font-bold leading-[1.15] tracking-[-0.02em] text-white">
                            Konsultasi dokter, baca foto gejala, dan cari faskes dalam satu tempat.
                        </h1>
                        <p class="mt-4 text-[15px] leading-[1.6] text-white/80 max-w-[520px]">
                            Tanyakan keluhan harian ke Alice AI, periksa rekomendasi dokter terverifikasi, dan temukan klinik terdekat tanpa berpindah aplikasi.
                        </p>
                        <div class="mt-7 flex flex-wrap items-center gap-3">
                            <a href="{{ Auth::check() ? route('dashboard') : route('register') }}"
                               class="inline-flex items-center justify-center rounded-[10px] bg-white px-6 py-3 text-[14px] font-semibold text-[#0B6357] hover:bg-[#EDF5F3] transition">
                                Mulai Sekarang
                            </a>
                            <a href="{{ route('kalkulator.public.index') }}"
                               class="inline-flex items-center justify-center rounded-[10px] bg-[#084C43] px-6 py-3 text-[14px] font-semibold text-white hover:bg-[#073E37] transition">
                                Kalkulator BMI
                            </a>
                        </div>
                    </div>

                    {{-- Right White Quick-Access Card --}}
                    <div class="lg:col-span-5">
                        <div class="bg-white rounded-[20px] p-5 sm:p-6 text-[#0F2623]">
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <h2 class="text-[13.5px] font-bold text-[#0F2623]">Akses Cepat Mobile &amp; Web</h2>
                                <span class="text-[12px] font-medium text-[#0B6357]">Tersinkron</span>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
                                <a href="{{ Auth::check() ? route('ai-assistant.index') : route('login') }}"
                                   class="helavio-feature-tile flex-col gap-2 py-3.5 px-2 text-center hover:opacity-90 transition">
                                    <img src="/images/figma/features/alice.svg" alt="Alice AI" class="w-8 h-8">
                                    <span class="text-[11.5px] font-semibold text-[#0F2623]">Alice AI</span>
                                </a>
                                <a href="{{ $keluhanUrl }}"
                                   class="helavio-feature-tile flex-col gap-2 py-3.5 px-2 text-center hover:opacity-90 transition">
                                    <img src="/images/figma/features/keluhan.svg" alt="Keluhan" class="w-8 h-8">
                                    <span class="text-[11.5px] font-semibold text-[#0F2623]">Keluhan</span>
                                </a>
                                <a href="#peta-faskes"
                                   class="helavio-feature-tile flex-col gap-2 py-3.5 px-2 text-center hover:opacity-90 transition">
                                    <img src="/images/figma/features/faskes.svg" alt="Faskes" class="w-8 h-8">
                                    <span class="text-[11.5px] font-semibold text-[#0F2623]">Faskes</span>
                                </a>
                                <a href="{{ route('kalkulator.public.index') }}"
                                   class="helavio-feature-tile flex-col gap-2 py-3.5 px-2 text-center hover:opacity-90 transition">
                                    <img src="/images/figma/features/bmi.svg" alt="BMI" class="w-8 h-8">
                                    <span class="text-[11.5px] font-semibold text-[#0F2623]">BMI</span>
                                </a>
                            </div>

                            {{-- Alice Vision Preview Box --}}
                            <div class="mt-4 rounded-[14px] bg-[#EDF5F3] p-4">
                                <p class="text-[12px] font-bold text-[#0B6357]">Asisten AI · Ringkasan Foto Gejala</p>
                                <p class="mt-0.5 text-[11px] text-[#6E8580]">Foto ruam lengan kanan (3 hari)</p>
                                <p class="mt-2 text-[12px] leading-[1.55] text-[#425C57]">
                                    Tampak kemerahan ringan berbatas tegas. Hindari menggaruk, kompres dingin 10 menit, dan jadwalkan konsultasi dokter kulit bila meluas.
                                </p>
                                <p class="mt-2 text-[11px] font-semibold text-[#0B6357]">
                                    Disarankan tindak lanjut dokter umum / kulit
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- PETA FASKES & LAYANAN UTAMA --}}
            <section id="peta-faskes" class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                {{-- Left: Peta Faskes Terdekat --}}
                <div class="lg:col-span-7 bg-white rounded-[20px] p-6 sm:p-7 flex flex-col justify-between">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-[#0B6357]">
                            PETA FASKES TERDEKAT
                        </p>
                        <h2 class="mt-1.5 text-[20px] sm:text-[22px] font-bold text-[#0F2623] leading-snug">
                            Temukan rumah sakit, klinik, dan apotek di sekitarmu
                        </h2>

                        {{-- Clean Street-Grid Map Illustration --}}
                        <div class="mt-5 relative h-[236px] rounded-[16px] bg-[#F4F8F7] overflow-hidden p-1">
                            <div class="grid grid-cols-12 grid-rows-3 gap-1.5 w-full h-full">
                                <div class="col-span-3 rounded-[8px] bg-[#DDEAE5]"></div>
                                <div class="col-span-5 rounded-[8px] bg-[#DDEAE5]"></div>
                                <div class="col-span-4 rounded-[8px] bg-[#DDEAE5] relative">
                                    <span class="absolute left-5 bottom-4 w-3.5 h-3.5 rounded-full bg-[#15803D] ring-2 ring-white"></span>
                                </div>

                                <div class="col-span-3 rounded-[8px] bg-[#DDEAE5]"></div>
                                <div class="col-span-5 rounded-[8px] bg-[#DDEAE5] p-2 flex items-center justify-center relative">
                                    <div class="w-full h-full rounded-[8px] bg-[#CDE0DA] flex items-center justify-center">
                                        <span class="w-4 h-4 rounded-full bg-[#0B6357] ring-[3px] ring-white flex items-center justify-center">
                                            <span class="w-1.5 h-1.5 rounded-full bg-white"></span>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-span-4 rounded-[8px] bg-[#DDEAE5]"></div>

                                <div class="col-span-3 rounded-[8px] bg-[#DDEAE5]"></div>
                                <div class="col-span-5 rounded-[8px] bg-[#DDEAE5]"></div>
                                <div class="col-span-4 rounded-[8px] bg-[#DDEAE5]"></div>
                            </div>

                            {{-- Floating Facility Card --}}
                            <div class="absolute left-3.5 bottom-3.5 rounded-[12px] bg-white px-4 py-3 max-w-[240px]">
                                <p class="text-[12.5px] font-bold text-[#0F2623]">RS Medika Utama · 1.2 km</p>
                                <p class="mt-0.5 text-[11px] text-[#6E8580]">IGD 24 Jam · Jl. Kesehatan No. 18</p>
                            </div>

                            <span class="absolute right-3.5 bottom-2.5 text-[10px] text-[#6E8580]">Esri · OpenStreetMap</span>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 text-[13px]">
                        <span class="text-[#425C57]">32 fasilitas terverifikasi dalam radius 5 km</span>
                        <a href="{{ Auth::check() ? route('dashboard') : route('login') }}"
                           class="inline-flex items-center gap-1.5 font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                            <span>Buka Peta Faskes</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                            </svg>
                        </a>
                    </div>
                </div>

                {{-- Right: Stacked Consultation & Disease Guide Cards --}}
                <div class="lg:col-span-5 flex flex-col gap-6">
                    <div class="bg-white rounded-[20px] p-6 sm:p-7 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="helavio-feature-tile w-10 h-10">
                                <img src="/images/figma/features/pesan.svg" alt="Konsultasi Dokter" class="w-6 h-6">
                            </div>
                            <h3 class="mt-4 text-[18px] font-bold text-[#0F2623]">Konsultasi Dokter Terverifikasi</h3>
                            <p class="mt-2 text-[13.5px] leading-[1.6] text-[#425C57]">
                                Diskusikan hasil keluhan atau foto gejala bersama dokter umum dan spesialis dengan STR aktif.
                            </p>
                        </div>
                        <div class="mt-5">
                            <a href="{{ $dokterUrl }}"
                               class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                                <span>Lihat Daftar Dokter</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <div class="bg-white rounded-[20px] p-6 sm:p-7 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="helavio-feature-tile w-10 h-10">
                                <img src="/images/figma/features/panduan.svg" alt="Panduan Penyakit" class="w-6 h-6">
                            </div>
                            <h3 class="mt-4 text-[18px] font-bold text-[#0F2623]">Panduan Penyakit per Usia</h3>
                            <p class="mt-2 text-[13.5px] leading-[1.6] text-[#425C57]">
                                Ringkasan gejala awal, pencegahan, dan kapan harus ke IGD untuk anak, dewasa, hingga lansia.
                            </p>
                        </div>
                        <div class="mt-5">
                            <a href="{{ route('topics.all') }}"
                               class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                                <span>Jelajahi Panduan</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ARTIKEL TERBARU --}}
            <section id="artikel" class="pt-2">
                <div class="flex items-center justify-between gap-4 mb-5">
                    <h2 class="text-[22px] font-bold text-[#0F2623]">Artikel Terbaru</h2>
                    <a href="{{ route('articles.public.index') }}"
                       class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                        <span>Lihat Semua Artikel</span>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-6-6 6 6-6 6"/>
                        </svg>
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @if ($hasArticles)
                        @foreach ($latestArticles->take(3) as $article)
                            @php
                                $wordCount = str_word_count(strip_tags($article->content ?? ''));
                                $readMinutes = max(1, (int) ceil($wordCount / 200));
                                $authorName = $article->author->name ?? 'Tim Medis Helavio';
                                $categoryName = $article->category->name ?? 'Kesehatan';
                            @endphp
                            <a href="{{ route('articles.public.show', $article->slug) }}"
                               class="bg-white rounded-[20px] p-4 flex flex-col justify-between group hover:bg-[#FCFDFD] transition">
                                <div>
                                    <div class="h-[156px] rounded-[14px] bg-[#E3EDE9] overflow-hidden">
                                        <img src="{{ $article->image_url ?: $fallbackArticleImages[$loop->index % count($fallbackArticleImages)] }}"
                                             alt="{{ $article->title }}"
                                             loading="lazy"
                                             class="w-full h-full object-cover transition duration-300 group-hover:scale-[1.03]">
                                    </div>
                                    <p class="mt-4 text-[10.5px] font-bold uppercase tracking-[0.08em] text-[#0B6357]">
                                        {{ $categoryName }}
                                    </p>
                                    <h3 class="mt-1.5 text-[16px] font-bold leading-snug text-[#0F2623] group-hover:text-[#0B6357] transition line-clamp-2">
                                        {{ $article->title }}
                                    </h3>
                                </div>
                                <p class="mt-5 text-[12px] text-[#6E8580]">
                                    {{ $authorName }} · {{ $readMinutes }} menit baca
                                </p>
                            </a>
                        @endforeach
                    @else
                        @foreach ($fallbackArticles as $item)
                            <a href="{{ $item['url'] }}"
                               class="bg-white rounded-[20px] p-4 flex flex-col justify-between group hover:bg-[#FCFDFD] transition">
                                <div>
                                    <div class="h-[156px] rounded-[14px] bg-[#E3EDE9] overflow-hidden">
                                        <img src="{{ $item['image'] }}"
                                             alt="{{ $item['title'] }}"
                                             loading="lazy"
                                             class="w-full h-full object-cover transition duration-300 group-hover:scale-[1.03]">
                                    </div>
                                    <p class="mt-4 text-[10.5px] font-bold uppercase tracking-[0.08em] text-[#0B6357]">
                                        {{ $item['category'] }}
                                    </p>
                                    <h3 class="mt-1.5 text-[16px] font-bold leading-snug text-[#0F2623] group-hover:text-[#0B6357] transition">
                                        {{ $item['title'] }}
                                    </h3>
                                </div>
                                <p class="mt-5 text-[12px] text-[#6E8580]">
                                    {{ $item['author'] }} · {{ $item['read_time'] }}
                                </p>
                            </a>
                        @endforeach
                    @endif
                </div>
            </section>

            {{-- BOTTOM CTA BANNER --}}
            <section class="rounded-[20px] bg-[#09544A] px-7 sm:px-10 py-8 sm:py-9 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div>
                    <h2 class="text-[21px] sm:text-[24px] font-bold text-white leading-snug">
                        Mulai pantau kesehatan keluarga lebih tenang hari ini.
                    </h2>
                    <p class="mt-1.5 text-[14px] text-white/75">
                        Gratis untuk akses kalkulator BMI, peta faskes, dan konsultasi awal bersama Alice AI.
                    </p>
                </div>
                <a href="{{ Auth::check() ? route('dashboard') : route('register') }}"
                   class="shrink-0 inline-flex items-center justify-center rounded-[10px] bg-white px-6 py-3 text-[14px] font-semibold text-[#0B6357] hover:bg-[#EDF5F3] transition">
                    Buat Akun Gratis
                </a>
            </section>

        </div>
    </main>

    <x-site-footer />

</body>
</html>
