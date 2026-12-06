<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gejala &amp; Topik Tersimpan - Helavio</title>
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
                <h1 class="mt-1 text-[26px] font-bold tracking-tight text-[#0F2623] sm:text-[28px]">Kategori Gejala Penyakit</h1>
                <p class="mt-1 text-[13.5px] text-[#425C57]">Daftar panduan gejala penyakit yang Anda simpan untuk dipantau atau dibaca kembali.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('profile.saved-articles') }}" class="inline-flex items-center justify-center rounded-[12px] bg-white px-4 py-2.5 text-[13.5px] font-semibold text-[#425C57] transition hover:bg-[#EDF5F3] hover:text-[#0B6357]">
                    Artikel Tersimpan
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
            @forelse ($savedTopics as $savedTopic)
                <article class="flex flex-col rounded-[20px] bg-white p-6">
                    <div class="flex-1">
                        <span class="inline-flex rounded-full bg-[#EDF5F3] px-3 py-0.5 text-[11.5px] font-semibold text-[#0B6357]">
                            {{ $savedTopic['category_name'] }}
                        </span>
                        <h2 class="mt-3 text-[17px] font-bold leading-snug text-[#0F2623]">
                            <a href="{{ route('topics.show', ['category' => $savedTopic['category_slug'], 'topic' => $savedTopic['topic_slug']]) }}" class="transition hover:text-[#0B6357]">
                                {{ $savedTopic['title'] }}
                            </a>
                        </h2>
                        @if (!empty($savedTopic['summary']))
                            <p class="mt-2 text-[13.5px] leading-[1.6] text-[#425C57]">
                                {{ \Illuminate\Support\Str::limit($savedTopic['summary'], 125) }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-2.5 border-t border-[#DCE8E5] pt-4">
                        <a href="{{ route('topics.show', ['category' => $savedTopic['category_slug'], 'topic' => $savedTopic['topic_slug']]) }}" class="inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-4 py-2 text-[13px] font-semibold text-white transition hover:bg-[#09544A]">
                            Buka Panduan
                        </a>
                        <form method="POST" action="{{ route('topics.unbookmark', ['category' => $savedTopic['category_slug'], 'topic' => $savedTopic['topic_slug']]) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-[10px] px-3 py-2 text-[13px] font-semibold text-[#DC2626] transition hover:bg-[#FEF2F2]">
                                Hapus Simpanan
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="rounded-[20px] bg-white px-6 py-12 text-center md:col-span-2 lg:col-span-3">
                    <p class="text-[16px] font-bold text-[#0F2623]">Belum ada gejala penyakit tersimpan</p>
                    <p class="mt-1 text-[13.5px] text-[#6E8580]">Simpan topik kesehatan dari panduan kategori agar mudah diakses kembali di sini.</p>
                    <a href="{{ route('topics.all') }}" class="mt-5 inline-flex items-center justify-center rounded-[12px] bg-[#0B6357] px-5 py-2.5 text-[14px] font-semibold text-white transition hover:bg-[#09544A]">
                        Jelajahi Panduan Topik
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</main>

<x-ai-orb />
</body>
</html>
