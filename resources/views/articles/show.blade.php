<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $article->title }} - Helavio</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F4F8F7] text-[#0F2623] font-sans antialiased min-h-screen flex flex-col">

    <x-public-navbar />

    @php
        $readMinutes = max(1, (int) ceil(str_word_count(trim(strip_tags((string) $article->content))) / 200));
    @endphp

    <main class="flex-1 py-8 pb-16">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0">

            {{-- Back Navigation --}}
            <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('articles.public.index') }}"
                   class="inline-flex items-center gap-1.5 text-sm font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                    <span aria-hidden="true">&larr;</span>
                    Kembali ke Artikel Kesehatan
                </a>
                @if ($article->category)
                    <a href="{{ route('articles.public.index', ['category' => $article->category->slug]) }}"
                       class="rounded-full bg-[#EDF5F3] px-3.5 py-1 text-xs font-semibold text-[#0B6357] hover:bg-[#DCECE8] transition">
                        {{ $article->category->name }}
                    </a>
                @endif
            </div>

            <div class="grid lg:grid-cols-[minmax(0,1fr)_320px] gap-7 items-start">

                {{-- Editorial Reader Card --}}
                <article class="rounded-[24px] bg-white p-6 sm:p-9 lg:p-10 space-y-6">
                    {{-- Meta Bar --}}
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-[#6E8580]">
                        @if ($article->category)
                            <span class="inline-flex items-center rounded-full bg-[#EDF5F3] px-3 py-1 text-[11px] font-semibold text-[#0B6357]">
                                {{ $article->category->name }}
                            </span>
                        @endif
                        <span>{{ $readMinutes }} menit baca</span>
                        <span>&middot;</span>
                        <span>
                            Penulis:
                            @if ($article->author)
                                <a href="{{ route('authors.show', $article->author->id) }}" class="font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                                    {{ $article->author->name }}
                                </a>
                            @else
                                <span class="font-semibold text-[#0F2623]">Helavio Editorial</span>
                            @endif
                        </span>
                        <span>&middot;</span>
                        <span>{{ $article->created_at->isoFormat('dddd, D MMMM YYYY, HH:mm') }} WIB</span>
                    </div>

                    {{-- Title --}}
                    <h1 class="text-2xl sm:text-3xl lg:text-[34px] font-bold leading-tight tracking-tight text-[#0F2623]">
                        {{ $article->title }}
                    </h1>

                    {{-- Flash Status --}}
                    @if (session('success'))
                        <div class="rounded-[12px] bg-[#ECFDF3] px-4 py-3 text-sm font-medium text-[#15803D]">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Cover Image --}}
                    @if ($article->image)
                        <div class="overflow-hidden rounded-[18px] bg-[#E5EFEA]">
                            <img
                                src="{{ asset('storage/' . $article->image) }}"
                                alt="{{ $article->title }}"
                                class="w-full h-[260px] sm:h-[380px] object-cover"
                            >
                        </div>
                    @endif

                    {{-- Article Body --}}
                    <div class="prose prose-base sm:prose-lg max-w-none prose-headings:text-[#0F2623] prose-p:text-[#425C57] prose-li:text-[#425C57] prose-a:text-[#0B6357] prose-strong:text-[#0F2623] leading-relaxed">
                        {!! $article->content !!}
                    </div>

                    {{-- Bookmark & Action Bar --}}
                    @auth
                        <div class="border-t border-[#DCE8E5] pt-6 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-3">
                                @if ($isBookmarked)
                                    <form method="POST" action="{{ route('articles.unbookmark', $article->slug) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-2 rounded-[10px] bg-[#FEF2F2] px-5 py-2.5 text-sm font-semibold text-[#DC2626] hover:bg-[#FEE2E2] transition">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Hapus dari Simpanan
                                        </button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('articles.bookmark', $article->slug) }}">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-2 rounded-[10px] bg-[#0B6357] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#09544A] transition">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-4-7 4V5z" />
                                            </svg>
                                            Simpan Artikel
                                        </button>
                                    </form>
                                @endif

                                <a href="{{ route('ai-assistant.index', ['prompt' => 'Bantu jelaskan poin penting dari artikel: ' . $article->title]) }}"
                                   class="inline-flex items-center justify-center rounded-[10px] bg-[#EDF5F3] px-5 py-2.5 text-sm font-semibold text-[#0B6357] hover:bg-[#DCECE8] transition">
                                    Tanya Alice AI
                                </a>
                            </div>

                            <a href="{{ route('profile.saved-articles') }}"
                               class="text-xs font-semibold text-[#6E8580] hover:text-[#0B6357] transition">
                                Lihat Artikel Tersimpan &rarr;
                            </a>
                        </div>
                    @endauth

                    {{-- Related Articles (Baca Juga) --}}
                    @if ($recommendedArticles->isNotEmpty())
                        <div class="border-t border-[#DCE8E5] pt-6">
                            <p class="text-xs font-bold uppercase tracking-wider text-[#0B6357]">Baca Juga</p>
                            <div class="mt-3.5 grid sm:grid-cols-2 gap-3">
                                @foreach ($recommendedArticles->take(4) as $related)
                                    <a href="{{ route('articles.public.show', $related->slug) }}"
                                       class="flex items-start gap-3 rounded-[14px] bg-[#F4F8F7] p-3.5 hover:bg-[#EDF5F3] transition">
                                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-white text-xs font-bold text-[#0B6357]">
                                            {{ $loop->iteration }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold leading-snug text-[#0F2623]">
                                                {{ $related->title }}
                                            </p>
                                            <p class="mt-1 text-xs text-[#6E8580]">
                                                {{ $related->created_at->isoFormat('D MMM YYYY') }}
                                            </p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </article>

                {{-- Right Sidebar --}}
                <aside class="space-y-5 lg:sticky lg:top-[96px]">
                    <div class="rounded-[20px] bg-white p-6">
                        <p class="text-xs font-bold uppercase tracking-wider text-[#6E8580]">
                            Disarankan untuk Anda
                        </p>
                        <div class="mt-4 space-y-2.5">
                            @forelse ($recommendedArticles as $index => $recommended)
                                <a href="{{ route('articles.public.show', $recommended->slug) }}"
                                   class="flex items-start gap-3 rounded-[14px] p-2.5 hover:bg-[#F4F8F7] transition">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#EDF5F3] text-xs font-bold text-[#0B6357]">
                                        {{ $index + 1 }}
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold leading-snug text-[#0F2623]">
                                            {{ $recommended->title }}
                                        </p>
                                        <p class="mt-1 text-xs text-[#6E8580]">
                                            {{ $recommended->created_at->isoFormat('D MMM YYYY') }}
                                        </p>
                                    </div>
                                </a>
                            @empty
                                <p class="text-sm text-[#6E8580]">Belum ada rekomendasi artikel lain.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="rounded-[20px] bg-[#0B6357] p-6 text-white">
                        <p class="text-xs font-semibold text-[#BBDAD4]">Butuh pendapat dokter?</p>
                        <h2 class="mt-1.5 text-base font-bold text-white leading-snug">
                            Konsultasikan keluhan Anda lebih lanjut
                        </h2>
                        <p class="mt-2 text-xs leading-relaxed text-[#D6EAE6]">
                            Informasi artikel bersifat edukatif. Gunakan fitur Keluhan atau Pilih Dokter untuk penanganan yang sesuai.
                        </p>
                        <div class="mt-4 flex flex-col gap-2">
                            <a href="{{ route('doctors.index') }}"
                               class="inline-flex items-center justify-center rounded-[10px] bg-white px-4 py-2.5 text-xs font-semibold text-[#0B6357] hover:bg-[#EDF5F3] transition">
                                Pilih Dokter
                            </a>
                            <a href="{{ route('ai-assistant.index') }}"
                               class="inline-flex items-center justify-center rounded-[10px] bg-[#09544A] px-4 py-2.5 text-xs font-semibold text-white hover:bg-[#07443C] transition">
                                Tanya Alice AI
                            </a>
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
