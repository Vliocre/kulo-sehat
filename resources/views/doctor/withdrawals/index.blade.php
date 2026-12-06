@php
    $savedPayoutMethod = old('payout_method', $latestRequest?->payout_method ?: 'bank_transfer');
    $savedPayoutProvider = old('payout_provider', $latestRequest?->payout_provider);
    $providerGroups = [
        'bank_transfer' => ['BCA', 'BRI', 'BNI', 'Mandiri', 'BTN', 'CIMB Niaga', 'PermataBank', 'Bank Syariah Indonesia', 'Bank lainnya'],
        'e_wallet' => ['GoPay', 'OVO', 'DANA', 'ShopeePay', 'LinkAja', 'E-wallet lainnya'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Saldo &amp; Penarikan Dokter · Helavio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important;}</style>
</head>
<body class="min-h-screen bg-[#F4F8F7] font-sans antialiased text-[#0F2623]">

    <x-public-navbar :show-search="false" />

    <main class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0 py-8 space-y-6">
        {{-- Page Heading --}}
        <div>
            <h1 class="text-[26px] sm:text-[28px] font-bold tracking-tight text-[#0F2623]">
                Saldo &amp; Penarikan Dokter
            </h1>
            <p class="mt-1 text-[14px] text-[#6E8580]">
                Kelola pendapatan konsultasi Helavio Plus dan pantau status pencairan dana.
            </p>
        </div>

        @if (session('success'))
            <div role="status" class="rounded-[14px] bg-[#ECFDF3] px-5 py-3.5 text-[13.5px] font-medium text-[#15803D]">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-[14px] bg-[#FEF2F2] px-5 py-3.5 text-[13.5px] text-[#DC2626]">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Top 2-Column Wallet + Withdrawal Form --}}
        <section class="grid grid-cols-1 lg:grid-cols-[0.82fr_1.18fr] gap-5 items-stretch">
            {{-- Solid #0B6357 Balance Card --}}
            <div class="rounded-[24px] bg-[#0B6357] p-7 text-white flex flex-col justify-between">
                <div>
                    <span class="inline-flex rounded-full bg-[#09544A] px-3.5 py-1 text-[12px] font-semibold text-white">
                        Dompet Dokter
                    </span>
                    <p class="mt-5 text-[13px] font-medium text-white/80">Saldo Tersedia</p>
                    <p class="mt-1.5 text-[34px] sm:text-[38px] font-bold leading-none tracking-tight text-white">
                        Rp{{ number_format($availableBalance, 0, ',', '.') }}
                    </p>

                    <div class="my-6 border-t border-white/15"></div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-[12.5px] text-white/75">Pendapatan ({{ $doctorSharePercent }}%)</p>
                            <p class="mt-1 text-[19px] font-bold text-white">
                                Rp{{ number_format($doctorRevenue, 0, ',', '.') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-[12.5px] text-white/75">Sedang diproses</p>
                            <p class="mt-1 text-[19px] font-bold text-white">
                                Rp{{ number_format($reserved, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 rounded-[14px] bg-[#09544A] px-4 py-3.5 text-[12.5px] leading-relaxed text-white/85 space-y-1">
                    <p>
                        Batas {{ $periodStart->translatedFormat('F Y') }}:
                        <strong class="text-white">Rp{{ number_format($monthlyLimit, 0, ',', '.') }}</strong>
                        &middot; Diajukan: <strong class="text-white">Rp{{ number_format($spent, 0, ',', '.') }}</strong>
                        &middot; Sisa batas: <strong class="text-white">Rp{{ number_format($remaining, 0, ',', '.') }}</strong>
                    </p>
                    <p>Pencairan diproses maksimal 1x24 jam kerja setelah verifikasi admin.</p>
                </div>
            </div>

            {{-- Flat White Ajukan Penarikan Card --}}
            <div class="rounded-[20px] bg-white p-7 flex flex-col justify-between">
                <div>
                    <h2 class="text-[18px] font-bold text-[#0F2623]">Ajukan Penarikan</h2>

                    <form id="withdrawal-form" method="POST" action="{{ route('doctor.withdrawals.store') }}" class="mt-5">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="amount" class="block text-[12.5px] font-semibold text-[#425C57]">Nominal Penarikan</label>
                                <div class="mt-1.5 flex items-center rounded-[10px] border border-[#DCE8E5] bg-white focus-within:border-[#0B6357] focus-within:ring-1 focus-within:ring-[#0B6357] transition">
                                    <span class="pl-3.5 pr-1 text-[13.5px] font-semibold text-[#6E8580]">Rp</span>
                                    <input id="amount"
                                           name="amount"
                                           type="number"
                                           min="1"
                                           max="{{ $withdrawable }}"
                                           step="1"
                                           value="{{ old('amount') }}"
                                           required
                                           placeholder="100000"
                                           aria-describedby="amount-help"
                                           class="w-full border-0 bg-transparent py-2.5 pr-3.5 pl-1 text-[13.5px] text-[#0F2623] placeholder-[#6E8580] focus:ring-0">
                                </div>
                                @error('amount')
                                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="payout_method" class="block text-[12.5px] font-semibold text-[#425C57]">Metode Pencairan</label>
                                <select id="payout_method"
                                        name="payout_method"
                                        required
                                        class="mt-1.5 block w-full rounded-[10px] border border-[#DCE8E5] bg-white px-3.5 py-2.5 text-[13.5px] text-[#0F2623] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357]">
                                    <option value="bank_transfer" @selected($savedPayoutMethod === 'bank_transfer')>Transfer Bank</option>
                                    <option value="e_wallet" @selected($savedPayoutMethod === 'e_wallet')>E-Wallet</option>
                                </select>
                                @error('payout_method')
                                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="payout_provider" class="block text-[12.5px] font-semibold text-[#425C57]">Bank / E-Wallet</label>
                                <select id="payout_provider"
                                        name="payout_provider"
                                        required
                                        class="mt-1.5 block w-full rounded-[10px] border border-[#DCE8E5] bg-white px-3.5 py-2.5 text-[13.5px] text-[#0F2623] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357]">
                                    <option value="">Pilih bank atau e-wallet</option>
                                    @foreach ($providerGroups as $method => $providers)
                                        <optgroup label="{{ $method === 'e_wallet' ? 'E-Wallet' : 'Bank' }}" data-provider-group="{{ $method }}">
                                            @foreach ($providers as $provider)
                                                <option value="{{ $provider }}" @selected($savedPayoutProvider === $provider)>{{ $provider }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                @error('payout_provider')
                                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="payout_account_number" class="block text-[12.5px] font-semibold text-[#425C57]">Nomor Rekening / Tujuan</label>
                                <input id="payout_account_number"
                                       type="text"
                                       name="payout_account_number"
                                       required
                                       maxlength="100"
                                       value="{{ old('payout_account_number', $latestRequest?->payout_account_number) }}"
                                       placeholder="Contoh: 8410-2291-004"
                                       class="mt-1.5 block w-full rounded-[10px] border border-[#DCE8E5] bg-white px-3.5 py-2.5 text-[13.5px] text-[#0F2623] placeholder-[#6E8580] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357]">
                                @error('payout_account_number')
                                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-6 pt-5 border-t border-[#DCE8E5] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                            <p id="amount-help" class="text-[12.5px] text-[#6E8580]">
                                Maksimal dapat diajukan: <strong class="text-[#0F2623]">Rp{{ number_format($withdrawable, 0, ',', '.') }}</strong> &middot; {{ $paidPremiumCount }} transaksi berhasil
                            </p>
                            <button id="open-confirmation"
                                    type="button"
                                    {{ $withdrawable < 1 ? 'disabled' : '' }}
                                    class="inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-6 py-2.5 text-[13.5px] font-semibold text-white hover:bg-[#09544A] transition disabled:cursor-not-allowed disabled:opacity-50 shrink-0">
                                Kirim Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        {{-- Riwayat Pengajuan Penarikan Table --}}
        <section class="rounded-[20px] bg-white p-6 sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <h2 class="text-[18px] font-bold text-[#0F2623]">Riwayat Pengajuan Penarikan</h2>
                <span class="inline-flex rounded-full bg-[#EDF5F3] px-3.5 py-1 text-[12px] font-semibold text-[#0B6357]">
                    {{ $requests->total() }} Pengajuan
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-[13.5px]">
                    <thead>
                        <tr class="bg-[#F4F8F7] text-[11px] font-semibold uppercase tracking-wider text-[#6E8580]">
                            <th class="px-5 py-3.5 rounded-l-[10px]">Tanggal</th>
                            <th class="px-5 py-3.5">Nominal</th>
                            <th class="px-5 py-3.5">Tujuan Rekening</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 rounded-r-[10px]">Bukti Transfer</th>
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
                                <td class="px-5 py-4 text-[#425C57]">
                                    {{ $item->created_at->timezone(config('app.timezone'))->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-5 py-4 font-bold text-[#0F2623]">
                                    Rp{{ number_format($item->amount, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 text-[#425C57]">
                                    @if ($item->payout_account_number)
                                        {{ $item->payout_provider }} &middot; {{ $item->payout_account_number }}
                                    @else
                                        <span class="text-[#6E8580]">Belum diisi</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full px-3 py-1 text-[12px] font-semibold {{ $badgeClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($item->proof_path)
                                        <a href="{{ route('doctor.withdrawals.proof', $item) }}"
                                           target="_blank"
                                           class="font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                                            Lihat Bukti &rarr;
                                        </a>
                                    @elseif ($item->status === 'disetujui')
                                        <span class="text-[#6E8580]">Sedang ditransfer</span>
                                    @elseif ($item->status === 'ditolak')
                                        <span class="text-[#DC2626]">{{ $item->admin_note ?: 'Pengajuan ditolak' }}</span>
                                    @else
                                        <span class="text-[#6E8580]">Menunggu proses</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center text-[#6E8580]">
                                    Belum ada pengajuan penarikan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($requests->hasPages())
                <div class="mt-5 pt-4 border-t border-[#DCE8E5]">
                    {{ $requests->links() }}
                </div>
            @endif
        </section>
    </main>

    {{-- Clean Flat Confirmation Modal --}}
    <dialog id="confirmation-dialog" class="w-[calc(100%-2rem)] max-w-md rounded-[20px] bg-white p-0 backdrop:bg-[#0F2623]/40">
        <div class="p-6">
            <h2 class="text-[18px] font-bold text-[#0F2623]">Konfirmasi Pengajuan</h2>
            <p class="mt-2.5 text-[14px] leading-relaxed text-[#425C57]">
                Anda akan mengajukan pencairan sebesar <strong id="confirmation-amount" class="text-[#0F2623]"></strong>. Pengajuan akan diverifikasi oleh admin Helavio.
            </p>
            <div class="mt-6 flex justify-end gap-2.5">
                <button id="cancel-confirmation"
                        type="button"
                        class="rounded-[10px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2 text-[13.5px] font-semibold text-[#425C57] hover:text-[#0F2623] transition">
                    Periksa Lagi
                </button>
                <button id="confirm-submit"
                        type="button"
                        class="rounded-[10px] bg-[#0B6357] px-5 py-2 text-[13.5px] font-semibold text-white hover:bg-[#09544A] transition">
                    Konfirmasi &amp; Ajukan
                </button>
            </div>
        </div>
    </dialog>

    <script>
    (() => {
        const method = document.getElementById('payout_method');
        const provider = document.getElementById('payout_provider');
        if (method && provider) {
            const syncProviders = () => {
                provider.querySelectorAll('[data-provider-group]').forEach(group => {
                    const match = group.dataset.providerGroup === method.value;
                    group.hidden = !match;
                    group.disabled = !match;
                });
                const selected = provider.selectedOptions[0];
                if (selected?.parentElement?.hidden) {
                    provider.value = '';
                }
            };
            method.addEventListener('change', syncProviders);
            syncProviders();
        }

        const amountInput = document.getElementById('amount');
        const form = document.getElementById('withdrawal-form');
        const dialog = document.getElementById('confirmation-dialog');
        const openBtn = document.getElementById('open-confirmation');
        if (openBtn && form && dialog) {
            openBtn.addEventListener('click', () => {
                if (!form.reportValidity()) return;
                document.getElementById('confirmation-amount').textContent = 'Rp' + new Intl.NumberFormat('id-ID').format(Number(amountInput.value));
                dialog.showModal();
            });
            document.getElementById('cancel-confirmation').addEventListener('click', () => dialog.close());
            document.getElementById('confirm-submit').addEventListener('click', () => form.submit());
            dialog.addEventListener('click', event => { if (event.target === dialog) dialog.close(); });
        }
    })();
    </script>
</body>
</html>
