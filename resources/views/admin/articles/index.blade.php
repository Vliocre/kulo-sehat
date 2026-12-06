@extends('layouts.admin')

@section('title', 'Kelola Artikel')
@section('header-title', 'Manajemen Konten, Premium & Penarikan')
@section('header-subtitle', 'Halo, ' . Auth::user()->name)
@section('header-actions')
    <a href="{{ route('admin.articles.create') }}"
       class="inline-flex items-center gap-1.5 rounded-[10px] bg-[#0B6357] px-4 py-1.5 text-[13px] font-semibold text-white hover:bg-[#09544A] transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
        </svg>
        Tulis Artikel Baru
    </a>
@endsection

@section('content')
    {{-- Sub-Navigation Tabs --}}
    <nav class="flex items-center gap-6 border-b border-[#DCE8E5] overflow-x-auto text-[13.5px]">
        <a href="{{ route('admin.withdrawals.index') }}"
           class="whitespace-nowrap pb-3 font-medium text-[#6E8580] hover:text-[#0F2623] transition">
            Penarikan Dokter
        </a>
        <a href="{{ route('admin.premium.index') }}"
           class="whitespace-nowrap pb-3 font-medium text-[#6E8580] hover:text-[#0F2623] transition">
            Layanan Premium
        </a>
        <a href="{{ route('admin.articles.index') }}"
           class="whitespace-nowrap pb-3 font-semibold text-[#0B6357] border-b-2 border-[#0B6357]">
            Artikel
        </a>
        <a href="{{ route('admin.topic-guides.index') }}"
           class="whitespace-nowrap pb-3 font-medium text-[#6E8580] hover:text-[#0F2623] transition">
            Konten Topik
        </a>
        <a href="{{ route('admin.users.index') }}"
           class="whitespace-nowrap pb-3 font-medium text-[#6E8580] hover:text-[#0F2623] transition">
            Pengguna
        </a>
    </nav>

    @if (session('success'))
        <div role="status" class="rounded-[14px] bg-[#ECFDF3] px-5 py-3.5 text-[13.5px] font-medium text-[#15803D]">
            {{ session('success') }}
        </div>
    @endif

    <section class="rounded-[20px] bg-white p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div>
                <h2 class="text-[17px] font-bold text-[#0F2623]">Daftar Artikel Kesehatan</h2>
                <p class="mt-0.5 text-[13px] text-[#6E8580]">Pantau, sunting, dan publikasikan artikel edukasi medis.</p>
            </div>
            <span class="inline-flex rounded-full bg-[#EDF5F3] px-3.5 py-1 text-[12px] font-semibold text-[#0B6357]">
                {{ $articles->total() }} Artikel
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[680px] text-left text-[13.5px]">
                <thead>
                    <tr class="bg-[#F4F8F7] text-[11px] font-semibold uppercase tracking-wider text-[#6E8580]">
                        <th class="px-5 py-3.5 rounded-l-[10px]">Judul</th>
                        <th class="px-4 py-3.5">Penulis</th>
                        <th class="px-4 py-3.5">Kategori</th>
                        <th class="px-5 py-3.5 text-right rounded-r-[10px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE8E5]">
                    @forelse ($articles as $article)
                        <tr>
                            <td class="px-5 py-4 font-semibold text-[#0F2623]">
                                {{ \Illuminate\Support\Str::limit($article->title, 65) }}
                            </td>
                            <td class="px-4 py-4 text-[#425C57]">
                                {{ $article->author->name ?? 'N/A' }}
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full bg-[#EDF5F3] px-3 py-1 text-[12px] font-semibold text-[#0B6357]">
                                    {{ $article->category->name ?? 'Tidak ada' }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-3 text-[13px] font-semibold">
                                    <a href="{{ route('admin.articles.edit', $article->id) }}"
                                       class="text-[#0B6357] hover:text-[#09544A] transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.articles.destroy', $article->id) }}"
                                          method="POST"
                                          class="inline-block"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus artikel ini?');">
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
                                Tidak ada artikel ditemukan.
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
@endsection
