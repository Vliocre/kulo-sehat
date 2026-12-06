@extends('layouts.admin')

@section('title', 'Kelola Pengguna & Dokter')
@section('header-title', 'Kelola Pengguna & Dokter')
@section('header-subtitle', 'Halo, ' . Auth::user()->name)

@section('content')
    @if (session('success'))
        <div role="status" class="rounded-[14px] bg-[#ECFDF3] px-5 py-3.5 text-[13.5px] font-medium text-[#15803D]">
            {{ session('success') }}
        </div>
    @endif

    <section class="rounded-[20px] bg-white p-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between mb-5">
            <div>
                <h2 class="text-[17px] font-bold text-[#0F2623]">Daftar Pengguna &amp; Verifikasi Dokter</h2>
                <p class="mt-0.5 text-[13px] text-[#6E8580]">Kelola peran akun, tinjau dokumen STR/SIP, dan proses persetujuan dokter.</p>
            </div>
            <span class="inline-flex w-fit rounded-full bg-[#FFF7E6] px-3.5 py-1.5 text-[12px] font-semibold text-[#92400E]">
                {{ $pendingDoctorCount }} Dokter Menunggu Verifikasi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[920px] text-left text-[13.5px]">
                <thead>
                    <tr class="bg-[#F4F8F7] text-[11px] font-semibold uppercase tracking-wider text-[#6E8580]">
                        <th class="px-5 py-3.5 rounded-l-[10px]">Nama &amp; Email</th>
                        <th class="px-4 py-3.5">Biometrik</th>
                        <th class="px-4 py-3.5">Peran</th>
                        <th class="px-4 py-3.5">Verifikasi Dokter</th>
                        <th class="px-4 py-3.5">Dokumen</th>
                        <th class="px-4 py-3.5">Bergabung</th>
                        <th class="px-5 py-3.5 text-right rounded-r-[10px]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE8E5]">
                    @forelse ($users as $user)
                        @php
                            $doctorStatusKey = $user->doctor_verification_status ?? 'not_required';
                            $doctorStatusLabel = [
                                'not_required' => 'Tidak perlu',
                                'pending' => 'Menunggu',
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                            ][$doctorStatusKey] ?? ucfirst($doctorStatusKey);

                            $doctorBadgeClass = match ($doctorStatusKey) {
                                'pending' => 'bg-[#FFF7E6] text-[#92400E]',
                                'approved' => 'bg-[#ECFDF3] text-[#15803D]',
                                'rejected' => 'bg-[#FEF2F2] text-[#DC2626]',
                                default => 'bg-[#F4F8F7] text-[#6E8580]',
                            };

                            $roleBadgeClass = match ($user->role) {
                                'admin' => 'bg-[#FEF2F2] text-[#DC2626]',
                                'dokter' => 'bg-[#EDF5F3] text-[#0B6357]',
                                default => 'bg-[#F4F8F7] text-[#425C57]',
                            };
                        @endphp
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-bold text-[#0F2623]">{{ $user->name }}</p>
                                <p class="text-[12px] text-[#6E8580]">{{ $user->email }}</p>
                            </td>
                            <td class="px-4 py-4 text-[12.5px] text-[#425C57]">
                                <span>{{ $user->age ? $user->age . ' th' : '-' }}</span>
                                &middot;
                                <span>{{ $user->height ? rtrim(rtrim(number_format($user->height, 2, '.', ''), '0'), '.') . ' cm' : '-' }}</span>
                                &middot;
                                <span>{{ $user->weight ? rtrim(rtrim(number_format($user->weight, 2, '.', ''), '0'), '.') . ' kg' : '-' }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-[12px] font-semibold {{ $roleBadgeClass }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="inline-flex rounded-full px-3 py-1 text-[12px] font-semibold {{ $doctorBadgeClass }}">
                                    {{ $doctorStatusLabel }}
                                </span>
                            </td>
                            <td class="px-4 py-4 text-[12.5px] text-[#425C57]">
                                @if ($user->role === 'dokter')
                                    <div class="flex flex-col gap-1">
                                        <span class="text-[#6E8580]">IDI: {{ $user->doctor_idi_number ?: '-' }}</span>
                                        <div class="flex flex-wrap gap-2.5">
                                            @if ($user->doctor_str_file)
                                                <a href="{{ asset('storage/' . $user->doctor_str_file) }}"
                                                   target="_blank"
                                                   class="font-semibold text-[#0B6357] hover:underline">
                                                    Lihat STR
                                                </a>
                                            @endif
                                            @if ($user->doctor_sip_file)
                                                <a href="{{ asset('storage/' . $user->doctor_sip_file) }}"
                                                   target="_blank"
                                                   class="font-semibold text-[#0B6357] hover:underline">
                                                    Lihat SIP
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <span class="text-[#6E8580]">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-[#425C57]">
                                {{ $user->created_at->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-2.5">
                                    @if ($user->role === 'dokter' && $user->doctor_verification_status !== 'approved')
                                        <form action="{{ route('admin.users.approve-doctor', $user->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                    class="rounded-[10px] bg-[#0B6357] px-3.5 py-1.5 text-[12px] font-semibold text-white hover:bg-[#09544A] transition">
                                                Setujui
                                            </button>
                                        </form>
                                    @endif

                                    @if ($user->role === 'dokter' && $user->doctor_verification_status !== 'rejected')
                                        <form action="{{ route('admin.users.reject-doctor', $user->id) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                    class="rounded-[10px] bg-[#FEF2F2] px-3 py-1.5 text-[12px] font-semibold text-[#DC2626] hover:bg-[#FEE2E2] transition">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('admin.users.edit', $user->id) }}"
                                       class="text-[12.5px] font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                                        Edit
                                    </a>

                                    @if ($user->id !== auth()->id())
                                        <form action="{{ route('admin.users.destroy', $user) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus akun ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-[12.5px] font-semibold text-[#DC2626] hover:text-[#B91C1C] transition">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-[#6E8580]">
                                Tidak ada data pengguna ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($users->hasPages())
            <div class="mt-5 pt-4 border-t border-[#DCE8E5]">
                {{ $users->links() }}
            </div>
        @endif
    </section>
@endsection
