@extends('layouts.admin')

@section('title', 'Konten Topik')
@section('header-title', 'Manajemen Konten, Premium & Penarikan')
@section('header-subtitle', 'Halo, ' . Auth::user()->name)
@section('header-actions')
    <form method="POST" action="{{ route('admin.topic-guides.import-defaults') }}"
          onsubmit="return confirm('Impor semua panduan topik bawaan ke database?');">
        @csrf
        <button type="submit"
                class="inline-flex items-center rounded-[10px] border border-[#DCE8E5] bg-[#EDF5F3] px-3.5 py-1.5 text-[13px] font-semibold text-[#0B6357] hover:bg-[#DCECE8] transition">
            Import Default Topik
        </button>
    </form>
    <a href="{{ route('admin.topic-guides.create') }}"
       class="inline-flex items-center gap-1.5 rounded-[10px] bg-[#0B6357] px-4 py-1.5 text-[13px] font-semibold text-white hover:bg-[#09544A] transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
        </svg>
        Tambah Panduan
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
           class="whitespace-nowrap pb-3 font-medium text-[#6E8580] hover:text-[#0F2623] transition">
            Artikel
        </a>
        <a href="{{ route('admin.topic-guides.index') }}"
           class="whitespace-nowrap pb-3 font-semibold text-[#0B6357] border-b-2 border-[#0B6357]">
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
                <h2 class="text-[17px] font-bold text-[#0F2623]">Panduan Topik Kesehatan</h2>
                <p class="mt-0.5 text-[13px] text-[#6E8580]">Kelola teks gejala, perawatan, pencegahan, dan tanda bahaya setiap kategori usia.</p>
            </div>
            <span class="inline-flex rounded-full bg-[#EDF5F3] px-3.5 py-1 text-[12px] font-semibold text-[#0B6357]">
                {{ $guides->total() }} Panduan
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-[13.5px]">
                <thead>
                    <tr class="bg-[#F4F8F7] text-[11px] font-semibold uppercase tracking-wider text-[#6E8580]">
                        <th class="px-5 py-3.5 rounded-l-[10px]">Kategori</th>
                        <th class="px-4 py-3.5">Topik</th>
                        <th class="px-4 py-3.5">Judul</th>
                        <th class="px-4 py-3.5">Diperbarui</th>
                        <th class="px-5 py-3.5 text-right rounded-r-[10px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE8E5]">
                    @forelse ($guides as $guide)
                        <tr>
                            <td class="px-5 py-4">
                                <span class="inline-flex rounded-full bg-[#EDF5F3] px-3 py-1 text-[12px] font-semibold text-[#0B6357]">
                                    {{ $categories[$guide->category_slug] ?? $guide->category_slug }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-[#425C57]">{{ $guide->topic_slug }}</td>
                            <td class="px-4 py-4 font-semibold text-[#0F2623]">
                                {{ \Illuminate\Support\Str::limit($guide->title, 65) }}
                            </td>
                            <td class="px-4 py-4 text-[#6E8580]">
                                {{ $guide->updated_at?->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-3 text-[13px] font-semibold">
                                    <a href="{{ route('admin.topic-guides.edit', $guide) }}"
                                       class="text-[#0B6357] hover:text-[#09544A] transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.topic-guides.destroy', $guide) }}"
                                          method="POST"
                                          class="inline-block"
                                          onsubmit="return confirm('Hapus panduan ini?');">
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
                            <td colspan="5" class="px-5 py-12 text-center text-[#6E8580]">
                                Belum ada panduan topik. Tambahkan baru atau gunakan tombol Import Default Topik di kanan atas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($guides->hasPages())
            <div class="mt-5 pt-4 border-t border-[#DCE8E5]">
                {{ $guides->links() }}
            </div>
        @endif
    </section>
@endsection
