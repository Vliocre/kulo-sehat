@extends('layouts.admin')

@section('title', 'Layanan Premium')
@section('header-title', 'Manajemen Konten, Premium & Penarikan')
@section('header-subtitle', 'Halo, ' . Auth::user()->name)

@section('content')
    {{-- Sub-Navigation Tabs --}}
    <nav class="flex items-center gap-6 border-b border-[#DCE8E5] overflow-x-auto text-[13.5px]">
        <a href="{{ route('admin.withdrawals.index') }}"
           class="whitespace-nowrap pb-3 font-medium text-[#6E8580] hover:text-[#0F2623] transition">
            Penarikan Dokter
        </a>
        <a href="{{ route('admin.premium.index') }}"
           class="whitespace-nowrap pb-3 font-semibold text-[#0B6357] border-b-2 border-[#0B6357]">
            Layanan Premium
        </a>
        <a href="{{ route('admin.articles.index') }}"
           class="whitespace-nowrap pb-3 font-medium text-[#6E8580] hover:text-[#0F2623] transition">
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
                <h2 class="text-[17px] font-bold text-[#0F2623]">Pengguna Helavio Plus Aktif</h2>
                <p class="mt-0.5 text-[13px] text-[#6E8580]">Pantau masa aktif akun Premium dan riwayat percakapan pasien.</p>
            </div>
            <span class="inline-flex rounded-full bg-[#ECFDF3] px-3.5 py-1 text-[12px] font-semibold text-[#15803D]">
                {{ $premiumUsers->total() }} Aktif
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-[13.5px]">
                <thead>
                    <tr class="bg-[#F4F8F7] text-[11px] font-semibold uppercase tracking-wider text-[#6E8580]">
                        <th class="px-5 py-3.5 rounded-l-[10px]">Pengguna</th>
                        <th class="px-4 py-3.5">Email</th>
                        <th class="px-4 py-3.5">Aktif Sampai</th>
                        <th class="px-4 py-3.5">Percakapan</th>
                        <th class="px-5 py-3.5 text-right rounded-r-[10px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE8E5]">
                    @forelse ($premiumUsers as $user)
                        @php
                            $conversations = $user->keluhans()->where('jenis', 'premium')->latest()->get();
                        @endphp
                        <tr>
                            <td class="px-5 py-4 font-bold text-[#0F2623]">
                                @if ($conversations->isNotEmpty())
                                    <a class="text-[#0B6357] hover:underline" href="{{ route('admin.premium.show', $conversations->first()) }}">
                                        {{ $user->name }}
                                    </a>
                                @else
                                    {{ $user->name }}
                                @endif
                            </td>
                            <td class="px-4 py-4 text-[#425C57]">{{ $user->email }}</td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full bg-[#ECFDF3] px-3 py-1 text-[12px] font-semibold text-[#15803D]">
                                    {{ $user->premium_until->translatedFormat('d M Y') }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-2">
                                    @forelse ($conversations as $conversation)
                                        <a class="inline-flex rounded-full bg-[#EDF5F3] px-3 py-1 text-[12px] font-semibold text-[#0B6357] hover:bg-[#DCECE8] transition"
                                           href="{{ route('admin.premium.show', $conversation) }}">
                                            {{ $conversation->judul }}
                                        </a>
                                    @empty
                                        <span class="text-[#6E8580]">Belum ada chat</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <form method="POST"
                                      action="{{ route('admin.premium.revoke', $user) }}"
                                      onsubmit="return confirm('Cabut layanan Premium pengguna ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="rounded-[10px] bg-[#FEF2F2] px-3.5 py-1.5 text-[12px] font-semibold text-[#DC2626] hover:bg-[#FEE2E2] transition">
                                        Cabut Premium
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-[#6E8580]">
                                Tidak ada akun Premium aktif.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($premiumUsers->hasPages())
            <div class="mt-5 pt-4 border-t border-[#DCE8E5]">
                {{ $premiumUsers->links() }}
            </div>
        @endif
    </section>
@endsection
