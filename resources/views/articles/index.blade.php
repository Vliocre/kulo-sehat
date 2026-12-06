<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Artikel Kesehatan - Helavio</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F4F8F7] text-[#0F2623] font-sans antialiased min-h-screen flex flex-col">

    <x-public-navbar />

    @php
        $showFeaturedLead = $articles->currentPage() === 1 && empty($search) && $articles->isNotEmpty();
        $leadArticle = $showFeaturedLead ? $articles->first() : null;
        $gridArticles = $showFeaturedLead ? $articles->slice(1) : $articles;

        $estimateMinutes = static function (?string $html): int {
            $words = str_word_count(trim(strip_tags((string) $html)));
            return max(1, (int) ceil($words / 200));
        };
    @endphp

    <main class="flex-1 py-8 pb-16">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0">

            {{-- Page Title --}}
            <section>
                <h1 class="text-2xl sm:text-[28px] font-bold tracking-tight text-[#0F2623]">
                    Artikel Kesehatan
                </h1>
                <p class="mt-1.5 text-sm text-[#6E8580]">
                    Bacaan kesehatan tepercaya yang ditinjau tim medis Helavio
                </p>

                {{-- Flash Notification --}}
                @if (session('success'))
                    <div class="mt-4 rounded-[14px] bg-[#ECFDF3] px-4 py-3 text-sm font-medium text-[#15803D]">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- BMI Calculator Recommendation Banner --}}
                @if ($fromCalculator && $selectedCategory)
                    <div class="mt-5 rounded-[20px] bg-[#EDF5F3] px-6 py-5">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#0B6357]">
                            Rekomendasi Dari Kalkulator BMI
                        </p>
                        <h2 class="mt-1.5 text-lg font-bold text-[#0F2623]">
                            Mulai dari artikel kategori {{ $selectedCategory->name }}
                        </h2>
                        <p class="mt-1 text-sm text-[#425C57]">
                            Hasil BMI Anda mengarah ke kategori ini. Baca artikel yang paling relevan untuk kondisi Anda sekarang.
                        </p>
                    </div>
                @endif

                {{-- Category Filter Pills --}}
                <div class="mt-5 flex flex-wrap items-center gap-2.5">
                    <a href="{{ route('articles.public.index', array_filter(['search' => $search], fn ($value) => !is_null($value) && $value !== '')) }}"
                       class="inline-flex items-center rounded-full px-4 py-2 text-xs sm:text-[13px] font-semibold transition {{ $selectedCategory ? 'bg-white text-[#425C57] hover:text-[#0B6357]' : 'bg-[#0B6357] text-white' }}">
                        Semua
                    </a>
                    @foreach ($bmiCategories as $category)
                        <a href="{{ route('articles.public.index', array_filter(['category' => $category->slug, 'search' => $search], fn ($value) => !is_null($value) && $value !== '')) }}"
                           class="inline-flex items-center rounded-full px-4 py-2 text-xs sm:text-[13px] font-semibold transition {{ optional($selectedCategory)->id === $category->id ? 'bg-[#0B6357] text-white' : 'bg-white text-[#425C57] hover:text-[#0B6357]' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                    @auth
                        <a href="{{ route('profile.saved-articles') }}"
                           class="inline-flex items-center rounded-full bg-white px-4 py-2 text-xs sm:text-[13px] font-semibold text-[#425C57] hover:text-[#0B6357] transition">
                            Tersimpan
                        </a>
                    @endauth
                </div>

                {{-- Active Search / Category Summary --}}
                @if (!empty($search) || $selectedCategory)
                    <div class="mt-4 flex flex-wrap items-center gap-3 text-xs text-[#6E8580]">
                        @if (!empty($search))
                            <span>
                                Menampilkan hasil untuk:
                                <strong class="font-semibold text-[#0F2623]">"{{ $search }}"</strong>
                            </span>
                        @endif
                        @if ($selectedCategory)
                            <span>
                                Kategori:
                                <strong class="font-semibold text-[#0F2623]">{{ $selectedCategory->name }}</strong>
                            </span>
                        @endif
                        <a href="{{ route('articles.public.index') }}"
                           class="font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                            Hapus Filter
                        </a>
                    </div>
                @endif
            </section>

            @php
                $articleFallbackImages = [
                    asset('images/articles/nutrisi-seimbang.jpg'),
                    asset('images/articles/konsultasi-dokter.jpg'),
                    asset('images/articles/kesehatan-keluarga.jpg'),
                ];
            @endphp

            {{-- Featured Horizontal Lead Card (Page 1 without search) --}}
            @if ($leadArticle)
                @php $leadMinutes = $estimateMinutes($leadArticle->content); @endphp
                <section class="mt-6">
                    <article class="rounded-[24px] bg-white overflow-hidden grid md:grid-cols-[0.95fr_1.05fr]">
                        <a href="{{ route('articles.public.show', $leadArticle->slug) }}"
                           class="relative block min-h-[240px] md:min-h-[300px] bg-[#E5EFEA] overflow-hidden">
                            <span class="absolute left-4 top-4 z-10 rounded-full bg-white px-3 py-1 text-[11px] font-semibold text-[#0B6357]">
                                Artikel Pilihan
                            </span>
                            <img
                                src="{{ $leadArticle->image ? asset('storage/' . $leadArticle->image) : $articleFallbackImages[0] }}"
                                alt="{{ $leadArticle->title }}"
                                class="h-full w-full object-cover"
                            >
                        </a>

                        <div class="p-6 sm:p-8 lg:p-9 flex flex-col justify-center">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-[#6E8580]">
                                <span class="rounded-full bg-[#EDF5F3] px-3 py-1 text-[11px] font-semibold text-[#0B6357]">
                                    {{ optional($leadArticle->category)->name ?? 'Kesehatan' }}
                                </span>
                                <span>&middot; {{ $leadMinutes }} menit baca</span>
                            </div>

                            <h2 class="mt-3.5 text-xl sm:text-2xl font-bold leading-snug text-[#0F2623]">
                                <a href="{{ route('articles.public.show', $leadArticle->slug) }}" class="hover:text-[#0B6357] transition">
                                    {{ $leadArticle->title }}
                                </a>
                            </h2>

                            <p class="mt-3 text-sm leading-relaxed text-[#425C57] line-clamp-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($leadArticle->content), 190) }}
                            </p>

                            <p class="mt-3.5 text-xs text-[#6E8580]">
                                Ditinjau oleh {{ $leadArticle->author->name ?? 'Tim Medis Helavio' }} &middot; {{ $leadArticle->created_at->isoFormat('D MMM YYYY') }}
                            </p>

                            <div class="mt-6 flex flex-wrap items-center gap-3">
                                <a href="{{ route('articles.public.show', $leadArticle->slug) }}"
                                   class="inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#09544A] transition">
                                    Baca Artikel
                                </a>
                                @auth
                                    <form method="POST" action="{{ route('articles.bookmark', $leadArticle->slug) }}">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center justify-center rounded-[10px] bg-[#EDF5F3] px-5 py-2.5 text-sm font-semibold text-[#0B6357] hover:bg-[#DCECE8] transition">
                                            Simpan
                                        </button>
                                    </form>
                                @endauth
                            </div>
                        </div>
                    </article>
                </section>
            @endif

            {{-- 3-Column Flat White Article Grid --}}
            <section class="mt-6">
                @if ($gridArticles->isNotEmpty())
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($gridArticles as $article)
                            @php $readMinutes = $estimateMinutes($article->content); @endphp
                            <article class="rounded-[20px] bg-white overflow-hidden flex flex-col">
                                <a href="{{ route('articles.public.show', $article->slug) }}"
                                   class="block h-[168px] bg-[#E5EFEA] overflow-hidden">
                                    <img
                                        src="{{ $article->image ? asset('storage/' . $article->image) : $articleFallbackImages[$loop->index % count($articleFallbackImages)] }}"
                                        alt="{{ $article->title }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover"
                                    >
                                </a>

                                <div class="p-5 flex flex-col flex-1">
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-[#0B6357]">
                                        {{ optional($article->category)->name ?? 'Kesehatan' }}
                                    </p>

                                    <h3 class="mt-2 text-base font-bold leading-snug text-[#0F2623]">
                                        <a href="{{ route('articles.public.show', $article->slug) }}" class="hover:text-[#0B6357] transition">
                                            {{ $article->title }}
                                        </a>
                                    </h3>

                                    <p class="mt-2 text-xs leading-relaxed text-[#425C57] line-clamp-3">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 130) }}
                                    </p>

                                    <div class="mt-auto pt-4 flex items-center justify-between gap-2 text-xs">
                                        <span class="font-semibold text-[#0B6357]">
                                            {{ $readMinutes }} menit baca
                                            <span class="font-normal text-[#6E8580]">&middot; {{ $article->created_at->isoFormat('D MMM YYYY') }}</span>
                                        </span>
                                        <a href="{{ route('articles.public.show', $article->slug) }}"
                                           class="inline-flex items-center gap-1 font-semibold text-[#0B6357] hover:text-[#09544A] transition shrink-0">
                                            Baca
                                            <span aria-hidden="true">&rarr;</span>
                                        </a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @elseif (!$leadArticle)
                    <div class="rounded-[20px] bg-white px-6 py-16 text-center">
                        <p class="text-base font-bold text-[#0F2623]">Belum ada artikel ditemukan</p>
                        <p class="mt-1.5 text-sm text-[#6E8580]">
                            Belum ada artikel yang tersedia untuk kategori atau kata kunci ini.
                        </p>
                        <a href="{{ route('articles.public.index') }}"
                           class="mt-5 inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#09544A] transition">
                            Lihat Semua Artikel
                        </a>
                    </div>
                @endif
            </section>

            {{-- Pagination --}}
            @if ($articles->hasPages())
                <div class="mt-10">
                    {{ $articles->appends(request()->only('search', 'category', 'from'))->links() }}
                </div>
            @endif

        </div>
    </main>

    <x-site-footer />

    <x-ai-orb />
</body>
</html>
