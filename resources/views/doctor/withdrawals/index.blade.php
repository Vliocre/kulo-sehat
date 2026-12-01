  <!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengajuan Penarikan - Helavio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-emerald-50 via-white to-lime-100 font-sans text-slate-900">
    <x-public-navbar />
    <main class="mx-auto max-w-6xl px-5 pb-16 pt-32 lg:px-8">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <a href="{{ route('profile.edit') }}" class="text-sm font-semibold text-emerald-700 hover:text-emerald-800">← Kembali ke profil</a>
                <p class="mt-5 text-xs font-bold uppercase tracking-[.25em] text-emerald-700">Panel Dokter</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight sm:text-4xl">Pengajuan Penarikan</h1>
                <p class="mt-2 max-w-2xl text-slate-600">Batas ini mengatur nominal pengajuan per bulan. Aplikasi belum mencatat saldo atau pendapatan konsultasi.</p>
            </div>
        </div>

        @if (session('success'))
            <div role="status" class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-800">{{ session('success') }}</div>
        @endif

        <section class="mb-8 overflow-hidden rounded-[28px] border border-emerald-100 bg-gradient-to-br from-slate-950 via-emerald-950 to-emerald-800 p-6 text-white shadow-[0_22px_60px_rgba(6,78,59,.18)] sm:p-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[.24em] text-emerald-200">Ringkasan pendapatan</p>
                    <h2 class="mt-2 text-2xl font-bold sm:text-3xl">Saldo konsultasi Anda</h2>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-emerald-50/80">Pendapatan dihitung dari pembayaran Premium yang berhasil dan memilih Anda sebagai dokter. Bagian dokter saat ini {{ $doctorSharePercent }}%.</p>
                </div>
                <div class="rounded-2xl bg-white/10 px-4 py-3 text-sm ring-1 ring-white/15 backdrop-blur">
                    <p class="text-emerald-100">{{ $paidPremiumCount }} pembayaran berhasil</p>
                    <p class="mt-1 text-xs text-emerald-200/80">Data diperbarui dari transaksi Premium</p>
                </div>
            </div>
            <div class="mt-7 grid gap-3 sm:grid-cols-2 xl:grid-cols-3">
                <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/10">
                    <p class="text-xs text-emerald-100/75">Pendapatan Anda ({{ $doctorSharePercent }}%)</p>
                    <p class="mt-2 text-xl font-bold">Rp{{ number_format($doctorRevenue, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-2xl bg-white/10 p-4 ring-1 ring-white/10">
                    <p class="text-xs text-emerald-100/75">Sudah diajukan</p>
                    <p class="mt-2 text-xl font-bold">Rp{{ number_format($reserved, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-2xl bg-white p-4 text-slate-900 shadow-lg">
                    <p class="text-xs font-semibold text-emerald-700">Saldo tersedia</p>
                    <p class="mt-2 text-2xl font-bold">Rp{{ number_format($availableBalance, 0, ',', '.') }}</p>
                </div>
            </div>
        </section>

        <section class="grid gap-5 md:grid-cols-3">
            <div class="rounded-3xl border border-emerald-100 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Batas bulan ini</p>
                <p class="mt-3 text-2xl font-bold">Rp{{ number_format($monthlyLimit, 0, ',', '.') }}</p>
                <p class="mt-2 text-xs text-slate-500">Periode {{ $periodStart->translatedFormat('F Y') }}</p>
            </div>
            <div class="rounded-3xl border border-emerald-100 bg-white p-6 shadow-sm">
                <p class="text-sm font-medium text-slate-500">Menunggu atau disetujui</p>
                <p class="mt-3 text-2xl font-bold">Rp{{ number_format($spent, 0, ',', '.') }}</p>
                <p class="mt-2 text-xs text-slate-500">Pengajuan ditolak tidak dihitung</p>
            </div>
            <div class="rounded-3xl border border-emerald-200 bg-emerald-700 p-6 text-white shadow-sm">
                <p class="text-sm font-medium text-emerald-100">Sisa batas pengajuan</p>
                <p class="mt-3 text-2xl font-bold">Rp{{ number_format($remaining, 0, ',', '.') }}</p>
                <p class="mt-2 text-xs text-emerald-100">Bukan informasi saldo tersedia</p>
            </div>
        </section>

        <div class="mt-5 flex items-start gap-3 rounded-2xl border border-sky-100 bg-sky-50 px-5 py-4 text-sm leading-6 text-sky-800">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 8v4m0 4h.01M10.3 3.8 2.9 17a2 2 0 0 0 1.75 3h14.7a2 2 0 0 0 1.75-3L13.7 3.8a2 2 0 0 0-3.4 0Z"/></svg>
            <p><strong>Nominal yang dapat diajukan:</strong> Rp{{ number_format($withdrawable, 0, ',', '.') }}. Nilai ini mengikuti saldo tersedia dan batas pengajuan bulanan.</p>
        </div>

        <section class="mt-8 rounded-3xl border border-emerald-100 bg-white p-6 shadow-sm sm:p-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[.22em] text-emerald-700">Tujuan pembayaran</p>
                    <h2 class="mt-2 text-xl font-bold">Rekening Anda</h2>
                    <p class="mt-1 text-sm text-slate-500">Admin akan menggunakan data ini saat memproses pembayaran.</p>
                </div>
            </div>
            @if($latestRequest)
                <div class="mt-5 grid gap-4 rounded-2xl bg-emerald-50/70 p-5 sm:grid-cols-3">
                    <div><p class="text-xs text-slate-500">Metode</p><p class="mt-1 font-semibold text-slate-900">{{ $latestRequest->payout_method === 'e_wallet' ? 'E-wallet' : 'Transfer bank' }}</p></div>
                    <div><p class="text-xs text-slate-500">Bank / e-wallet</p><p class="mt-1 font-semibold text-slate-900">{{ $latestRequest->payout_provider }}</p></div>
                    <div><p class="text-xs text-slate-500">Nomor tujuan</p><p class="mt-1 font-semibold tracking-wide text-slate-900">{{ $latestRequest->payout_account_number }}</p></div>
                </div>
            @else
                <div class="mt-5 rounded-2xl border border-sky-100 bg-sky-50 px-5 py-4 text-sm leading-6 text-sky-800">Isi data rekening pada formulir pengajuan di bawah. Data tersebut akan tersimpan bersama pengajuan ini.</div>
            @endif
        </section>

        <section class="mt-8 rounded-3xl border border-slate-100 bg-white p-6 shadow-sm sm:p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold">Ajukan nominal</h2>
                <p class="mt-1 text-sm text-slate-500">Masukkan nominal rupiah yang ingin diajukan, maksimal sebesar saldo yang dapat diajukan.</p>
            </div>
            <form id="withdrawal-form" method="POST" action="{{ route('doctor.withdrawals.store') }}" class="max-w-xl">
                @csrf
                @php($savedPayoutMethod = old('payout_method', $latestRequest?->payout_method))
                <div class="mb-5 rounded-[24px] border border-emerald-100 bg-gradient-to-br from-emerald-50/80 via-white to-teal-50/70 p-5 sm:p-6">
                    <div class="mb-5 flex items-start gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow-lg shadow-emerald-600/20">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 10h18M5 10v8m4-8v8m6-8v8m4-8v8M3 18h18M4 6l8-3 8 3v2H4V6Z"/></svg>
                        </div>
                        <div><p class="text-sm font-bold text-slate-900">Pilih tujuan pembayaran</p><p class="mt-1 text-xs leading-5 text-slate-500">Rekening ini akan digunakan admin untuk memproses pengajuan Anda.</p></div>
                    </div>
                    <div class="grid gap-3 sm:grid-cols-2" role="group" aria-label="Metode pembayaran">
                        <button type="button" data-method-option="bank_transfer" class="method-option flex items-center gap-3 rounded-2xl border px-4 py-3 text-left transition {{ $savedPayoutMethod === 'bank_transfer' ? 'border-emerald-500 bg-white text-emerald-800 shadow-md ring-2 ring-emerald-100' : 'border-slate-200 bg-white/70 text-slate-600 hover:border-emerald-300 hover:bg-white' }}">
                            <span class="method-icon flex h-10 w-10 items-center justify-center rounded-xl {{ $savedPayoutMethod === 'bank_transfer' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 10h18M5 10v8m4-8v8m6-8v8m4-8v8M3 18h18M4 6l8-3 8 3v2H4V6Z"/></svg></span>
                            <span><strong class="block text-sm">Transfer bank</strong><small class="mt-0.5 block text-xs font-normal text-slate-500">BCA, BRI, BNI, Mandiri, dll.</small></span>
                            <span class="method-check ml-auto {{ $savedPayoutMethod === 'bank_transfer' ? 'text-emerald-600' : 'text-transparent' }}"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/></svg></span>
                        </button>
                        <button type="button" data-method-option="e_wallet" class="method-option flex items-center gap-3 rounded-2xl border px-4 py-3 text-left transition {{ $savedPayoutMethod === 'e_wallet' ? 'border-emerald-500 bg-white text-emerald-800 shadow-md ring-2 ring-emerald-100' : 'border-slate-200 bg-white/70 text-slate-600 hover:border-emerald-300 hover:bg-white' }}">
                            <span class="method-icon flex h-10 w-10 items-center justify-center rounded-xl {{ $savedPayoutMethod === 'e_wallet' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="14" rx="2" stroke-width="1.7"/><path stroke-linecap="round" stroke-width="1.7" d="M8 9h8m-5 6h.01"/></svg></span>
                            <span><strong class="block text-sm">E-wallet</strong><small class="mt-0.5 block text-xs font-normal text-slate-500">GoPay, OVO, DANA, dll.</small></span>
                            <span class="method-check ml-auto {{ $savedPayoutMethod === 'e_wallet' ? 'text-emerald-600' : 'text-transparent' }}"><svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/></svg></span>
                        </button>
                    </div>
                    <select id="payout_method" name="payout_method" required class="sr-only" aria-label="Metode pembayaran">
                        <option value="">Pilih metode</option>
                        <option value="bank_transfer" @selected($savedPayoutMethod === 'bank_transfer')>Transfer bank</option>
                        <option value="e_wallet" @selected($savedPayoutMethod === 'e_wallet')>E-wallet</option>
                    </select>
                    @error('payout_method') <span class="mt-2 block text-xs font-normal text-rose-600">{{ $message }}</span> @enderror
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <label class="text-sm font-semibold text-slate-700">Nama bank / e-wallet
                        <select id="payout_provider" name="payout_provider" required class="mt-2 block w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-400 focus:ring-emerald-200">
                            <option value="">Pilih nama</option>
                            @foreach(['bank_transfer' => ['BCA', 'BRI', 'BNI', 'Mandiri', 'BTN', 'CIMB Niaga', 'PermataBank', 'Bank Syariah Indonesia', 'Bank lainnya'], 'e_wallet' => ['GoPay', 'OVO', 'DANA', 'ShopeePay', 'LinkAja', 'E-wallet lainnya']] as $method => $providers)
                                <optgroup label="{{ $method === 'e_wallet' ? 'E-wallet' : 'Bank' }}" data-provider-group="{{ $method }}" hidden>
                                    @foreach($providers as $provider)<option value="{{ $provider }}" @selected(old('payout_provider', $latestRequest?->payout_provider) === $provider)>{{ $provider }}</option>@endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        @error('payout_provider') <span class="mt-1 block text-xs font-normal text-rose-600">{{ $message }}</span> @enderror
                    </label>
                    <label class="text-sm font-semibold text-slate-700">Nomor rekening / tujuan
                        <input type="text" name="payout_account_number" required maxlength="100" value="{{ old('payout_account_number', $latestRequest?->payout_account_number) }}" placeholder="Masukkan nomor tujuan" class="mt-2 block w-full rounded-2xl border-slate-200 bg-white px-4 py-3 text-sm shadow-sm focus:border-emerald-400 focus:ring-emerald-200">
                        @error('payout_account_number') <span class="mt-1 block text-xs font-normal text-rose-600">{{ $message }}</span> @enderror
                    </label>
                </div>
                </div>
                <script>
                    (() => {
                        const method = document.getElementById('payout_method');
                        const provider = document.getElementById('payout_provider');
                        const options = document.querySelectorAll('[data-method-option]');
                        if (!method || !provider) return;
                        const activeClasses = ['border-emerald-500', 'bg-white', 'text-emerald-800', 'shadow-md', 'ring-2', 'ring-emerald-100'];
                        const inactiveClasses = ['border-slate-200', 'bg-white/70', 'text-slate-600'];
                        const updateMethodCards = () => options.forEach(option => {
                            const active = option.dataset.methodOption === method.value;
                            option.classList.toggle('border-emerald-500', active);
                            option.classList.toggle('bg-white', active);
                            option.classList.toggle('text-emerald-800', active);
                            option.classList.toggle('shadow-md', active);
                            option.classList.toggle('ring-2', active);
                            option.classList.toggle('ring-emerald-100', active);
                            option.classList.toggle('border-slate-200', !active);
                            option.classList.toggle('bg-white/70', !active);
                            option.classList.toggle('text-slate-600', !active);
                            option.querySelector('.method-check').classList.toggle('text-transparent', !active);
                            option.querySelector('.method-check').classList.toggle('text-emerald-600', active);
                            option.querySelector('.method-icon').classList.toggle('bg-emerald-100', active);
                            option.querySelector('.method-icon').classList.toggle('text-emerald-700', active);
                            option.querySelector('.method-icon').classList.toggle('bg-slate-100', !active);
                            option.querySelector('.method-icon').classList.toggle('text-slate-500', !active);
                        });
                        const syncProviders = () => {
                            provider.querySelectorAll('[data-provider-group]').forEach(group => {
                                group.hidden = group.dataset.providerGroup !== method.value;
                            });
                            const selected = provider.selectedOptions[0];
                            if (selected?.parentElement?.hidden) provider.value = '';
                        };
                        options.forEach(option => option.addEventListener('click', () => {
                            method.value = option.dataset.methodOption;
                            updateMethodCards();
                            syncProviders();
                        }));
                        method.addEventListener('change', syncProviders);
                        method.addEventListener('change', updateMethodCards);
                        updateMethodCards();
                        syncProviders();
                    })();
                </script>
                <label for="amount" class="mb-2 block text-sm font-semibold text-slate-700">Nominal penarikan</label>
                <div class="flex overflow-hidden rounded-xl border border-slate-300 focus-within:border-emerald-500 focus-within:ring-2 focus-within:ring-emerald-100">
                    <span class="border-r border-slate-200 bg-slate-50 px-4 py-3 font-semibold text-slate-500">Rp</span>
                    <input id="amount" name="amount" type="number" min="1" max="{{ $withdrawable }}" step="1" value="{{ old('amount') }}" required class="w-full border-0 px-4 py-3 focus:ring-0" placeholder="Contoh: 100000" aria-describedby="amount-help">
                </div>
                <p id="amount-help" class="mt-2 text-xs text-slate-500">Angka tanpa titik atau koma. Maksimum saat ini: Rp{{ number_format($withdrawable, 0, ',', '.') }}.</p>
                @error('amount') <p class="mt-2 text-sm text-rose-600">{{ $message }}</p> @enderror
                <button id="open-confirmation" type="button" {{ $withdrawable < 1 ? 'disabled' : '' }} class="mt-5 inline-flex items-center rounded-xl bg-emerald-700 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-emerald-800 disabled:cursor-not-allowed disabled:opacity-50">Ajukan Penarikan</button>
            </form>
        </section>

        <section class="mt-8 overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                <h2 class="text-xl font-bold">Riwayat pengajuan</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-6 py-4">Tanggal</th><th class="px-6 py-4">Nominal</th><th class="px-6 py-4">Status</th><th class="px-6 py-4">Catatan admin</th></tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($requests as $item)
                            @php($statusClass = $item->proof_path ? 'bg-sky-50 text-sky-700' : ['menunggu' => 'bg-amber-50 text-amber-700', 'disetujui' => 'bg-emerald-50 text-emerald-700', 'ditolak' => 'bg-rose-50 text-rose-700'][$item->status])
                            <tr>
                                <td class="px-6 py-4 text-slate-600">{{ $item->created_at->timezone(config('app.timezone'))->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-6 py-4 font-semibold">Rp{{ number_format($item->amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-4"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $statusClass }}">{{ $item->proof_path ? 'Dibayar' : ucfirst($item->status) }}</span>@if($item->proof_path)<a href="{{ route('doctor.withdrawals.proof', $item) }}" target="_blank" class="mt-2 block font-semibold text-sky-700 hover:underline">Lihat bukti transfer</a>@endif</td>
                                <td class="max-w-sm px-6 py-4 text-slate-600">{{ $item->admin_note ?: '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-6 py-12 text-center text-slate-500">Belum ada pengajuan penarikan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($requests->hasPages()) <div class="border-t border-slate-100 px-6 py-4">{{ $requests->links() }}</div> @endif
        </section>
    </main>

    <dialog id="confirmation-dialog" class="w-[calc(100%-2rem)] max-w-md rounded-3xl p-0 shadow-2xl backdrop:bg-slate-950/40">
        <div class="p-7">
            <h2 class="text-xl font-bold">Konfirmasi pengajuan</h2>
            <p class="mt-3 text-sm leading-6 text-slate-600">Anda akan mengajukan <strong id="confirmation-amount" class="text-slate-900"></strong>. Pengajuan akan menunggu persetujuan admin.</p>
            <div class="mt-7 flex justify-end gap-3">
                <button id="cancel-confirmation" type="button" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Periksa lagi</button>
                <button id="confirm-submit" type="button" class="rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-bold text-white hover:bg-emerald-800">Konfirmasi &amp; Ajukan</button>
            </div>
        </div>
    </dialog>
    <script>
        const amountInput = document.getElementById('amount');
        const form = document.getElementById('withdrawal-form');
        const dialog = document.getElementById('confirmation-dialog');
        document.getElementById('open-confirmation').addEventListener('click', () => {
            if (!form.reportValidity()) return;
            document.getElementById('confirmation-amount').textContent = 'Rp' + new Intl.NumberFormat('id-ID').format(Number(amountInput.value));
            dialog.showModal();
        });
        document.getElementById('cancel-confirmation').addEventListener('click', () => dialog.close());
        document.getElementById('confirm-submit').addEventListener('click', () => form.submit());
        dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
    </script>
</body>
</html>
