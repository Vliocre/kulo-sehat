<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Artikel Tersimpan - Helavio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#F4F8F7] font-sans text-[#0F2623] antialiased">
<x-public-navbar />

<main class="py-8 sm:py-9">
    <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-0">
        {{-- HEADER ROW --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-[12.5px] font-semibold text-[#0B6357]">Profil &amp; Tersimpan</p>
                <h1 class="mt-1 text-[26px] font-bold tracking-tight text-[#0F2623] sm:text-[28px]">Artikel Tersimpan</h1>
                <p class="mt-1 text-[13.5px] text-[#425C57]">Daftar artikel kesehatan yang sudah Anda simpan untuk dibaca kembali.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('profile.symptoms') }}" class="inline-flex items-center justify-center rounded-[12px] bg-white px-4 py-2.5 text-[13.5px] font-semibold text-[#425C57] transition hover:bg-[#EDF5F3] hover:text-[#0B6357]">
                    Gejala &amp; Topik
                </a>
                <a href="{{ route('profile.edit') }}" class="inline-flex items-center justify-center rounded-[12px] bg-[#0B6357] px-5 py-2.5 text-[13.5px] font-semibold text-white transition hover:bg-[#09544A]">
                    Kembali ke Profil
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-5 rounded-[14px] border border-[#DCE8E5] bg-[#ECFDF3] px-5 py-3.5 text-[13.5px] font-medium text-[#15803D]">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($savedArticles as $savedArticle)
                @php
                    $wordCount = str_word_count(strip_tags((string) $savedArticle->content));
                    $readMinutes = max(1, (int) ceil($wordCount / 200));
                @endphp
                <article class="flex flex-col overflow-hidden rounded-[20px] bg-white">
                    <a href="{{ route('articles.public.show', $savedArticle->slug) }}" class="block">
                        @if ($savedArticle->image)
                            <img src="{{ asset('storage/' . $savedArticle->image) }}" alt="{{ $savedArticle->title }}" class="h-48 w-full object-cover">
                        @else
                            <div class="flex h-48 w-full items-center justify-center bg-[#EDF5F3] text-[13.5px] font-semibold text-[#0B6357]">
                                Artikel Helavio
                            </div>
                        @endif
                    </a>

                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex rounded-full bg-[#EDF5F3] px-3 py-0.5 text-[11.5px] font-semibold text-[#0B6357]">
                                {{ optional($savedArticle->category)->name ?? 'Kesehatan' }}
                            </span>
                            <span class="text-[12px] text-[#6E8580]">{{ $readMinutes }} menit baca</span>
                        </div>

                        <h2 class="mt-3 text-[17px] font-bold leading-snug text-[#0F2623]">
                            <a href="{{ route('articles.public.show', $savedArticle->slug) }}" class="transition hover:text-[#0B6357]">
                                {{ $savedArticle->title }}
                            </a>
                        </h2>

                        <p class="mt-2 flex-1 text-[13.5px] leading-[1.6] text-[#425C57]">
                            {{ \Illuminate\Support\Str::limit(strip_tags($savedArticle->content), 125) }}
                        </p>

                        <div class="mt-5 flex flex-wrap items-center justify-between gap-2.5 border-t border-[#DCE8E5] pt-4">
                            <a href="{{ route('articles.public.show', $savedArticle->slug) }}" class="inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-4 py-2 text-[13px] font-semibold text-white transition hover:bg-[#09544A]">
                                Baca Artikel
                            </a>
                            <form method="POST" action="{{ route('articles.unbookmark', $savedArticle->slug) }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-[10px] px-3 py-2 text-[13px] font-semibold text-[#DC2626] transition hover:bg-[#FEF2F2]">
                                    Hapus Simpanan
                                </button>
                            </form>
                        </div>
                    </div>
                </article>
            @empty
                <div class="rounded-[20px] bg-white px-6 py-12 text-center md:col-span-2 lg:col-span-3">
                    <p class="text-[16px] font-bold text-[#0F2623]">Belum ada artikel tersimpan</p>
                    <p class="mt-1 text-[13.5px] text-[#6E8580]">Jelajahi artikel kesehatan Helavio dan simpan bacaan penting untuk diakses kembali di sini.</p>
                    <a href="{{ route('articles.public.index') }}" class="mt-5 inline-flex items-center justify-center rounded-[12px] bg-[#0B6357] px-5 py-2.5 text-[14px] font-semibold text-white transition hover:bg-[#09544A]">
                        Cari Artikel
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</main>

<x-ai-orb />
</body>
</html>
