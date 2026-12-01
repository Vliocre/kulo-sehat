@extends('layouts.admin')

@section('title', 'Detail Pengajuan Penarikan')
@section('header-subtitle', 'Keuangan dokter')
@section('header-title', 'Detail Pengajuan')
@section('header-actions')<a href="{{ route('admin.withdrawals.index') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600">Kembali ke daftar</a>@endsection

@section('content')
    @if(session('success')) <div role="status" class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700">{{ $errors->first() }}</div> @endif
    <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pembayaran dokter</p><p class="mt-3 text-2xl font-bold text-emerald-700">Rp{{ number_format($grossRevenue, 0, ',', '.') }}</p><p class="mt-1 text-xs text-slate-500">Pembayaran Premium berhasil</p></div>
        <div class="rounded-3xl border border-slate-100 bg-white p-5 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Hak dokter</p><p class="mt-3 text-2xl font-bold text-emerald-700">Rp{{ number_format($doctorRevenue, 0, ',', '.') }}</p><p class="mt-1 text-xs text-slate-500">{{ $doctorSharePercent }}% dari pembayaran</p></div>
        <div class="rounded-3xl border border-amber-100 bg-amber-50 p-5 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wide text-amber-700">Sudah dicadangkan</p><p class="mt-3 text-2xl font-bold text-amber-900">Rp{{ number_format($reservedWithdrawals, 0, ',', '.') }}</p><p class="mt-1 text-xs text-amber-700/80">Pengajuan aktif</p></div>
        <div class="rounded-3xl border border-emerald-200 bg-emerald-600 p-5 text-white shadow-sm"><p class="text-xs font-semibold uppercase tracking-wide text-emerald-100">Saldo tersedia</p><p class="mt-3 text-2xl font-bold">Rp{{ number_format($availableBalance, 0, ',', '.') }}</p><p class="mt-1 text-xs text-emerald-100/80">Dapat dibayarkan</p></div>
    </section>
    <section class="mt-6 grid gap-6 lg:grid-cols-[1.2fr_.8fr]">
        <div class="rounded-3xl border border-emerald-100 bg-white p-6 shadow-sm sm:p-8">
            <p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">Informasi pengajuan</p>
            <dl class="mt-6 grid gap-5 sm:grid-cols-2">
                <div><dt class="text-sm text-slate-500">Dokter</dt><dd class="mt-1 font-semibold">{{ $withdrawal->doctor?->name ?? 'Akun dokter dihapus' }}</dd></div>
                <div><dt class="text-sm text-slate-500">Email</dt><dd class="mt-1 font-semibold">{{ $withdrawal->doctor?->email ?? '—' }}</dd></div>
                <div><dt class="text-sm text-slate-500">Nominal</dt><dd class="mt-1 text-2xl font-bold">Rp{{ number_format($withdrawal->amount, 0, ',', '.') }}</dd></div>
                <div><dt class="text-sm text-slate-500">Tanggal pengajuan</dt><dd class="mt-1 font-semibold">{{ $withdrawal->created_at->timezone(config('app.timezone'))->translatedFormat('d M Y, H:i') }}</dd></div>
                <div><dt class="text-sm text-slate-500">Status</dt><dd class="mt-1 font-semibold">{{ $withdrawal->proof_path ? 'Dibayar' : ucfirst($withdrawal->status) }}</dd></div>
                <div><dt class="text-sm text-slate-500">Diproses oleh</dt><dd class="mt-1 font-semibold">{{ $withdrawal->processor?->name ?? '—' }}</dd></div>
                <div class="sm:col-span-2 rounded-2xl bg-emerald-50 p-4"><dt class="text-sm font-semibold text-emerald-800">Rekening tujuan pembayaran</dt><dd class="mt-2 grid gap-2 text-sm sm:grid-cols-3"><span><strong class="block text-xs font-medium text-slate-500">Metode</strong>{{ $withdrawal->payout_method === 'e_wallet' ? 'E-wallet' : 'Transfer bank' }}</span><span><strong class="block text-xs font-medium text-slate-500">Bank / e-wallet</strong>{{ $withdrawal->payout_provider ?: 'Belum diisi' }}</span><span><strong class="block text-xs font-medium text-slate-500">Nomor tujuan</strong>{{ $withdrawal->payout_account_number ?: 'Belum diisi' }}</span></dd></div>
                @if($withdrawal->proof_path)
                    <div class="sm:col-span-2 rounded-2xl bg-sky-50 p-4"><dt class="text-sm font-semibold text-sky-800">Pembayaran manual</dt><dd class="mt-2 flex flex-wrap items-center gap-3 text-sm text-sky-900"><span>Dibayar {{ $withdrawal->paid_at?->timezone(config('app.timezone'))->translatedFormat('d M Y, H:i') }}</span><a href="{{ route('admin.withdrawals.proof', $withdrawal) }}" target="_blank" class="rounded-lg bg-sky-700 px-3 py-2 font-bold text-white hover:bg-sky-800">Lihat bukti transfer</a></dd></div>
                @endif
                <div class="sm:col-span-2"><dt class="text-sm text-slate-500">Catatan admin</dt><dd class="mt-1 whitespace-pre-line font-medium">{{ $withdrawal->admin_note ?: 'Tidak ada catatan.' }}</dd></div>
            </dl>
            <p class="mt-7 rounded-2xl bg-amber-50 p-4 text-sm leading-6 text-amber-800">Transfer dilakukan manual melalui rekening atau e-wallet. Setelah transfer berhasil, unggah bukti pembayaran pada panel di samping.</p>
        </div>
        @if($withdrawal->status === 'menunggu')
            <div class="space-y-5">
                <div class="rounded-3xl border border-emerald-100 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold">Setujui pengajuan</h2>
                    <form method="POST" action="{{ route('admin.withdrawals.approve', $withdrawal) }}" onsubmit="return confirm('Setujui pengajuan ini? Ini hanya mencatat persetujuan, bukan bukti transfer.');" class="mt-4">@csrf @method('PATCH')<button class="w-full rounded-xl bg-emerald-700 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-800">Setujui</button></form>
                </div>
                <div class="rounded-3xl border border-rose-100 bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold">Tolak pengajuan</h2>
                    <form method="POST" action="{{ route('admin.withdrawals.reject', $withdrawal) }}" class="mt-4">@csrf @method('PATCH')<label for="admin_note" class="text-sm font-semibold text-slate-700">Alasan penolakan</label><textarea id="admin_note" name="admin_note" required maxlength="2000" rows="4" class="mt-2 w-full rounded-xl border-slate-300 text-sm" placeholder="Jelaskan alasan penolakan">{{ old('admin_note') }}</textarea>@error('admin_note')<p class="mt-1 text-sm text-rose-600">{{ $message }}</p>@enderror<button class="mt-3 w-full rounded-xl bg-rose-600 px-4 py-3 text-sm font-bold text-white hover:bg-rose-700">Tolak pengajuan</button></form>
                </div>
            </div>
        @elseif($withdrawal->status === 'disetujui' && !$withdrawal->proof_path)
            <div class="rounded-3xl border border-sky-100 bg-white p-6 shadow-sm">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sky-100 text-sky-700">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M7 3h7l4 4v14H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M14 3v5h5M9 15h6m-6 3h4"/></svg>
                </div>
                <h2 class="mt-4 text-lg font-bold">Konfirmasi pembayaran manual</h2>
                <p class="mt-2 text-sm leading-6 text-slate-600">Lakukan transfer sebesar <strong>Rp{{ number_format($withdrawal->amount, 0, ',', '.') }}</strong> ke rekening tujuan, lalu unggah bukti transfer di sini.</p>
                <form method="POST" action="{{ route('admin.withdrawals.pay', $withdrawal) }}" enctype="multipart/form-data" class="mt-5">
                    @csrf
                    <label for="proof" class="text-sm font-semibold text-slate-700">Bukti transfer <span class="font-normal text-slate-500">(JPG, PNG, WEBP, PDF; maksimal 5 MB)</span></label>
                    <input id="proof" name="proof" type="file" accept="image/jpeg,image/png,image/webp,application/pdf" required class="mt-2 block w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-sky-100 file:px-3 file:py-2 file:font-semibold file:text-sky-800">
                    @error('proof')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
                    <button class="mt-4 w-full rounded-xl bg-sky-700 px-4 py-3 text-sm font-bold text-white hover:bg-sky-800">Tandai sudah dibayar &amp; simpan bukti</button>
                </form>
            </div>
        @elseif($withdrawal->proof_path)
            <div class="rounded-3xl border border-emerald-100 bg-emerald-50 p-6 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-[.2em] text-emerald-700">Pembayaran selesai</p>
                <h2 class="mt-3 text-lg font-bold text-emerald-950">Bukti transfer sudah tersimpan</h2>
                <p class="mt-2 text-sm leading-6 text-emerald-900/75">Dokter dapat melihat bukti ini dari riwayat pengajuan penarikannya.</p>
                <a href="{{ route('admin.withdrawals.proof', $withdrawal) }}" target="_blank" class="mt-5 inline-flex w-full justify-center rounded-xl bg-emerald-700 px-4 py-3 text-sm font-bold text-white hover:bg-emerald-800">Buka bukti transfer</a>
            </div>
        @endif
    </section>
@endsection
