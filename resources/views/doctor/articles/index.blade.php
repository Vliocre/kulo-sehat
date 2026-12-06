<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Artikel Dokter · Helavio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important;}</style>
</head>
<body class="min-h-screen bg-[#F4F8F7] font-sans antialiased text-[#0F2623]">

    <x-public-navbar :show-search="false" />

    <main class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0 py-8 space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-[26px] sm:text-[28px] font-bold tracking-tight text-[#0F2623]">
                    Kelola Artikel Saya
                </h1>
                <p class="mt-1 text-[14px] text-[#6E8580]">
                    Sunting, perbarui, atau terbitkan artikel medis untuk edukasi pasien Helavio.
                </p>
            </div>
            <a href="{{ route('doctor.articles.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#0B6357] px-5 py-2.5 text-[13.5px] font-semibold text-white hover:bg-[#09544A] transition w-fit">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                </svg>
                Buat Artikel Baru
            </a>
        </div>

        @if (session('success'))
            <div role="status" class="rounded-[14px] bg-[#ECFDF3] px-5 py-3.5 text-[13.5px] font-medium text-[#15803D]">
                {{ session('success') }}
            </div>
        @endif

        {{-- Flat White Articles Table --}}
        <section class="rounded-[20px] bg-white p-6 sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <h2 class="text-[18px] font-bold text-[#0F2623]">Daftar Artikel</h2>
                <span class="inline-flex rounded-full bg-[#EDF5F3] px-3.5 py-1 text-[12px] font-semibold text-[#0B6357]">
                    {{ $articles->total() }} Artikel
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-[13.5px]">
                    <thead>
                        <tr class="bg-[#F4F8F7] text-[11px] font-semibold uppercase tracking-wider text-[#6E8580]">
                            <th class="px-5 py-3.5 rounded-l-[10px]">Judul</th>
                            <th class="px-5 py-3.5">Kategori</th>
                            <th class="px-5 py-3.5">Tanggal Publikasi</th>
                            <th class="px-5 py-3.5 text-right rounded-r-[10px]">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#DCE8E5]">
                        @forelse ($articles as $article)
                            <tr>
                                <td class="px-5 py-4 font-semibold text-[#0F2623]">
                                    {{ $article->title }}
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full bg-[#EDF5F3] px-3 py-1 text-[12px] font-semibold text-[#0B6357]">
                                        {{ $article->category->name ?? 'Umum' }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-[#425C57]">
                                    {{ $article->created_at->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex items-center gap-3 text-[13px] font-semibold">
                                        <a href="{{ route('doctor.articles.edit', $article) }}"
                                           class="text-[#0B6357] hover:text-[#09544A] transition">
                                            Edit
                                        </a>
                                        <form action="{{ route('doctor.articles.destroy', $article) }}"
                                              method="POST"
                                              class="inline-block"
                                              onsubmit="return confirm('Hapus artikel ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[#DC2626] hover:text-[#B91C1C] transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-12 text-center text-[#6E8580]">
                                    Anda belum menulis artikel.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($articles->hasPages())
                <div class="mt-5 pt-4 border-t border-[#DCE8E5]">
                    {{ $articles->links() }}
                </div>
            @endif
        </section>
    </main>

</body>
</html>
