@extends('layouts.admin')

@php
    use App\Models\Article;
    use App\Models\DoctorWithdrawalRequest;
    use App\Models\PremiumPayment;
    use App\Models\User;

    $verifiedDoctorsCount = User::query()
        ->where('role', 'dokter')
        ->where('doctor_verification_status', 'approved')
        ->count();
    $newUsersWeekCount = User::query()
        ->where('created_at', '>=', now()->subWeek())
        ->count();
    $pendingWithdrawalCount = DoctorWithdrawalRequest::query()
        ->where('status', DoctorWithdrawalRequest::STATUS_PENDING)
        ->count();
    $pendingWithdrawalAmount = (int) DoctorWithdrawalRequest::query()
        ->where('status', DoctorWithdrawalRequest::STATUS_PENDING)
        ->sum('amount');
    $pendingDoctorUsers = User::query()
        ->where('role', 'dokter')
        ->where('doctor_verification_status', 'pending')
        ->latest()
        ->take(6)
        ->get();

    $activities = collect();

    DoctorWithdrawalRequest::with('doctor:id,name')
        ->latest()
        ->take(2)
        ->get()
        ->each(function ($item) use ($activities) {
            $activities->push([
                'title' => ($item->doctor?->name ?? 'Dokter') . ' mengajukan penarikan saldo Rp' . number_format($item->amount, 0, ',', '.'),
                'category' => 'Pengajuan Penarikan',
                'time' => $item->created_at,
                'href' => route('admin.withdrawals.show', $item),
            ]);
        });

    $pendingDoctorUsers->take(2)->each(function ($doc) use ($activities) {
        $activities->push([
            'title' => $doc->name . ' menunggu verifikasi dokumen STR / SIP',
            'category' => 'Verifikasi Dokter',
            'time' => $doc->created_at,
            'href' => route('admin.users.index'),
        ]);
    });

    Article::latest()->take(2)->get()->each(function ($article) use ($activities) {
        $activities->push([
            'title' => 'Artikel ' . \Illuminate\Support\Str::limit($article->title, 54) . ' dipublikasikan',
            'category' => 'Kelola Artikel',
            'time' => $article->created_at,
            'href' => route('admin.articles.index'),
        ]);
    });

    PremiumPayment::where('status', PremiumPayment::PAID)
        ->latest()
        ->take(2)
        ->get()
        ->each(function ($payment) use ($activities) {
            $activities->push([
                'title' => 'Transaksi Helavio Plus sebesar Rp' . number_format($payment->amount, 0, ',', '.') . ' berhasil diverifikasi',
                'category' => 'Layanan Premium',
                'time' => $payment->paid_at ?? $payment->created_at,
                'href' => route('admin.premium.index'),
            ]);
        });

    $recentActivities = $activities
        ->sortByDesc(fn ($row) => $row['time']?->timestamp ?? 0)
        ->take(4)
        ->values();

    $serviceStatuses = [
        [
            'name' => 'API Mobile',
            'label' => 'Normal',
            'tone' => 'bg-[#ECFDF3] text-[#15803D]',
        ],
        [
            'name' => 'DeepSeek Vision',
            'label' => filled(config('services.deepseek.api_key', env('DEEPSEEK_API_KEY'))) ? 'Aktif' : 'Siap',
            'tone' => 'bg-[#ECFDF3] text-[#15803D]',
        ],
        [
            'name' => 'Midtrans',
            'label' => filled(config('services.midtrans.server_key')) ? 'Terhubung' : 'Sandbox',
            'tone' => 'bg-[#ECFDF3] text-[#15803D]',
        ],
        [
            'name' => 'Turnstile',
            'label' => filled(config('services.turnstile.site_key')) ? 'Aktif' : 'Siap',
            'tone' => 'bg-[#ECFDF3] text-[#15803D]',
        ],
    ];
@endphp

