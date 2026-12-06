@extends('layouts.admin')

@php
    $badgeClass = $withdrawal->proof_path
        ? 'bg-[#ECFDF3] text-[#15803D]'
        : match ($withdrawal->status) {
            'disetujui' => 'bg-[#EDF5F3] text-[#0B6357]',
            'ditolak' => 'bg-[#FEF2F2] text-[#DC2626]',
            default => 'bg-[#FFF7E6] text-[#92400E]',
        };
    $statusLabel = $withdrawal->proof_path ? 'Dibayar' : ucfirst($withdrawal->status);
@endphp

@section('title', 'Detail Pengajuan Penarikan')
@section('header-title', 'Detail Pengajuan Penarikan')
@section('header-subtitle', 'Halo, ' . Auth::user()->name)
@section('header-actions')
    <a href="{{ route('admin.withdrawals.index') }}"
       class="inline-flex items-center rounded-[10px] border border-[#DCE8E5] bg-[#F4F8F7] px-3.5 py-1.5 text-[13px] font-semibold text-[#425C57] hover:border-[#0B6357] hover:text-[#0B6357] transition">
        &larr; Kembali ke Daftar
    </a>
@endsection

@section('content')
    @if (session('success'))
        <div role="status" class="rounded-[14px] bg-[#ECFDF3] px-5 py-3.5 text-[13.5px] font-medium text-[#15803D]">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-[14px] bg-[#FEF2F2] px-5 py-3.5 text-[13.5px] font-medium text-[#DC2626]">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- 4 Flat White KPI Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="rounded-[20px] bg-white p-5">
            <p class="text-[12.5px] font-medium text-[#6E8580]">Pembayaran Dokter</p>
            <p class="mt-2 text-[24px] font-bold leading-tight text-[#0F2623]">
                Rp{{ number_format($grossRevenue, 0, ',', '.') }}
            </p>
            <p class="mt-1.5 text-[12px] text-[#6E8580]">Pembayaran Premium berhasil</p>
        </div>
        <div class="rounded-[20px] bg-white p-5">
            <p class="text-[12.5px] font-medium text-[#6E8580]">Hak Dokter</p>
            <p class="mt-2 text-[24px] font-bold leading-tight text-[#0B6357]">
                Rp{{ number_format($doctorRevenue, 0, ',', '.') }}
            </p>
            <p class="mt-1.5 text-[12px] text-[#6E8580]">{{ $doctorSharePercent }}% dari pembayaran</p>
        </div>
        <div class="rounded-[20px] bg-white p-5">
            <p class="text-[12.5px] font-medium text-[#6E8580]">Sudah Dicadangkan</p>
            <p class="mt-2 text-[24px] font-bold leading-tight text-[#D97706]">
                Rp{{ number_format($reservedWithdrawals, 0, ',', '.') }}
            </p>
            <p class="mt-1.5 text-[12px] text-[#92400E]">Pengajuan aktif</p>
        </div>
        <div class="rounded-[20px] bg-white p-5">
            <p class="text-[12.5px] font-medium text-[#6E8580]">Saldo Tersedia</p>
            <p class="mt-2 text-[24px] font-bold leading-tight text-[#0F2623]">
                Rp{{ number_format($availableBalance, 0, ',', '.') }}
            </p>
            <p class="mt-1.5 text-[12px] text-[#6E8580]">Dapat dibayarkan</p>
        </div>
    </section>

    {{-- Detail + Action Panels --}}
    <section class="grid grid-cols-1 lg:grid-cols-[1.2fr_0.8fr] gap-5 items-start">
        <div class="rounded-[20px] bg-white p-6 sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-[#DCE8E5]">
                <h2 class="text-[17px] font-bold text-[#0F2623]">Informasi Pengajuan</h2>
                <span class="inline-flex rounded-full px-3.5 py-1 text-[12px] font-semibold {{ $badgeClass }}">
                    {{ $statusLabel }}
                </span>
            </div>

            <dl class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-5 text-[13.5px]">
                <div>
                    <dt class="text-[12px] font-medium text-[#6E8580]">Dokter</dt>
                    <dd class="mt-1 font-bold text-[#0F2623]">{{ $withdrawal->doctor?->name ?? 'Akun dokter dihapus' }}</dd>
                </div>
                <div>
                    <dt class="text-[12px] font-medium text-[#6E8580]">Email</dt>
                    <dd class="mt-1 font-medium text-[#425C57]">{{ $withdrawal->doctor?->email ?? '-' }}</dd>
                </div>
                <div>
                    <dt class="text-[12px] font-medium text-[#6E8580]">Nominal Penarikan</dt>
                    <dd class="mt-1 text-[24px] font-bold text-[#0F2623]">Rp{{ number_format($withdrawal->amount, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-[12px] font-medium text-[#6E8580]">Tanggal Pengajuan</dt>
                    <dd class="mt-1 font-medium text-[#425C57]">{{ $withdrawal->created_at->timezone(config('app.timezone'))->translatedFormat('d M Y, H:i') }} WIB</dd>
                </div>
                <div>
                    <dt class="text-[12px] font-medium text-[#6E8580]">Status</dt>
                    <dd class="mt-1 font-semibold text-[#0F2623]">{{ $statusLabel }}</dd>
                </div>
                <div>
                    <dt class="text-[12px] font-medium text-[#6E8580]">Diproses Oleh</dt>
                    <dd class="mt-1 font-medium text-[#425C57]">{{ $withdrawal->processor?->name ?? '-' }}</dd>
                </div>

                <div class="sm:col-span-2 rounded-[14px] bg-[#F4F8F7] p-4">
                    <dt class="text-[12.5px] font-bold text-[#0B6357]">Rekening Tujuan Pembayaran</dt>
                    <dd class="mt-2.5 grid grid-cols-1 sm:grid-cols-3 gap-3 text-[13px]">
                        <div>
                            <span class="block text-[11.5px] text-[#6E8580]">Metode</span>
                            <span class="font-semibold text-[#0F2623]">{{ $withdrawal->payout_method === 'e_wallet' ? 'E-Wallet' : 'Transfer Bank' }}</span>
                        </div>
                        <div>
                            <span class="block text-[11.5px] text-[#6E8580]">Bank / E-Wallet</span>
                            <span class="font-semibold text-[#0F2623]">{{ $withdrawal->payout_provider ?: 'Belum diisi' }}</span>
                        </div>
                        <div>
                            <span class="block text-[11.5px] text-[#6E8580]">Nomor Tujuan</span>
                            <span class="font-semibold text-[#0F2623]">{{ $withdrawal->payout_account_number ?: 'Belum diisi' }}</span>
                        </div>
                    </dd>
                </div>

                @if ($withdrawal->proof_path)
                    <div class="sm:col-span-2 rounded-[14px] bg-[#ECFDF3] p-4 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <dt class="text-[12.5px] font-bold text-[#15803D]">Pembayaran Manual Selesai</dt>
                            <dd class="mt-1 text-[13px] text-[#15803D]">
                                Dibayar pada {{ $withdrawal->paid_at?->timezone(config('app.timezone'))->translatedFormat('d M Y, H:i') }} WIB
                            </dd>
                        </div>
                        <a href="{{ route('admin.withdrawals.proof', $withdrawal) }}"
                           target="_blank"
                           class="inline-flex items-center rounded-[10px] bg-[#0B6357] px-4 py-2 text-[13px] font-semibold text-white hover:bg-[#09544A] transition">
                            Lihat Bukti Transfer
                        </a>
                    </div>
                @endif

                <div class="sm:col-span-2">
                    <dt class="text-[12px] font-medium text-[#6E8580]">Catatan Admin</dt>
                    <dd class="mt-1 whitespace-pre-line text-[#425C57]">{{ $withdrawal->admin_note ?: 'Tidak ada catatan.' }}</dd>
                </div>
            </dl>

            <div class="mt-6 rounded-[14px] bg-[#FFF7E6] p-4 text-[13px] leading-relaxed text-[#92400E]">
                Transfer dilakukan manual melalui rekening atau e-wallet dokter. Setelah transfer berhasil, unggah bukti pembayaran pada panel di samping.
            </div>
        </div>

        {{-- Action Sidebar Panel --}}
        @if ($withdrawal->status === 'menunggu')
            <div class="space-y-5">
                <div class="rounded-[20px] bg-white p-6">
                    <h2 class="text-[16px] font-bold text-[#0F2623]">Setujui Pengajuan</h2>
                    <p class="mt-1.5 text-[13px] text-[#6E8580]">
                        Persetujuan ini mencatat izin pencairan sebelum Anda mengunggah bukti transfer.
                    </p>
                    <form method="POST"
                          action="{{ route('admin.withdrawals.approve', $withdrawal) }}"
                          onsubmit="return confirm('Setujui pengajuan ini? Ini hanya mencatat persetujuan, bukan bukti transfer.');"
                          class="mt-4">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="w-full rounded-[10px] bg-[#0B6357] px-4 py-2.5 text-[13.5px] font-semibold text-white hover:bg-[#09544A] transition">
                            Setujui Pengajuan
                        </button>
                    </form>
                </div>

                <div id="tolak" class="rounded-[20px] bg-white p-6">
                    <h2 class="text-[16px] font-bold text-[#0F2623]">Tolak Pengajuan</h2>
                    <form method="POST" action="{{ route('admin.withdrawals.reject', $withdrawal) }}" class="mt-4 space-y-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label for="admin_note" class="block text-[12.5px] font-semibold text-[#425C57]">Alasan Penolakan</label>
                            <textarea id="admin_note"
                                      name="admin_note"
                                      required
                                      maxlength="2000"
                                      rows="4"
                                      placeholder="Jelaskan alasan penolakan dengan jelas..."
                                      class="mt-1.5 block w-full rounded-[10px] border border-[#DCE8E5] bg-white px-3.5 py-2.5 text-[13.5px] text-[#0F2623] placeholder-[#6E8580] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357]">{{ old('admin_note') }}</textarea>
                            @error('admin_note')
                                <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit"
                                class="w-full rounded-[10px] bg-[#FEF2F2] px-4 py-2.5 text-[13.5px] font-semibold text-[#DC2626] hover:bg-[#FEE2E2] transition">
                            Tolak Pengajuan
                        </button>
                    </form>
                </div>
            </div>
        @elseif ($withdrawal->status === 'disetujui' && !$withdrawal->proof_path)
            <div class="rounded-[20px] bg-white p-6">
                <span class="inline-flex rounded-full bg-[#EDF5F3] px-3 py-1 text-[11.5px] font-semibold text-[#0B6357]">
                    Tahap Pembayaran
                </span>
                <h2 class="mt-3 text-[17px] font-bold text-[#0F2623]">Konfirmasi Pembayaran Manual</h2>
                <p class="mt-2 text-[13.5px] leading-relaxed text-[#425C57]">
                    Lakukan transfer sebesar <strong class="text-[#0F2623]">Rp{{ number_format($withdrawal->amount, 0, ',', '.') }}</strong> ke rekening tujuan, lalu unggah bukti transfer di bawah ini.
                </p>

                <form method="POST"
                      action="{{ route('admin.withdrawals.pay', $withdrawal) }}"
                      enctype="multipart/form-data"
                      class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="proof" class="block text-[12.5px] font-semibold text-[#425C57]">
                            Bukti Transfer <span class="font-normal text-[#6E8580]">(JPG, PNG, WEBP, PDF; maks. 5 MB)</span>
                        </label>
                        <input id="proof"
                               name="proof"
                               type="file"
                               accept="image/jpeg,image/png,image/webp,application/pdf"
                               required
                               class="mt-2 block w-full rounded-[10px] border border-[#DCE8E5] bg-[#F4F8F7] px-3 py-2.5 text-[13px] text-[#425C57] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#EDF5F3] file:px-3 file:py-1.5 file:text-[12px] file:font-semibold file:text-[#0B6357] hover:file:bg-[#DCECE8]">
                        @error('proof')
                            <p class="mt-1.5 text-[12px] text-[#DC2626]">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit"
                            class="w-full rounded-[10px] bg-[#0B6357] px-4 py-2.5 text-[13.5px] font-semibold text-white hover:bg-[#09544A] transition">
                        Tandai Sudah Dibayar &amp; Simpan Bukti
                    </button>
                </form>
            </div>
        @elseif ($withdrawal->proof_path)
            <div class="rounded-[20px] bg-white p-6">
                <span class="inline-flex rounded-full bg-[#ECFDF3] px-3 py-1 text-[11.5px] font-semibold text-[#15803D]">
                    Pembayaran Selesai
                </span>
                <h2 class="mt-3 text-[17px] font-bold text-[#0F2623]">Bukti Transfer Tersimpan</h2>
                <p class="mt-2 text-[13.5px] leading-relaxed text-[#425C57]">
                    Dokter dapat melihat dan mengunduh bukti transfer ini langsung dari halaman riwayat penarikan.
                </p>
                <a href="{{ route('admin.withdrawals.proof', $withdrawal) }}"
                   target="_blank"
                   class="mt-5 inline-flex w-full justify-center rounded-[10px] bg-[#0B6357] px-4 py-2.5 text-[13.5px] font-semibold text-white hover:bg-[#09544A] transition">
                    Buka Bukti Transfer
                </a>
            </div>
        @endif
    </section>
@endsection
