<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ ($pageMode ?? 'consultations') === 'doctors' ? 'Pilih Dokter - Helavio' : 'Konsultasi & Keluhan Dokter - Helavio' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak]{display:none!important}
    </style>
</head>
<body class="min-h-screen bg-[#F4F8F7] font-sans text-[#0F2623] antialiased">
<x-public-navbar />

@php
    $pageMode = $pageMode ?? 'consultations';
    $totalKeluhan = $keluhans->count();
    $menunggu = $keluhans->where('status', 'menunggu')->count();
    $dijawab = $keluhans->where('status', 'dijawab')->count();
    $hasActivePremium = $hasActivePremium ?? $premiumKeluhans->whereIn('premium_status', ['requested', 'active'])->isNotEmpty();
    $makeInitials = function (?string $name): string {
        $parts = collect(explode(' ', trim((string) ($name ?: 'D'))))->filter();
        return strtoupper($parts->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') ?: 'D');
    };
@endphp

<main class="py-8 sm:py-9">
    <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-0">
        {{-- TOP HEADER ROW --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="text-[26px] font-bold tracking-tight text-[#0F2623] sm:text-[28px]">
                        {{ $pageMode === 'doctors' ? 'Pilih Dokter Terverifikasi' : ($pageMode === 'premium-registration' ? 'Aktifkan Akun Premium' : 'Konsultasi & Keluhan Dokter') }}
                    </h1>
                    @if($user->hasActivePremium())
                        <span class="rounded-full bg-[#FFF7E6] px-3 py-1 text-[12px] font-bold text-[#92400E]">
                            Helavio Plus Aktif · s.d. {{ $user->premium_until->translatedFormat('d M Y') }}
                        </span>
                    @else
                        <span class="rounded-full bg-[#EDF5F3] px-3 py-1 text-[12px] font-semibold text-[#0B6357]">
                            Akun Gratis
                        </span>
                    @endif
                </div>
                <p class="mt-1 text-[13.5px] text-[#425C57]">
                    @if($pageMode === 'doctors')
                        Pilih dokter terverifikasi untuk memulai konsultasi privat berkelanjutan via Helavio Plus.
                    @elseif($pageMode === 'premium-registration')
                        Selesaikan aktivasi paket untuk melanjutkan konsultasi dengan dokter pilihan Anda.
                    @else
                        Kirim keluhan reguler gratis atau lanjutkan percakapan privat bersama dokter terverifikasi.
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @if($pageMode === 'doctors')
                    <a href="{{ route('premium.conversations.index') }}" class="inline-flex items-center justify-center rounded-[12px] bg-white px-4 py-2.5 text-[13.5px] font-semibold text-[#0B6357] transition hover:bg-[#EDF5F3]">
                        Chat Premium
                    </a>
                    @if(!$user->hasActivePremium())
                        <a href="{{ route('premium.register') }}" class="inline-flex items-center justify-center rounded-[12px] bg-[#0B6357] px-5 py-2.5 text-[13.5px] font-semibold text-white transition hover:bg-[#09544A]">
                            Aktifkan Helavio Plus
                        </a>
                    @endif
                @elseif($pageMode === 'consultations')
                    <a href="{{ route('doctors.index') }}" class="inline-flex items-center justify-center rounded-[12px] bg-white px-4 py-2.5 text-[13.5px] font-semibold text-[#0B6357] transition hover:bg-[#EDF5F3]">
                        Pilih Dokter
                    </a>
                    <a href="#form-keluhan" class="inline-flex items-center justify-center rounded-[12px] bg-[#0B6357] px-5 py-2.5 text-[13.5px] font-semibold text-white transition hover:bg-[#09544A]">
                        Buat Keluhan Baru
                    </a>
                @else
                    <a href="{{ route('doctors.index') }}" class="inline-flex items-center justify-center rounded-[12px] bg-white px-4 py-2.5 text-[13.5px] font-semibold text-[#0B6357] transition hover:bg-[#EDF5F3]">
                        Kembali ke Pilih Dokter
                    </a>
                @endif
            </div>
        </div>

        @if(session('ok'))
            <div class="mb-5 rounded-[14px] border border-[#DCE8E5] bg-[#ECFDF3] px-5 py-3.5 text-[13.5px] font-medium text-[#15803D]">{{ session('ok') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-5 rounded-[14px] border border-[#FECACA] bg-[#FEF2F2] px-5 py-3.5 text-[13.5px] text-[#DC2626]">
                <ul class="list-inside list-disc space-y-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        {{-- MODE: PREMIUM REGISTRATION --}}
        @if($pageMode === 'premium-registration' && isset($selectedDoctor))
            <section id="daftar-premium" class="mx-auto max-w-3xl">
                <div class="overflow-hidden rounded-[20px] bg-white">
                    <div class="bg-[#0B6357] px-7 py-6 text-white">
                        <span class="inline-flex rounded-full bg-[#09544A] px-3 py-1 text-[11.5px] font-semibold text-white/90">Helavio Plus · Paket 30 Hari</span>
                        <h2 class="mt-3 text-[24px] font-bold">Keluhan Premium Helavio</h2>
                        <p class="mt-1.5 text-[13.5px] text-white/80">Buka akses percakapan berkelanjutan dan konsultasikan keluhan Anda dengan dokter yang dipilih.</p>
                    </div>
                    <div class="p-6 sm:p-7">
                        <div class="flex items-center gap-4 rounded-[14px] bg-[#EDF5F3] p-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#0B6357] text-[14px] font-bold text-white">{{ $makeInitials($selectedDoctor->name) }}</div>
                            <div>
                                <p class="text-[12px] font-semibold text-[#0B6357]">Dokter pilihan</p>
                                <h3 class="text-[16px] font-bold text-[#0F2623]">{{ $selectedDoctor->name }}</h3>
                                <p class="text-[13px] text-[#425C57]">{{ $selectedDoctor->specialty ?: 'Dokter Umum' }}</p>
                            </div>
                        </div>
                        <div class="mt-5 grid gap-3 sm:grid-cols-3">
                            <div class="rounded-[14px] bg-[#F4F8F7] p-4 text-[13px] text-[#425C57]"><strong class="mb-1 block text-[#0F2623]">Chat lanjutan</strong>Pesan tidak berhenti pada satu jawaban.</div>
                            <div class="rounded-[14px] bg-[#F4F8F7] p-4 text-[13px] text-[#425C57]"><strong class="mb-1 block text-[#0F2623]">Lampiran privat</strong>Gambar hanya dapat dibuka oleh peserta.</div>
                            <div class="rounded-[14px] bg-[#F4F8F7] p-4 text-[13px] text-[#425C57]"><strong class="mb-1 block text-[#0F2623]">Riwayat aman</strong>Percakapan tetap tersimpan setelah selesai.</div>
                        </div>
                        <div class="mt-6 flex flex-wrap items-center gap-3">
                            <a href="{{ route('premium.register', ['doctor' => $selectedDoctor->id]) }}" class="inline-flex flex-1 items-center justify-center rounded-[12px] bg-[#0B6357] px-6 py-3 text-[14px] font-semibold text-white transition hover:bg-[#09544A]">Pilih paket Premium</a>
                            <a href="{{ route('doctors.index') }}" class="inline-flex items-center justify-center rounded-[12px] bg-[#EDF5F3] px-5 py-3 text-[14px] font-semibold text-[#0B6357] transition hover:bg-[#DCECE8]">Pilih dokter lain</a>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- MODE: DOCTORS DIRECTORY --}}
        @if($pageMode === 'doctors')
            <section id="daftar-dokter" x-data="{ searchDoctor: '' }">
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3 rounded-[16px] bg-white p-4">
                    <div class="w-full sm:max-w-sm">
                        <input
                            type="search"
                            x-model.trim="searchDoctor"
                            placeholder="Cari nama dokter atau spesialisasi..."
                            class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[13.5px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                        >
                    </div>
                    <p class="text-[13px] text-[#6E8580]">{{ $doctors->count() }} dokter terverifikasi tersedia</p>
                </div>

                <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @forelse($doctors as $doctor)
                        @php
                            $doctorSearch = mb_strtolower($doctor->name . ' ' . ($doctor->specialty ?: 'Dokter Umum') . ' ' . ($doctor->workplace ?: ''));
                        @endphp
                        <article
                            x-data="{ detailsOpen: false }"
                            data-search="{{ $doctorSearch }}"
                            x-show="!searchDoctor || $el.dataset.search.includes(searchDoctor.toLowerCase())"
                            @click="detailsOpen = true"
                            @keydown.enter.self.prevent="detailsOpen = true"
                            @keydown.escape.window="detailsOpen = false"
                            tabindex="0"
                            role="button"
                            aria-label="Lihat profil {{ $doctor->name }}"
                            class="flex cursor-pointer flex-col rounded-[20px] bg-white p-6 transition hover:ring-2 hover:ring-[#0B6357]/25 focus:outline-none focus:ring-2 focus:ring-[#0B6357]"
                        >
                            <div class="flex items-start gap-3.5">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#0B6357] text-[15px] font-bold text-white">
                                    {{ $makeInitials($doctor->name) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <h3 class="truncate text-[16px] font-bold text-[#0F2623]">{{ $doctor->name }}</h3>
                                    <p class="mt-0.5 text-[13px] font-semibold text-[#0B6357]">Terverifikasi · {{ $doctor->specialty ?: 'Dokter Umum' }}</p>
                                    <p class="mt-0.5 truncate text-[12px] text-[#6E8580]">{{ $doctor->workplace ?: 'Konsultasi online Helavio' }}</p>
                                </div>
                            </div>

                            <p class="mt-4 line-clamp-3 min-h-[3.75rem] flex-1 text-[13.5px] leading-[1.55] text-[#425C57]">
                                {{ $doctor->about ?: 'Siap membantu memberikan informasi dan arahan kesehatan melalui konsultasi Helavio.' }}
                            </p>

                            <div class="mt-5 pt-4 border-t border-[#DCE8E5]/70">
                                @if($user->hasActivePremium() && ! $hasActivePremium)
                                    <a @click.stop href="{{ route('premium.conversations.start', $doctor) }}" class="block w-full rounded-[12px] bg-[#0B6357] px-4 py-2.5 text-center text-[13.5px] font-semibold text-white transition hover:bg-[#09544A]">Mulai Keluhan Premium</a>
                                @elseif($user->hasActivePremium() && $hasActivePremium && $activePremiumConsultation?->doctor_id === $doctor->id)
                                    <a @click.stop href="{{ route('premium.conversations.show', $activePremiumConsultation) }}" class="block w-full rounded-[12px] bg-[#EDF5F3] px-4 py-2.5 text-center text-[13.5px] font-semibold text-[#0B6357] transition hover:bg-[#DCECE8]">Buka percakapan aktif</a>
                                @elseif($user->hasActivePremium() && $hasActivePremium)
                                    <button @click.stop type="button" disabled class="w-full cursor-not-allowed rounded-[12px] bg-[#F4F8F7] px-4 py-2.5 text-[13px] font-semibold text-[#6E8580]">Premium terhubung ke {{ $activePremiumConsultation?->doctor->name ?? 'dokter lain' }}</button>
                                @else
                                    <a @click.stop href="{{ route('premium.register', ['doctor' => $doctor->id]) }}" class="block w-full rounded-[12px] bg-[#0B6357] px-4 py-2.5 text-center text-[13.5px] font-semibold text-white transition hover:bg-[#09544A]">Aktifkan Premium untuk konsultasi</a>
                                @endif
                            </div>

                            <template x-teleport="body">
                                <div
                                    x-show="detailsOpen"
                                    x-cloak
                                    x-transition.opacity
                                    @click.self="detailsOpen = false"
                                    class="fixed inset-0 z-[100] flex items-center justify-center bg-[#0F2623]/55 p-4 sm:p-6"
                                    role="dialog"
                                    aria-modal="true"
                                    aria-label="Profil dokter {{ $doctor->name }}"
                                >
                                    <div x-show="detailsOpen" x-transition.scale.origin.center class="relative max-h-[90vh] w-full max-w-2xl overflow-y-auto rounded-[20px] bg-white">
                                        <button type="button" @click="detailsOpen = false" class="absolute right-4 top-4 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-[#09544A] text-white/90 transition hover:bg-white hover:text-[#0F2623]" aria-label="Tutup profil dokter">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18 18 6M6 6l12 12"/></svg>
                                        </button>

                                        <div class="bg-[#0B6357] px-6 py-7 text-white sm:px-8">
                                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                                <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full bg-[#09544A] text-[22px] font-bold text-white">{{ $makeInitials($doctor->name) }}</div>
                                                <div>
                                                    <span class="inline-flex items-center rounded-full bg-[#09544A] px-3 py-1 text-[11.5px] font-semibold text-white/95">Dokter terverifikasi</span>
                                                    <h3 class="mt-2 text-[22px] font-bold">{{ $doctor->name }}</h3>
                                                    <p class="mt-0.5 text-[14px] text-white/85">{{ $doctor->specialty ?: 'Dokter Umum' }}</p>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="p-6 sm:p-8">
                                            <div class="grid gap-3 sm:grid-cols-2">
                                                <div class="rounded-[14px] bg-[#EDF5F3] p-4">
                                                    <p class="text-[11.5px] font-semibold text-[#0B6357]">Spesialisasi</p>
                                                    <p class="mt-1 text-[14.5px] font-bold text-[#0F2623]">{{ $doctor->specialty ?: 'Dokter Umum' }}</p>
                                                </div>
                                                <div class="rounded-[14px] bg-[#F4F8F7] p-4">
                                                    <p class="text-[11.5px] font-semibold text-[#6E8580]">Tempat praktik</p>
                                                    <p class="mt-1 text-[14.5px] font-bold text-[#0F2623]">{{ $doctor->workplace ?: 'Konsultasi online Helavio' }}</p>
                                                </div>
                                            </div>

                                            <div class="mt-5">
                                                <p class="text-[12.5px] font-bold text-[#0B6357]">Tentang dokter</p>
                                                <p class="mt-2 text-[14px] leading-relaxed text-[#425C57]">{{ $doctor->about ?: 'Siap membantu memberikan informasi dan arahan kesehatan melalui konsultasi Helavio.' }}</p>
                                            </div>

                                            <div class="mt-5 grid gap-3 sm:grid-cols-3">
                                                <div class="rounded-[14px] bg-[#F4F8F7] p-3.5 text-[12.5px] text-[#425C57]"><strong class="mb-0.5 block text-[#0F2623]">Konsultasi privat</strong>Pesan hanya dapat dilihat oleh Anda dan dokter.</div>
                                                <div class="rounded-[14px] bg-[#F4F8F7] p-3.5 text-[12.5px] text-[#425C57]"><strong class="mb-0.5 block text-[#0F2623]">Lampiran aman</strong>Kirim gambar pendukung secara privat.</div>
                                                <div class="rounded-[14px] bg-[#F4F8F7] p-3.5 text-[12.5px] text-[#425C57]"><strong class="mb-0.5 block text-[#0F2623]">Riwayat tersimpan</strong>Percakapan dapat dibaca kembali.</div>
                                            </div>

                                            <div class="mt-6 flex flex-col-reverse gap-2.5 border-t border-[#DCE8E5] pt-5 sm:flex-row sm:justify-end">
                                                <button type="button" @click="detailsOpen = false" class="rounded-[12px] bg-[#F4F8F7] px-5 py-2.5 text-[13.5px] font-semibold text-[#425C57] transition hover:bg-[#EDF5F3]">Tutup</button>
                                                @if($user->hasActivePremium() && ! $hasActivePremium)
                                                    <a href="{{ route('premium.conversations.start', $doctor) }}" class="rounded-[12px] bg-[#0B6357] px-5 py-2.5 text-center text-[13.5px] font-semibold text-white transition hover:bg-[#09544A]">Mulai konsultasi</a>
                                                @elseif($user->hasActivePremium() && $hasActivePremium && $activePremiumConsultation?->doctor_id === $doctor->id)
                                                    <a href="{{ route('premium.conversations.show', $activePremiumConsultation) }}" class="rounded-[12px] bg-[#EDF5F3] px-5 py-2.5 text-center text-[13.5px] font-semibold text-[#0B6357] transition hover:bg-[#DCECE8]">Buka percakapan aktif</a>
                                                @elseif($user->hasActivePremium() && $hasActivePremium)
                                                    <button type="button" disabled class="cursor-not-allowed rounded-[12px] bg-[#F4F8F7] px-5 py-2.5 text-[13.5px] font-semibold text-[#6E8580]">Premium terhubung ke dokter lain</button>
                                                @else
                                                    <a href="{{ route('premium.register', ['doctor' => $doctor->id]) }}" class="rounded-[12px] bg-[#0B6357] px-5 py-2.5 text-center text-[13.5px] font-semibold text-white transition hover:bg-[#09544A]">Aktifkan Premium untuk konsultasi</a>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </article>
                    @empty
                        <div class="rounded-[20px] bg-white p-10 text-center text-[14px] text-[#6E8580] md:col-span-2 lg:col-span-3">Belum ada dokter terverifikasi.</div>
                    @endforelse
                </div>
            </section>
        @endif

        {{-- MODE: REGULAR CONSULTATIONS (KELUHAN REGULER) --}}
        @if($pageMode === 'consultations')
            <section class="grid items-start gap-5 lg:grid-cols-[360px_minmax(0,1fr)]">
                {{-- LEFT PANE: SEGMENTED TABS + SUBMIT FORM --}}
                <aside id="form-keluhan" class="rounded-[20px] bg-white p-5">
                    <div class="grid grid-cols-2 gap-1.5">
                        <a href="{{ route('premium.conversations.index') }}" class="flex items-center justify-center rounded-[12px] px-3 py-2.5 text-[13.5px] font-medium text-[#425C57] transition hover:bg-[#F4F8F7] hover:text-[#0B6357]">
                            Chat Premium
                        </a>
                        <span class="flex items-center justify-center rounded-[12px] bg-[#EDF5F3] px-3 py-2.5 text-[13.5px] font-semibold text-[#0B6357]">
                            Keluhan Reguler
                        </span>
                    </div>

                    <div class="mt-5 border-t border-[#DCE8E5] pt-5">
                        <h2 class="text-[17px] font-bold text-[#0F2623]">Kirim Keluhan Gratis</h2>
                        <p class="mt-1 text-[13px] text-[#6E8580]">Tuliskan gejala Anda dengan jelas. Dokter umum akan memberikan satu jawaban tertulis.</p>

                        <form
                            method="POST"
                            action="{{ route('keluhan.store') }}"
                            enctype="multipart/form-data"
                            data-keluhan-confirm-form
                            data-confirm-title="Yakin ingin mengirim keluhan?"
                            data-confirm-desc="Pastikan judul, detail gejala, dan lampiran foto sudah sesuai sebelum diteruskan ke dokter."
                            data-confirm-button="Ya, Kirim"
                            data-loading-title="Sedang mengirim keluhan..."
                            data-loading-desc="Mohon tunggu sebentar, keluhan Anda sedang diteruskan ke dokter Helavio."
                            data-success-title="Keluhan Berhasil Dikirim"
                            data-success-desc="Keluhan Anda sudah masuk ke antrean dokter. Jawaban dapat dipantau langsung di riwayat keluhan."
                            class="mt-4 space-y-3.5"
                        >
                            @csrf
                            <div>
                                <label for="keluhan-judul" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Judul Keluhan</label>
                                <input
                                    id="keluhan-judul"
                                    name="judul"
                                    value="{{ old('judul') }}"
                                    maxlength="255"
                                    required
                                    placeholder="Contoh: Demam naik turun 2 hari"
                                    class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-3.5 py-2.5 text-[13.5px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                                >
                            </div>

                            <div>
                                <label for="keluhan-isi" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Detail Gejala</label>
                                <textarea
                                    id="keluhan-isi"
                                    name="isi"
                                    rows="5"
                                    maxlength="5000"
                                    required
                                    placeholder="Jelaskan durasi keluhan, suhu tubuh, atau obat yang sudah diminum..."
                                    class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-3.5 py-2.5 text-[13.5px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                                >{{ old('isi') }}</textarea>
                            </div>

                            <div>
                                <label for="keluhan-gambar" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Lampiran Foto (Opsional)</label>
                                <input
                                    id="keluhan-gambar"
                                    type="file"
                                    name="gambar"
                                    accept="image/jpeg,image/png,image/webp"
                                    class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-3 py-2 text-[13px] text-[#425C57] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#EDF5F3] file:px-3 file:py-1.5 file:text-[12px] file:font-semibold file:text-[#0B6357] hover:file:bg-[#DCECE8]"
                                >
                            </div>

                            <button type="submit" class="w-full rounded-[12px] bg-[#0B6357] px-5 py-3 text-[14px] font-semibold text-white transition hover:bg-[#09544A]">
                                Kirim Keluhan Gratis
                            </button>
                        </form>
                    </div>
                </aside>

                {{-- RIGHT PANE: SUBMITTED COMPLAINTS LIST --}}
                <div class="space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-[20px] bg-white px-6 py-4">
                        <div>
                            <h2 class="text-[17px] font-bold text-[#0F2623]">Riwayat Keluhan Reguler</h2>
                            <p class="text-[12.5px] text-[#6E8580]">Pantau status antrean dan jawaban dokter untuk setiap keluhan Anda.</p>
                        </div>
                        <div class="flex flex-wrap items-center gap-2 text-[12px] font-semibold">
                            <span class="rounded-full bg-[#F4F8F7] px-3 py-1 text-[#425C57]">{{ $totalKeluhan }} total</span>
                            <span class="rounded-full bg-[#FFF7E6] px-3 py-1 text-[#92400E]">{{ $menunggu }} menunggu</span>
                            <span class="rounded-full bg-[#ECFDF3] px-3 py-1 text-[#15803D]">{{ $dijawab }} dijawab</span>
                        </div>
                    </div>

                    @forelse($keluhans as $keluhan)
                        <article class="rounded-[20px] bg-white p-6">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="rounded-full px-2.5 py-0.5 text-[11.5px] font-semibold {{ $keluhan->status === 'dijawab' ? 'bg-[#ECFDF3] text-[#15803D]' : 'bg-[#FFF7E6] text-[#92400E]' }}">
                                            {{ ucfirst($keluhan->status) }}
                                        </span>
                                        <span class="text-[12px] text-[#6E8580]">{{ $keluhan->created_at->translatedFormat('d M Y, H:i') }}</span>
                                    </div>
                                    <h3 class="mt-2 text-[17px] font-bold text-[#0F2623]">{{ $keluhan->judul }}</h3>
                                </div>
                                <form method="POST" action="{{ route('keluhan.destroy', $keluhan) }}" onsubmit="return confirm('Hapus keluhan ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-[10px] px-3 py-1.5 text-[12.5px] font-semibold text-[#DC2626] transition hover:bg-[#FEF2F2]">
                                        Hapus
                                    </button>
                                </form>
                            </div>

                            <p class="mt-3 whitespace-pre-line text-[14px] leading-[1.6] text-[#425C57]">{{ $keluhan->isi }}</p>

                            @if($keluhan->gambar)
                                <a href="{{ asset('storage/'.$keluhan->gambar) }}" target="_blank" class="mt-4 block overflow-hidden rounded-[14px]">
                                    <img src="{{ asset('storage/'.$keluhan->gambar) }}" alt="Lampiran keluhan" loading="lazy" class="max-h-64 w-full object-cover">
                                </a>
                            @endif

                            @if($keluhan->jawaban)
                                <div class="mt-4 rounded-[14px] bg-[#EDF5F3] p-4">
                                    <p class="text-[12.5px] font-bold text-[#0B6357]">Jawaban Dokter</p>
                                    <p class="mt-1.5 whitespace-pre-line text-[14px] leading-[1.6] text-[#0F2623]">{{ $keluhan->jawaban }}</p>
                                </div>
                            @else
                                <div class="mt-4 rounded-[12px] bg-[#F4F8F7] px-4 py-3 text-[13px] text-[#6E8580]">
                                    Menunggu satu jawaban dari dokter.
                                </div>
                            @endif
                        </article>
                    @empty
                        <div class="rounded-[20px] bg-white px-6 py-12 text-center">
                            <p class="text-[15px] font-semibold text-[#0F2623]">Belum ada keluhan reguler</p>
                            <p class="mt-1 text-[13.5px] text-[#6E8580]">Isi formulir di sebelah kiri untuk mengirim keluhan pertama Anda kepada dokter.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        @endif
    </div>
</main>

<x-ai-orb />
</body>
</html>