@section('title', 'Dasbor Utama')
@section('header-title', 'Dasbor Utama')
@section('header-subtitle', 'Halo, ' . Auth::user()->name)

@section('content')
    @if (session('success'))
        <div role="status" class="rounded-[14px] bg-[#ECFDF3] px-5 py-3.5 text-[13.5px] font-medium text-[#15803D]">
            {{ session('success') }}
        </div>
    @endif

    {{-- Top 4 Flat White KPI Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="rounded-[20px] bg-white p-6">
            <p class="text-[13px] font-medium text-[#6E8580]">Total Pengguna</p>
            <p class="mt-2.5 text-[30px] font-bold leading-none text-[#0F2623]">
                {{ number_format($totalUsers, 0, ',', '.') }}
            </p>
            <p class="mt-2.5 text-[12.5px] font-medium text-[#15803D]">
                +{{ number_format($newUsersWeekCount, 0, ',', '.') }} minggu ini
            </p>
        </div>

        <div class="rounded-[20px] bg-white p-6">
            <p class="text-[13px] font-medium text-[#6E8580]">Dokter Terverifikasi</p>
            <p class="mt-2.5 text-[30px] font-bold leading-none text-[#0B6357]">
                {{ number_format($verifiedDoctorsCount, 0, ',', '.') }}
            </p>
            <p class="mt-2.5 text-[12.5px] text-[#6E8580]">
                Dari {{ number_format($totalDoctors ?? $verifiedDoctorsCount, 0, ',', '.') }} akun dokter terdaftar
            </p>
        </div>

        <div class="rounded-[20px] bg-white p-6">
            <p class="text-[13px] font-medium text-[#6E8580]">Menunggu Verifikasi</p>
            <p class="mt-2.5 text-[30px] font-bold leading-none text-[#D97706]">
                {{ number_format($pendingDoctors ?? 0, 0, ',', '.') }}
            </p>
            <p class="mt-2.5 text-[12.5px] font-medium text-[#92400E]">
                Perlu ditinjau admin
            </p>
        </div>

        <div class="rounded-[20px] bg-white p-6">
            <p class="text-[13px] font-medium text-[#6E8580]">Penarikan Pending</p>
            <p class="mt-2.5 text-[30px] font-bold leading-none text-[#0F2623]">
                {{ number_format($pendingWithdrawalCount, 0, ',', '.') }}
            </p>
            <p class="mt-2.5 text-[12.5px] text-[#6E8580]">
                Total Rp{{ number_format($pendingWithdrawalAmount, 0, ',', '.') }}
            </p>
        </div>
    </section>

    {{-- Antrean Verifikasi Akun Dokter --}}
    <section class="rounded-[20px] bg-white p-6">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <h2 class="text-[17px] font-bold text-[#0F2623]">Antrean Verifikasi Akun Dokter</h2>
            <span class="inline-flex rounded-full bg-[#FFF7E6] px-3.5 py-1 text-[12px] font-semibold text-[#92400E]">
                {{ $pendingDoctors ?? $pendingDoctorUsers->count() }} Menunggu
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-[13.5px]">
                <thead>
                    <tr class="bg-[#F4F8F7] text-[11px] font-semibold uppercase tracking-wider text-[#6E8580]">
                        <th class="px-5 py-3.5 rounded-l-[10px]">Nama Dokter</th>
                        <th class="px-5 py-3.5">Spesialisasi</th>
                        <th class="px-5 py-3.5">Instansi</th>
                        <th class="px-5 py-3.5">STR / SIP</th>
                        <th class="px-5 py-3.5 rounded-r-[10px] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#DCE8E5]">
                    @forelse ($pendingDoctorUsers as $doctor)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-bold text-[#0F2623]">{{ $doctor->name }}</p>
                                <p class="text-[12px] text-[#6E8580]">{{ $doctor->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-[#425C57]">
                                {{ $doctor->specialty ?: 'Dokter Umum' }}
                            </td>
                            <td class="px-5 py-4 text-[#425C57]">
                                {{ $doctor->workplace ?: 'Belum diisi' }}
                            </td>
                            <td class="px-5 py-4 text-[#425C57]">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span>{{ $doctor->doctor_idi_number ?: 'Dokumen' }}</span>
                                    @if ($doctor->doctor_str_file)
                                        <a href="{{ asset('storage/' . $doctor->doctor_str_file) }}"
                                           target="_blank"
                                           class="text-[12px] font-semibold text-[#0B6357] hover:underline">
                                            STR
                                        </a>
                                    @endif
                                    @if ($doctor->doctor_sip_file)
                                        <a href="{{ asset('storage/' . $doctor->doctor_sip_file) }}"
                                           target="_blank"
                                           class="text-[12px] font-semibold text-[#0B6357] hover:underline">
                                            SIP
                                        </a>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <form action="{{ route('admin.users.approve-doctor', $doctor->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="rounded-[10px] bg-[#0B6357] px-4 py-1.5 text-[12.5px] font-semibold text-white hover:bg-[#09544A] transition">
                                            Setujui
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.users.reject-doctor', $doctor->id) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                class="px-2 py-1.5 text-[12.5px] font-semibold text-[#DC2626] hover:text-[#B91C1C] transition">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-[#6E8580]">
                                Tidak ada akun dokter yang menunggu verifikasi saat ini.
                                <a href="{{ route('admin.users.index') }}" class="ml-1 font-semibold text-[#0B6357] hover:underline">
                                    Lihat semua pengguna &rarr;
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Bottom 2 Cards: Aktivitas Terbaru & Status Layanan --}}
    <section class="grid grid-cols-1 xl:grid-cols-[1.45fr_1fr] gap-5">
        <div class="rounded-[20px] bg-white p-6">
            <h2 class="text-[17px] font-bold text-[#0F2623]">Aktivitas Terbaru</h2>
            <div class="mt-4 divide-y divide-[#DCE8E5]">
                @forelse ($recentActivities as $activity)
                    <a href="{{ $activity['href'] }}" class="block py-3.5 first:pt-1 last:pb-1 group">
                        <p class="text-[13.5px] font-medium text-[#0F2623] group-hover:text-[#0B6357] transition">
                            {{ $activity['title'] }}
                        </p>
                        <p class="mt-1 text-[12px] text-[#6E8580]">
                            {{ $activity['time']?->diffForHumans() ?? 'Baru saja' }} &middot; {{ $activity['category'] }}
                        </p>
                    </a>
                @empty
                    <p class="py-6 text-[13.5px] text-[#6E8580]">Belum ada aktivitas terbaru.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-[20px] bg-white p-6 flex flex-col justify-between">
            <div>
                <h2 class="text-[17px] font-bold text-[#0F2623]">Status Layanan</h2>
                <p class="mt-1 text-[12.5px] text-[#6E8580]">Pemantauan integrasi sistem Helavio</p>

                <div class="mt-4 divide-y divide-[#DCE8E5]">
                    @foreach ($serviceStatuses as $service)
                        <div class="py-3.5 flex items-center justify-between gap-3">
                            <span class="text-[13.5px] font-medium text-[#0F2623]">{{ $service['name'] }}</span>
                            <span class="inline-flex rounded-full px-3 py-1 text-[11.5px] font-semibold {{ $service['tone'] }}">
                                {{ $service['label'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 pt-3.5 border-t border-[#DCE8E5] flex items-center justify-between text-[12px] text-[#6E8580]">
                <span>{{ number_format($totalArticles, 0, ',', '.') }} Artikel &middot; {{ number_format($totalCategories ?? 0, 0, ',', '.') }} Kategori</span>
                <a href="{{ route('admin.articles.index') }}" class="font-semibold text-[#0B6357] hover:underline">
                    Kelola Konten &rarr;
                </a>
            </div>
        </div>
    </section>
@endsection
