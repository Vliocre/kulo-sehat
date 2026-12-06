<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Topik {{ $topic['title'] ?? 'Kesehatan' }} - Helavio</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F4F8F7] text-[#0F2623] font-sans antialiased min-h-screen flex flex-col">

    <x-public-navbar :show-search="false" :active-category-slug="$categorySlug" />

    @php
        $symptoms = $topic['symptoms'] ?? [];
        $care = $topic['care'] ?? [];
        $prevention = $topic['prevention'] ?? [];
        $dangerSigns = $topic['danger_signs'] ?? [];
        $title = $topic['title'] ?? 'Topik Kesehatan';
        $summary = $topic['summary'] ?? '';
        $ageTabs = [
            'bayi' => 'Bayi',
            'remaja' => 'Remaja',
            'dewasa' => 'Dewasa',
            'lansia' => 'Lansia',
        ];
    @endphp

    <main class="flex-1 py-8 pb-16">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0">

            {{-- Top Breadcrumb & Age Tabs --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                <div class="flex flex-wrap items-center gap-2 text-sm">
                    <a href="{{ route('topics.all') }}" class="font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                        Panduan Topik
                    </a>
                    <span class="text-[#6E8580]">/</span>
                    <a href="{{ route('categories.show', $categorySlug) }}" class="font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                        {{ $categoryName }}
                    </a>
                    <span class="text-[#6E8580]">/</span>
                    <span class="font-medium text-[#425C57]">{{ $title }}</span>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    @foreach ($ageTabs as $tabSlug => $tabLabel)
                        <a href="{{ route('categories.show', $tabSlug) }}"
                           class="rounded-full px-3.5 py-1.5 text-xs font-semibold transition {{ $categorySlug === $tabSlug ? 'bg-[#0B6357] text-white' : 'bg-white text-[#425C57] hover:text-[#0B6357]' }}">
                            {{ $tabLabel }}
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="grid lg:grid-cols-[minmax(0,1fr)_320px] gap-6 items-start">

                {{-- Main Detail Card (Matching Figma 2156-619 right detail panel) --}}
                <article id="detail-topik" class="rounded-[24px] bg-white p-6 sm:p-9">
                    <span class="inline-flex items-center rounded-full bg-[#EDF5F3] px-3.5 py-1 text-xs font-semibold text-[#0B6357]">
                        {{ $categoryName }} &middot; Panduan Topik
                    </span>

                    <h1 class="mt-3.5 text-2xl sm:text-[32px] font-bold leading-tight tracking-tight text-[#0F2623]">
                        {{ $title }}
                    </h1>

                    @if ($summary)
                        <p class="mt-2.5 text-sm sm:text-[15px] leading-relaxed text-[#425C57]">
                            {{ $summary }}
                        </p>
                    @endif

                    @if (session('success'))
                        <div class="mt-4 rounded-[12px] bg-[#ECFDF3] px-4 py-3 text-sm font-medium text-[#15803D]">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="my-6 border-t border-[#DCE8E5]"></div>

                    {{-- Gejala Umum --}}
                    @if (!empty($symptoms))
                        <section>
                            <h2 class="text-base font-bold text-[#0F2623]">Gejala Umum</h2>
                            <ul class="mt-3 space-y-2 text-sm leading-relaxed text-[#425C57] list-disc list-inside">
                                @foreach ($symptoms as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- Perawatan Awal di Rumah --}}
                    @if (!empty($care))
                        <section class="mt-6">
                            <h2 class="text-base font-bold text-[#0F2623]">Perawatan Awal di Rumah</h2>
                            <ul class="mt-3 space-y-2 text-sm leading-relaxed text-[#425C57] list-disc list-inside">
                                @foreach ($care as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- Pencegahan --}}
                    @if (!empty($prevention))
                        <section class="mt-6">
                            <h2 class="text-base font-bold text-[#0F2623]">Langkah Pencegahan</h2>
                            <ul class="mt-3 space-y-2 text-sm leading-relaxed text-[#425C57] list-disc list-inside">
                                @foreach ($prevention as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- Quiet #FEF2F2 Tanda Bahaya IGD --}}
                    @if (!empty($dangerSigns))
                        <section class="mt-7 rounded-[16px] bg-[#FEF2F2] p-5 sm:p-6">
                            <h2 class="text-sm sm:text-base font-bold text-[#DC2626]">
                                Tanda Bahaya IGD
                            </h2>
                            <p class="mt-1 text-xs sm:text-sm text-[#425C57]">
                                Segera ke IGD atau hubungi tenaga medis jika muncul kondisi berikut:
                            </p>
                            <ul class="mt-3 space-y-1.5 text-sm leading-relaxed text-[#0F2623] list-disc list-inside">
                                @foreach ($dangerSigns as $item)
                                    <li>{{ $item }}</li>
                                @endforeach
                            </ul>
                        </section>
                    @endif

                    {{-- Primary Actions + Real Bookmark/Unbookmark Forms --}}
                    <div class="mt-7 flex flex-wrap items-center gap-3">
                        <a href="{{ route('ai-assistant.index', ['prompt' => 'Saya ingin bertanya mengenai ' . $title . ' pada kelompok usia ' . strtolower($categoryName) . '. Apa gejala dan langkah awal yang aman?']) }}"
                           class="inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#09544A] transition">
                            Tanya Alice AI
                        </a>

                        <a href="{{ route('doctors.index') }}"
                           class="inline-flex items-center justify-center rounded-[10px] bg-[#EDF5F3] px-5 py-2.5 text-sm font-semibold text-[#0B6357] hover:bg-[#DCECE8] transition">
                            Pilih Dokter
                        </a>

                        @auth
                            @if ($isBookmarked)
                                <form method="POST" action="{{ route('topics.unbookmark', ['category' => $categorySlug, 'topic' => $topicSlug]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-[10px] bg-[#FEF2F2] px-4 py-2.5 text-sm font-semibold text-[#DC2626] hover:bg-[#FEE2E2] transition">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                        Hapus dari Simpanan
                                    </button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('topics.bookmark', ['category' => $categorySlug, 'topic' => $topicSlug]) }}">
                                    @csrf
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-[10px] bg-[#F4F8F7] px-4 py-2.5 text-sm font-semibold text-[#0F2623] hover:bg-[#EDF5F3] transition">
                                        <svg class="h-4 w-4 text-[#0B6357]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-4-7 4V5z" />
                                        </svg>
                                        Simpan Gejala Penyakit
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>

                    <p class="mt-5 text-xs leading-relaxed text-[#6E8580]">
                        Informasi ini bersifat edukatif dan tidak menggantikan pemeriksaan dokter secara langsung.
                    </p>
                </article>

                {{-- Right Sidebar --}}
                <aside class="space-y-5 lg:sticky lg:top-[96px]">
                    <div class="rounded-[20px] bg-white p-6">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#6E8580]">
                            Bacaan Terkait
                        </p>
                        <h2 class="mt-2 text-base font-bold text-[#0F2623]">
                            Artikel seputar {{ $title }}
                        </h2>
                        <p class="mt-1.5 text-xs leading-relaxed text-[#425C57]">
                            Telusuri artikel yang ditinjau tim medis Helavio untuk pemahaman lebih mendalam.
                        </p>
                        <div class="mt-4 flex flex-col gap-2">
                            <a href="{{ route('articles.public.index', ['search' => $title]) }}"
                               class="inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#09544A] transition">
                                Lihat Artikel Terkait
                            </a>
                            <a href="{{ route('categories.show', $categorySlug) }}"
                               class="inline-flex items-center justify-center rounded-[10px] bg-[#EDF5F3] px-4 py-2.5 text-xs font-semibold text-[#0B6357] hover:bg-[#DCECE8] transition">
                                Semua Topik {{ $categoryName }}
                            </a>
                            @auth
                                <a href="{{ route('profile.symptoms') }}"
                                   class="inline-flex items-center justify-center rounded-[10px] bg-[#F4F8F7] px-4 py-2.5 text-xs font-semibold text-[#425C57] hover:text-[#0B6357] transition">
                                    Panduan Tersimpan Saya
                                </a>
                            @endauth
                        </div>
                    </div>

                    <div class="rounded-[20px] bg-white p-6">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#6E8580]">
                            Kelompok Usia Lain
                        </p>
                        <div class="mt-3 space-y-1.5">
                            @foreach ($ageTabs as $tabSlug => $tabLabel)
                                <a href="{{ route('categories.show', $tabSlug) }}"
                                   class="flex items-center justify-between rounded-[12px] px-3.5 py-2.5 text-sm font-medium transition {{ $categorySlug === $tabSlug ? 'bg-[#EDF5F3] text-[#0B6357] font-semibold' : 'text-[#425C57] hover:bg-[#F4F8F7] hover:text-[#0B6357]' }}">
                                    <span>Panduan {{ $tabLabel }}</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </aside>

            </div>
        </div>
    </main>

    <x-site-footer />

    <x-ai-orb />
</body>
</html>
