@php
    $premiumLabels = [
        'requested' => 'Menunggu',
        'active' => 'Sesi Aktif',
        'paused' => 'Dijeda',
        'closed' => 'Selesai',
        'rejected' => 'Ditolak',
    ];
    $premiumTones = [
        'requested' => 'bg-[#FFF7E6] text-[#92400E]',
        'active' => 'bg-[#ECFDF3] text-[#15803D]',
        'paused' => 'bg-[#FFF7E6] text-[#92400E]',
        'closed' => 'bg-[#F4F8F7] text-[#425C57]',
        'rejected' => 'bg-[#FEF2F2] text-[#DC2626]',
    ];
    $waitingFreeCount = $keluhans->where('status', 'menunggu')->count();
    $answeredFreeCount = $keluhans->where('status', 'dijawab')->count();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keluhan Pasien · Helavio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important;}</style>
</head>
<body class="min-h-screen bg-[#F4F8F7] font-sans antialiased text-[#0F2623] flex flex-col">

    <x-public-navbar :show-search="false" />

    <main class="flex-1 w-full max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0 py-8 space-y-6">
        {{-- Page Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-[26px] sm:text-[28px] font-bold tracking-tight text-[#0F2623]">
                    Keluhan Pasien
                </h1>
                <p class="mt-1 text-[14px] text-[#6E8580]">
                    Tinjau pertanyaan pasien reguler dan berikan jawaban klinis yang jelas dan terstruktur.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('dokter.premium') }}"
                   class="inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-4 py-2 text-[13px] font-semibold text-white hover:bg-[#09544A] transition">
                    Buka Chat Premium
                </a>
                <a href="{{ route('doctor.dashboard') }}"
                   class="inline-flex items-center justify-center rounded-[10px] bg-white px-4 py-2 text-[13px] font-semibold text-[#425C57] hover:text-[#0B6357] transition">
                    Kembali ke Beranda
                </a>
            </div>
        </div>

        @if (session('ok'))
            <div class="rounded-[14px] bg-[#ECFDF3] px-5 py-3.5 text-[13.5px] font-medium text-[#15803D]">
                {{ session('ok') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-[14px] bg-[#FEF2F2] px-5 py-3.5 text-[13.5px] text-[#DC2626]">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Optional Premium Keluhan Section (preserved when passed) --}}
        @if ($premiumKeluhans->isNotEmpty())
            <section class="space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-[18px] font-bold text-[#0F2623]">Konsultasi Premium Anda</h2>
                        <p class="text-[13px] text-[#6E8580]">Percakapan privat dari pasien yang memilih Anda.</p>
                    </div>
                    <div class="flex items-center gap-2 text-[12px] font-semibold">
                        <span class="rounded-full bg-[#FFF7E6] px-3 py-1 text-[#92400E]">
                            {{ $premiumKeluhans->where('premium_status', 'requested')->count() }} Menunggu
                        </span>
                        <span class="rounded-full bg-[#ECFDF3] px-3 py-1 text-[#15803D]">
                            {{ $premiumKeluhans->where('premium_status', 'active')->count() }} Aktif
                        </span>
                    </div>
                </div>

                @foreach ($premiumKeluhans as $consultation)
                    @php
                        $initials = collect(explode(' ', $consultation->user->name ?? 'Pasien'))
                            ->filter()
                            ->take(2)
                            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                            ->implode('');
                    @endphp
                    <article class="rounded-[20px] bg-white overflow-hidden">
                        <header class="flex flex-col gap-4 border-b border-[#DCE8E5] px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#0B6357] text-[12.5px] font-bold text-white">
                                    {{ $initials }}
                                </div>
                                <div class="min-w-0">
                                    <h3 class="truncate text-[15px] font-bold text-[#0F2623]">
                                        {{ $consultation->user->name ?? 'Pasien' }} &middot; Helavio Plus
                                    </h3>
                                    <p class="mt-0.5 truncate text-[12.5px] text-[#6E8580]">{{ $consultation->judul }}</p>
                                </div>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 shrink-0">
                                <span class="rounded-full px-3 py-1 text-[12px] font-semibold {{ $premiumTones[$consultation->premium_status] ?? 'bg-[#F4F8F7] text-[#425C57]' }}">
                                    {{ $premiumLabels[$consultation->premium_status] ?? ucfirst($consultation->premium_status) }}
                                </span>
                                @if ($consultation->premium_status === 'requested' && $consultation->user->hasActivePremium())
                                    <form method="POST" action="{{ route('dokter.keluhan-premium.accept', $consultation) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-[10px] bg-[#0B6357] px-4 py-1.5 text-[12.5px] font-semibold text-white hover:bg-[#09544A] transition">
                                            Terima
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('dokter.keluhan-premium.reject', $consultation) }}" onsubmit="return confirm('Tolak permintaan konsultasi ini?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-[10px] bg-[#FEF2F2] px-4 py-1.5 text-[12.5px] font-semibold text-[#DC2626] hover:bg-[#FEE2E2] transition">
                                            Tolak
                                        </button>
                                    </form>
                                @elseif ($consultation->premium_status === 'active' && $consultation->user->hasActivePremium())
                                    <form method="POST" action="{{ route('keluhan.premium.close', $consultation) }}" onsubmit="return confirm('Selesaikan konsultasi ini?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded-[10px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-1.5 text-[12.5px] font-semibold text-[#0F2623] hover:border-[#0B6357] hover:text-[#0B6357] transition">
                                            Selesaikan Sesi
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </header>

                        <div class="max-h-[400px] space-y-4 overflow-y-auto bg-white p-6">
                            @foreach ($consultation->pesanPremium->sortBy('created_at') as $message)
                                @php $mine = $message->sender_id === auth()->id(); @endphp
                                <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                                    <div class="max-w-[88%] sm:max-w-[70%] rounded-[16px] px-5 py-3.5 {{ $mine ? 'bg-[#0B6357] text-white' : 'bg-[#F4F8F7] text-[#0F2623]' }}">
                                        <p class="text-[11.5px] font-medium {{ $mine ? 'text-white/75' : 'text-[#6E8580]' }}">
                                            {{ $mine ? (auth()->user()->name ?? 'Dokter') : ($message->sender?->name ?? 'Pasien') }} &middot; {{ $message->created_at->timezone(config('app.timezone'))->format('H:i') }} WIB
                                        </p>
                                        <p class="mt-1 whitespace-pre-line text-[14px] leading-relaxed">{{ $message->pesan }}</p>
                                        @if ($message->gambar)
                                            <a href="{{ route('keluhan.premium.attachment', [$consultation, $message]) }}" target="_blank" class="mt-2.5 block overflow-hidden rounded-[12px]">
                                                <img src="{{ route('keluhan.premium.attachment', [$consultation, $message]) }}" alt="Lampiran pasien" loading="lazy" class="max-h-56 w-full object-cover">
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if ($consultation->premium_status === 'active' && $consultation->user->hasActivePremium())
                            <form method="POST" action="{{ route('keluhan.premium.message', $consultation) }}" enctype="multipart/form-data" class="border-t border-[#DCE8E5] bg-white px-6 py-4">
                                @csrf
                                <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                                    <textarea name="pesan" rows="2" maxlength="5000" placeholder="Tulis balasan untuk pasien..." class="w-full flex-1 resize-none rounded-[10px] border border-[#DCE8E5] bg-white px-4 py-2.5 text-[13.5px] text-[#0F2623] placeholder-[#6E8580] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357] focus:outline-none"></textarea>
                                    <label class="inline-flex cursor-pointer items-center justify-center rounded-[10px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[12.5px] font-semibold text-[#425C57] hover:border-[#0B6357] hover:text-[#0B6357] transition">
                                        Lampirkan Gambar
                                        <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="sr-only">
                                    </label>
                                    <button type="submit" class="rounded-[10px] bg-[#0B6357] px-5 py-2.5 text-[13.5px] font-semibold text-white hover:bg-[#09544A] transition">
                                        Kirim Pesan
                                    </button>
                                </div>
                            </form>
                        @elseif ($consultation->premium_status === 'requested' && $consultation->user->hasActivePremium())
                            <p class="border-t border-[#DCE8E5] bg-[#FFF7E6] px-6 py-3.5 text-[13.5px] text-[#92400E]">Terima permintaan untuk membuka percakapan dua arah.</p>
                        @elseif ($consultation->premium_status === 'paused' || !$consultation->user->hasActivePremium())
                            <p class="border-t border-[#DCE8E5] bg-[#FFF7E6] px-6 py-3.5 text-[13.5px] text-[#92400E]">Percakapan dijeda karena akun Premium pasien tidak aktif. Riwayat tetap dapat dibaca.</p>
                        @else
                            <p class="border-t border-[#DCE8E5] bg-[#F4F8F7] px-6 py-3.5 text-[13.5px] text-[#6E8580]">Percakapan ini sudah ditutup dan hanya dapat dibaca.</p>
                        @endif
                    </article>
                @endforeach
            </section>
        @endif

        {{-- Free Complaints Queue (Split-feel filterable workspace) --}}
        <section x-data="{ tab: 'all' }" class="space-y-4">
            <div class="rounded-[20px] bg-white p-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-[17px] font-bold text-[#0F2623]">Antrean Keluhan Reguler</h2>
                    <p class="mt-0.5 text-[13px] text-[#6E8580]">Jawaban pertama akan tercatat atas nama dokter yang merespons.</p>
                </div>
                <div class="inline-flex rounded-[12px] bg-[#F4F8F7] p-1 text-[12.5px] font-semibold">
                    <button type="button" @click="tab = 'all'"
                            :class="tab === 'all' ? 'bg-white text-[#0F2623]' : 'text-[#6E8580] hover:text-[#0F2623]'"
                            class="rounded-[9px] px-3.5 py-1.5 transition">
                        Semua ({{ $keluhans->count() }})
                    </button>
                    <button type="button" @click="tab = 'menunggu'"
                            :class="tab === 'menunggu' ? 'bg-white text-[#0F2623]' : 'text-[#6E8580] hover:text-[#0F2623]'"
                            class="rounded-[9px] px-3.5 py-1.5 transition">
                        Menunggu ({{ $waitingFreeCount }})
                    </button>
                    <button type="button" @click="tab = 'dijawab'"
                            :class="tab === 'dijawab' ? 'bg-white text-[#0F2623]' : 'text-[#6E8580] hover:text-[#0F2623]'"
                            class="rounded-[9px] px-3.5 py-1.5 transition">
                        Dijawab ({{ $answeredFreeCount }})
                    </button>
                </div>
            </div>

            <div class="space-y-4">
                @forelse ($keluhans as $keluhan)
                    @php
                        $patientInitials = collect(explode(' ', $keluhan->user->name ?? 'Pasien'))
                            ->filter()
                            ->take(2)
                            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                            ->implode('');
                    @endphp
                    <article x-show="tab === 'all' || tab === '{{ $keluhan->status }}'"
                             class="rounded-[20px] bg-white p-6">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div class="flex items-start gap-3.5 min-w-0">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $keluhan->status === 'dijawab' ? 'bg-[#0B6357]' : 'bg-[#D97706]' }} text-[12px] font-bold text-white">
                                    {{ $patientInitials }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-[12.5px] font-medium text-[#6E8580]">
                                        <span class="font-bold text-[#0F2623]">{{ $keluhan->user->name ?? 'Pasien' }}</span>
                                        @if($keluhan->user?->age) &middot; {{ $keluhan->user->age }} th @endif
                                        &middot; {{ $keluhan->created_at?->timezone(config('app.timezone'))->translatedFormat('d M Y, H:i') }} WIB
                                    </p>
                                    <h3 class="mt-1 text-[16px] font-bold text-[#0F2623]">{{ $keluhan->judul }}</h3>
                                </div>
                            </div>
                            <span class="w-fit shrink-0 rounded-full px-3 py-1 text-[12px] font-semibold {{ $keluhan->status === 'dijawab' ? 'bg-[#ECFDF3] text-[#15803D]' : 'bg-[#FFF7E6] text-[#92400E]' }}">
                                {{ $keluhan->status === 'dijawab' ? 'Dijawab' : 'Menunggu' }}
                            </span>
                        </div>

                        <div class="mt-4 rounded-[14px] bg-[#F4F8F7] p-4">
                            <p class="whitespace-pre-line text-[14px] leading-relaxed text-[#0F2623]">{{ $keluhan->isi }}</p>
                            @if ($keluhan->gambar)
                                <a href="{{ asset('storage/' . $keluhan->gambar) }}" target="_blank" class="mt-3 block max-w-md overflow-hidden rounded-[12px]">
                                    <img src="{{ asset('storage/' . $keluhan->gambar) }}" alt="Lampiran keluhan" loading="lazy" class="max-h-60 w-full object-cover">
                                </a>
                            @endif
                        </div>

                        @if (!$keluhan->jawaban)
                            <form method="POST" action="{{ route('dokter.keluhan.jawab', $keluhan) }}" class="mt-4 space-y-3">
                                @csrf
                                <label class="block text-[13px] font-semibold text-[#0F2623]">Jawaban Klinis</label>
                                <textarea name="jawaban"
                                          rows="3"
                                          maxlength="5000"
                                          required
                                          placeholder="Tulis saran klinis dan langkah awal yang jelas untuk pasien..."
                                          class="w-full rounded-[10px] border border-[#DCE8E5] bg-white px-4 py-3 text-[13.5px] text-[#0F2623] placeholder-[#6E8580] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357] focus:outline-none"></textarea>
                                <div class="flex justify-end">
                                    <button type="submit"
                                            class="rounded-[10px] bg-[#0B6357] px-5 py-2.5 text-[13.5px] font-semibold text-white hover:bg-[#09544A] transition">
                                        Kirim Jawaban
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="mt-4 rounded-[14px] bg-[#EDF5F3] p-4">
                                <p class="text-[12px] font-semibold text-[#0B6357]">Jawaban Tersimpan</p>
                                <p class="mt-1.5 whitespace-pre-line text-[14px] leading-relaxed text-[#0F2623]">{{ $keluhan->jawaban }}</p>
                            </div>
                        @endif
                    </article>
                @empty
                    <div class="rounded-[20px] bg-white p-12 text-center text-[13.5px] text-[#6E8580]">
                        Belum ada keluhan reguler dari pasien.
                    </div>
                @endforelse
            </div>
        </section>
    </main>
</body>
</html>
