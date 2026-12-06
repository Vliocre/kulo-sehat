@php
    use App\Models\DoctorWithdrawalRequest;
    use App\Models\Keluhan;
    use App\Models\PremiumPayment;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Str;

    $authUser = $user ?? Auth::user();
    $publicArticles = ($latestPublicArticles ?? $latestArticles ?? collect())->take(3);
    $totalArticles = $totalArticles ?? 0;

    $pendingKeluhanCount = 0;
    $activePremiumCount = 0;
    $availableBalance = 0;
    $recentComplaints = collect();

    if ($authUser) {
        $pendingKeluhanCount = Keluhan::query()
            ->where(function ($query) use ($authUser) {
                $query->where(function ($sub) {
                    $sub->where('jenis', 'gratis')->where('status', 'menunggu');
                })->orWhere(function ($sub) use ($authUser) {
                    $sub->where('jenis', 'premium')
                        ->where('doctor_id', $authUser->id)
                        ->where('premium_status', 'requested');
                });
            })
            ->count();

        $activePremiumCount = Keluhan::query()
            ->where('jenis', 'premium')
            ->where('doctor_id', $authUser->id)
            ->where('premium_status', 'active')
            ->count();

        $sharePercent = (int) config('premium.doctor_share_percent', 30);
        $grossRevenue = (int) PremiumPayment::query()
            ->where('doctor_id', $authUser->id)
            ->where('status', PremiumPayment::PAID)
            ->sum('amount');
        $doctorRevenue = intdiv($grossRevenue * $sharePercent, 100);
        $reservedWithdrawals = (int) DoctorWithdrawalRequest::query()
            ->where('doctor_id', $authUser->id)
            ->whereIn('status', [
                DoctorWithdrawalRequest::STATUS_PENDING,
                DoctorWithdrawalRequest::STATUS_APPROVED,
            ])
            ->sum('amount');
        $availableBalance = max(0, $doctorRevenue - $reservedWithdrawals);

        $recentComplaints = Keluhan::with('user:id,name,age')
            ->where(function ($query) use ($authUser) {
                $query->where(function ($sub) {
                    $sub->where('jenis', 'gratis')->where('status', 'menunggu');
                })->orWhere(function ($sub) use ($authUser) {
                    $sub->where('jenis', 'premium')
                        ->where('doctor_id', $authUser->id)
                        ->whereIn('premium_status', ['requested', 'active']);
                });
            })
            ->latest()
            ->take(3)
            ->get();
    }

    $utilities = [
        [
            'badge' => 'Keuangan',
            'title' => 'Saldo & Penarikan',
            'desc' => 'Pantau pendapatan konsultasi premium dan ajukan pencairan saldo ke rekening Anda.',
            'href' => route('doctor.withdrawals.index'),
        ],
        [
            'badge' => 'Edukasi',
            'title' => 'Kelola Artikel',
            'desc' => 'Sunting draf, perbarui rujukan klinis, dan pantau artikel kesehatan yang telah tayang.',
            'href' => route('doctor.articles.index'),
        ],
        [
            'badge' => 'Publikasi',
            'title' => 'Buat Artikel Baru',
            'desc' => 'Tulis artikel edukasi baru yang terstruktur untuk membantu pemahaman pasien Helavio.',
            'href' => route('doctor.articles.create'),
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panel Dokter · Helavio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important;}</style>
</head>
<body class="font-sans antialiased bg-[#F4F8F7] text-[#0F2623] min-h-screen flex flex-col">

    <x-public-navbar :show-search="false" />

    <main class="flex-1 w-full max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0 py-8 space-y-8">
        {{-- Solid #0B6357 Doctor Hero --}}
        <section class="rounded-[24px] bg-[#0B6357] p-7 sm:p-10 text-white">
            <div class="grid grid-cols-1 lg:grid-cols-[1.15fr_0.85fr] gap-8 items-center">
                <div>
                    <span class="inline-flex items-center rounded-full bg-[#09544A] px-3.5 py-1.5 text-[12px] font-semibold text-white">
                        Panel Dokter
                    </span>
                    <h1 class="mt-4 text-[30px] sm:text-[36px] font-bold leading-[1.18] tracking-tight text-white">
                        Kelola Konten Medis dan Edukasi Pasien
                    </h1>
                    <p class="mt-3 max-w-lg text-[15px] leading-relaxed text-white/85">
                        Pantau antrean keluhan pasien, tangani konsultasi premium, dan terbitkan artikel medis terpercaya.
                    </p>
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <a href="{{ route('doctor.articles.index') }}"
                           class="inline-flex items-center justify-center rounded-[10px] bg-white px-5 py-2.5 text-[13.5px] font-semibold text-[#0B6357] hover:bg-[#EDF5F3] transition">
                            Kelola Artikel
                        </a>
                        <a href="{{ route('doctor.articles.create') }}"
                           class="inline-flex items-center justify-center rounded-[10px] bg-[#09544A] px-5 py-2.5 text-[13.5px] font-semibold text-white hover:bg-[#07423A] transition">
                            Buat Artikel Baru
                        </a>
                    </div>
                </div>

                {{-- Flat White Practice Summary Card --}}
                <div class="rounded-[20px] bg-white p-6 text-[#0F2623]">
                    <h2 class="text-[15px] font-bold text-[#0F2623]">Ringkasan Praktik Hari Ini</h2>
                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="rounded-[14px] bg-[#F4F8F7] p-4">
                            <p class="text-[12px] font-medium text-[#6E8580]">Total Artikel</p>
                            <p class="mt-1.5 text-[22px] font-bold leading-tight text-[#0F2623]">{{ $totalArticles }}</p>
                        </div>
                        <div class="rounded-[14px] bg-[#F4F8F7] p-4">
                            <p class="text-[12px] font-medium text-[#6E8580]">Keluhan Menunggu</p>
                            <p class="mt-1.5 text-[22px] font-bold leading-tight text-[#D97706]">{{ $pendingKeluhanCount }}</p>
                        </div>
                        <div class="rounded-[14px] bg-[#F4F8F7] p-4">
                            <p class="text-[12px] font-medium text-[#6E8580]">Chat Premium Aktif</p>
                            <p class="mt-1.5 text-[22px] font-bold leading-tight text-[#0B6357]">{{ $activePremiumCount }}</p>
                        </div>
                        <div class="rounded-[14px] bg-[#F4F8F7] p-4">
                            <p class="text-[12px] font-medium text-[#6E8580]">Saldo Tersedia</p>
                            <p class="mt-1.5 text-[18px] sm:text-[20px] font-bold leading-tight text-[#0F2623] truncate">
                                Rp{{ number_format($availableBalance, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Alat Dokter --}}
        <section>
            <h2 class="text-[18px] font-bold text-[#0F2623] mb-4">Alat Dokter</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ($utilities as $tool)
                    <a href="{{ $tool['href'] }}"
                       class="group block rounded-[20px] bg-white p-6 transition hover:bg-[#FAFDFC]">
                        <span class="inline-flex rounded-full bg-[#EDF5F3] px-3 py-1 text-[11.5px] font-semibold text-[#0B6357]">
                            {{ $tool['badge'] }}
                        </span>
                        <h3 class="mt-3 text-[16px] font-bold text-[#0F2623] group-hover:text-[#0B6357] transition">
                            {{ $tool['title'] }} &rarr;
                        </h3>
                        <p class="mt-2 text-[13.5px] leading-relaxed text-[#425C57]">
                            {{ $tool['desc'] }}
                        </p>
                    </a>
                @endforeach
            </div>
        </section>

        {{-- Antrean Keluhan Terbaru --}}
        <section class="rounded-[20px] bg-white p-6 sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-3">
                <h2 class="text-[18px] font-bold text-[#0F2623]">Antrean Keluhan Terbaru</h2>
                <a href="{{ route('dokter.keluhan') }}"
                   class="text-[13px] font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                    Lihat Semua Keluhan &rarr;
                </a>
            </div>

            <div class="divide-y divide-[#DCE8E5]">
                @forelse ($recentComplaints as $item)
                    <div class="py-4 first:pt-2 last:pb-1 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-[14px] font-bold text-[#0F2623]">
                                {{ $item->user?->name ?? 'Pasien' }}@if($item->user?->age) &middot; {{ $item->user->age }} th @endif
                            </p>
                            <p class="mt-1 text-[13.5px] text-[#425C57] truncate">
                                {{ Str::limit($item->judul ?: $item->isi, 110) }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2.5 shrink-0">
                            @if ($item->isPremium())
                                <span class="inline-flex rounded-full bg-[#EDF5F3] px-3 py-1 text-[12px] font-semibold text-[#0B6357]">
                                    Premium
                                </span>
                                @if ($item->premium_status === 'requested')
                                    <form method="POST" action="{{ route('dokter.keluhan-premium.accept', $item) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                class="inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-4 py-1.5 text-[12.5px] font-semibold text-white hover:bg-[#09544A] transition">
                                            Terima
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('dokter.premium.show', $item) }}"
                                       class="inline-flex items-center justify-center rounded-[10px] bg-[#ECFDF3] px-4 py-1.5 text-[12.5px] font-semibold text-[#15803D] hover:bg-[#DCFCE7] transition">
                                        Aktif
                                    </a>
                                @endif
                            @else
                                <span class="inline-flex rounded-full bg-[#F4F8F7] px-3 py-1 text-[12px] font-semibold text-[#425C57]">
                                    Reguler
                                </span>
                                <a href="{{ route('dokter.keluhan') }}"
                                   class="inline-flex items-center justify-center rounded-[10px] bg-[#EDF5F3] px-4 py-1.5 text-[12.5px] font-semibold text-[#0B6357] hover:bg-[#DCECE8] transition">
                                    Jawab
                                </a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-[13.5px] text-[#6E8580]">
                        Belum ada antrean keluhan pasien saat ini.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Artikel Publik Terbaru --}}
        <section id="artikel">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                <h2 class="text-[18px] font-bold text-[#0F2623]">Artikel Publik Terbaru</h2>
                <a href="{{ route('doctor.articles.index') }}"
                   class="text-[13px] font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                    Kelola Semua Artikel &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @forelse ($publicArticles as $article)
                    @php
                        $readMinutes = max(1, (int) ceil(str_word_count(strip_tags((string) $article->content)) / 200));
                    @endphp
                    <article class="rounded-[20px] bg-white overflow-hidden flex flex-col">
                        <a href="{{ route('articles.public.show', $article->slug) }}"
                           class="block h-[160px] bg-[#E8F1EE] overflow-hidden">
                            @if ($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}"
                                     alt="{{ $article->title }}"
                                     class="w-full h-full object-cover">
                            @endif
                        </a>
                        <div class="p-5 flex-1 flex flex-col">
                            <span class="inline-flex w-fit rounded-full bg-[#EDF5F3] px-3 py-1 text-[11.5px] font-semibold text-[#0B6357]">
                                {{ $article->category->name ?? 'Artikel' }}
                            </span>
                            <h3 class="mt-3 text-[16px] font-bold leading-snug text-[#0F2623]">
                                <a href="{{ route('articles.public.show', $article->slug) }}"
                                   class="hover:text-[#0B6357] transition">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            <p class="mt-2 text-[13.5px] leading-relaxed text-[#425C57] flex-1">
                                {{ Str::limit(strip_tags((string) $article->content), 115) }}
                            </p>
                            <p class="mt-4 text-[12px] text-[#6E8580]">
                                {{ $article->author?->name ?? 'Tim Medis Helavio' }} &middot; {{ $readMinutes }} menit baca &middot; {{ $article->created_at?->translatedFormat('d M') }}
                            </p>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-[20px] bg-white p-10 text-center text-[13.5px] text-[#6E8580]">
                        Belum ada artikel publik.
                    </div>
                @endforelse
            </div>
        </section>
    </main>

    <x-site-footer />

</body>
</html>
