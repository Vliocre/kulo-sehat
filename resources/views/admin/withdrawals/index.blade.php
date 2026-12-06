@extends('layouts.admin')

@php
    $activeStatus = $filters['status'] ?? '';
@endphp

@section('title', 'Pengajuan Penarikan')
@section('header-title', 'Manajemen Konten, Premium & Penarikan')
@section('header-subtitle', 'Halo, ' . Auth::user()->name)

@section('content')
    {{-- Sub-Navigation Tabs (Exact Figma 2156:628) --}}
    <nav class="flex items-center gap-6 border-b border-[#DCE8E5] overflow-x-auto text-[13.5px]">
        <a href="{{ route('admin.withdrawals.index') }}"
           class="whitespace-nowrap pb-3 font-semibold text-[#0B6357] border-b-2 border-[#0B6357]">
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

    {{-- 4 Flat White KPI Summary Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="rounded-[20px] bg-white p-5">
            <p class="text-[12.5px] font-medium text-[#6E8580]">Pembayaran Premium</p>
            <p class="mt-2 text-[24px] font-bold leading-tight text-[#0F2623]">
                Rp{{ number_format($grossRevenue, 0, ',', '.') }}
            </p>
            <p class="mt-1.5 text-[12px] text-[#6E8580]">Total pembayaran berhasil</p>
        </div>
        <div class="rounded-[20px] bg-white p-5">
            <p class="text-[12.5px] font-medium text-[#6E8580]">Bagian Dokter</p>
            <p class="mt-2 text-[24px] font-bold leading-tight text-[#0B6357]">
                Rp{{ number_format($doctorRevenue, 0, ',', '.') }}
            </p>
            <p class="mt-1.5 text-[12px] text-[#6E8580]">{{ config('premium.doctor_share_percent', 30) }}% dari pembayaran</p>
        </div>
        <div class="rounded-[20px] bg-white p-5">
            <p class="text-[12.5px] font-medium text-[#6E8580]">Menunggu Diproses</p>
            <p class="mt-2 text-[24px] font-bold leading-tight text-[#D97706]">
                Rp{{ number_format($pendingWithdrawals, 0, ',', '.') }}
            </p>
            <p class="mt-1.5 text-[12px] text-[#92400E]">Pengajuan menunggu admin</p>
        </div>
        <div class="rounded-[20px] bg-white p-5">
            <p class="text-[12.5px] font-medium text-[#6E8580]">Saldo Dokter Tersedia</p>
            <p class="mt-2 text-[24px] font-bold leading-tight text-[#0F2623]">
                Rp{{ number_format($availableBalance, 0, ',', '.') }}
            </p>
            <p class="mt-1.5 text-[12px] text-[#6E8580]">Belum dicadangkan</p>
        </div>
    </section>

    {{-- Main Flat White Withdrawals Card --}}
    <section class="rounded-[20px] bg-white p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between mb-5">
            <h2 class="text-[17px] font-bold text-[#0F2623]">Pengajuan Penarikan Saldo Dokter</h2>
            <div class="flex flex-wrap items-center gap-2 text-[12px] font-semibold">
                <a href="{{ route('admin.withdrawals.index') }}"
                   class="rounded-full px-3.5 py-1 transition {{ $activeStatus === '' ? 'bg-[#EDF5F3] text-[#0B6357]' : 'bg-[#F4F8F7] text-[#425C57] hover:text-[#0F2623]' }}">
                    Semua ({{ $requests->total() }})
                </a>
                <a href="{{ route('admin.withdrawals.index', array_merge(request()->except('page'), ['status' => 'menunggu'])) }}"
                   class="rounded-full px-3.5 py-1 transition {{ $activeStatus === 'menunggu' ? 'bg-[#FFF7E6] text-[#92400E]' : 'bg-[#F4F8F7] text-[#425C57] hover:text-[#0F2623]' }}">
                    Menunggu
                </a>
                <a href="{{ route('admin.withdrawals.index', array_merge(request()->except('page'), ['status' => 'disetujui'])) }}"
                   class="rounded-full px-3.5 py-1 transition {{ $activeStatus === 'disetujui' ? 'bg-[#ECFDF3] text-[#15803D]' : 'bg-[#F4F8F7] text-[#425C57] hover:text-[#0F2623]' }}">
                    Disetujui
                </a>
                <a href="{{ route('admin.withdrawals.index', array_merge(request()->except('page'), ['status' => 'ditolak'])) }}"
                   class="rounded-full px-3.5 py-1 transition {{ $activeStatus === 'ditolak' ? 'bg-[#FEF2F2] text-[#DC2626]' : 'bg-[#F4F8F7] text-[#425C57] hover:text-[#0F2623]' }}">
                    Ditolak
                </a>
            </div>
        </div>

        {{-- Date & Status Filter Bar --}}
        <form method="GET" action="{{ route('admin.withdrawals.index') }}" class="mb-5 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end rounded-[14px] bg-[#F4F8F7] p-4">
            <div>
                <label class="block text-[12px] font-semibold text-[#425C57]">Status</label>
                <select name="status" class="mt-1.5 block w-full rounded-[10px] border border-[#DCE8E5] bg-white px-3 py-2 text-[13px] text-[#0F2623] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357]">
                    <option value="">Semua status</option>
                    @foreach (['menunggu', 'disetujui', 'ditolak'] as $status)
                        <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-[12px] font-semibold text-[#425C57]">Dari Tanggal</label>
                <input type="date" name="from" value="{{ $filters['from'] ?? '' }}"
                       class="mt-1.5 block w-full rounded-[10px] border border-[#DCE8E5] bg-white px-3 py-2 text-[13px] text-[#0F2623] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357]">
            </div>
            <div>
                <label class="block text-[12px] font-semibold text-[#425C57]">Sampai Tanggal</label>
                <input type="date" name="to" value="{{ $filters['to'] ?? '' }}"
                       class="mt-1.5 block w-full rounded-[10px] border border-[#DCE8E5] bg-white px-3 py-2 text-[13px] text-[#0F2623] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357]">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="rounded-[10px] bg-[#0B6357] px-4 py-2 text-[13px] font-semibold text-white hover:bg-[#09544A] transition">
                    Terapkan
                </button>
                <a href="{{ route('admin.withdrawals.index') }}"
                   class="rounded-[10px] border border-[#DCE8E5] bg-white px-4 py-2 text-[13px] font-semibold text-[#425C57] hover:text-[#0F2623] transition">
                    Reset
                </a>
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left text-[13.5px]">
                <thead>
                    <tr class="bg-[#F4F8F7] text-[11px] font-semibold uppercase tracking-wider text-[#6E8580]">
                        <th class="px-5 py-3.5 rounded-l-[10px]">Dokter</th>
                        <th class="px-4 py-3.5">Nominal</th>
                        <th class="px-4 py-3.5">Rekening Tujuan</th>
                        <th class="px-4 py-3.5">Tanggal</th>
                        <th class="px-4 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right rounded-r-[10px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE8E5]">
                    @forelse ($requests as $item)
                        @php
                            $badgeClass = $item->proof_path
                                ? 'bg-[#ECFDF3] text-[#15803D]'
                                : match ($item->status) {
                                    'disetujui' => 'bg-[#EDF5F3] text-[#0B6357]',
                                    'ditolak' => 'bg-[#FEF2F2] text-[#DC2626]',
                                    default => 'bg-[#FFF7E6] text-[#92400E]',
                                };
                            $statusLabel = $item->proof_path ? 'Dibayar' : ucfirst($item->status);
                        @endphp
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-[#0F2623]">{{ $item->doctor?->name ?? 'Akun dokter dihapus' }}</p>
                                <p class="text-[12px] text-[#6E8580]">{{ $item->doctor?->email }}</p>
                            </td>
                            <td class="px-4 py-4 font-bold text-[#0F2623]">
                                Rp{{ number_format($item->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-4 py-4 text-[#425C57]">
                                @if ($item->payout_account_number)
                                    {{ $item->payout_provider }} &middot; {{ $item->payout_account_number }}
                                @else
                                    <span class="text-[#92400E]">Belum diisi</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-[#425C57]">
                                {{ $item->created_at->timezone(config('app.timezone'))->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-[12px] font-semibold {{ $badgeClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center justify-end gap-3">
                                    @if ($item->status === 'menunggu')
                                        <form method="POST" action="{{ route('admin.withdrawals.approve', $item) }}"
                                              onsubmit="return confirm('Setujui pengajuan ini? Ini hanya mencatat persetujuan, bukan bukti transfer.');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="rounded-[10px] bg-[#0B6357] px-3.5 py-1.5 text-[12px] font-semibold text-white hover:bg-[#09544A] transition">
                                                Setujui
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.withdrawals.show', $item) }}#tolak"
                                           class="text-[12.5px] font-semibold text-[#DC2626] hover:text-[#B91C1C] transition">
                                            Tolak
                                        </a>
                                    @elseif ($item->status === 'disetujui' && !$item->proof_path)
                                        <a href="{{ route('admin.withdrawals.show', $item) }}"
                                           class="rounded-[10px] bg-[#0B6357] px-3.5 py-1.5 text-[12px] font-semibold text-white hover:bg-[#09544A] transition">
                                            Tandai Dibayar
                                        </a>
                                    @elseif ($item->proof_path)
                                        <a href="{{ route('admin.withdrawals.proof', $item) }}"
                                           target="_blank"
                                           class="text-[12.5px] font-medium text-[#6E8580] hover:text-[#0B6357] transition">
                                            Bukti Terunggah
                                        </a>
                                    @endif

                                    <a href="{{ route('admin.withdrawals.show', $item) }}"
                                       class="text-[12.5px] font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                                        Detail
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-[#6E8580]">
                                Belum ada pengajuan yang cocok dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Footer Summary Strip --}}
        <div class="mt-5 rounded-[12px] bg-[#F4F8F7] px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-[12.5px]">
            <p class="text-[#425C57]">
                Menampilkan {{ $requests->count() }} dari {{ $requests->total() }} pengajuan &middot; Total menunggu verifikasi: Rp{{ number_format($pendingWithdrawals, 0, ',', '.') }}
            </p>
            <p class="font-bold text-[#0B6357]">
                Total dicadangkan: Rp{{ number_format($reservedWithdrawals, 0, ',', '.') }}
            </p>
        </div>

        @if ($requests->hasPages())
            <div class="mt-5 pt-4 border-t border-[#DCE8E5]">
                {{ $requests->links() }}
            </div>
        @endif
    </section>
@endsection
