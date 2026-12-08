<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Konsultasi &amp; Keluhan Dokter - Helavio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak]{display:none!important}
    </style>
</head>
<body class="min-h-screen bg-[#F4F8F7] font-sans text-[#0F2623] antialiased">
<x-public-navbar />

@php
    $statusLabels = [
        'requested' => 'Menunggu',
        'active' => 'Aktif',
        'paused' => 'Dijeda',
        'closed' => 'Selesai',
        'rejected' => 'Ditolak',
    ];
    $statusClasses = [
        'requested' => 'bg-[#FFF7E6] text-[#92400E]',
        'active' => 'bg-[#ECFDF3] text-[#15803D]',
        'paused' => 'bg-[#FFF7E6] text-[#92400E]',
        'closed' => 'bg-[#F1F5F4] text-[#6E8580]',
        'rejected' => 'bg-[#FEF2F2] text-[#DC2626]',
    ];
    $makeInitials = function (?string $name): string {
        $parts = collect(explode(' ', trim((string) ($name ?: 'D'))))->filter();
        return strtoupper($parts->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') ?: 'D');
    };
@endphp

<main class="py-8 sm:py-9">
    <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-0">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-[26px] font-bold tracking-tight text-[#0F2623] sm:text-[28px]">Konsultasi &amp; Keluhan Dokter</h1>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ route('doctors.index') }}" class="inline-flex items-center justify-center rounded-[12px] bg-white px-4 py-2.5 text-[13.5px] font-semibold text-[#0B6357] transition hover:bg-[#EDF5F3]">
                    Pilih Dokter
                </a>
                <a href="{{ route('keluhan.index') }}" class="inline-flex items-center justify-center rounded-[12px] bg-[#0B6357] px-5 py-2.5 text-[13.5px] font-semibold text-white transition hover:bg-[#09544A]">
                    Buat Keluhan Baru
                </a>
            </div>
        </div>

        @if(session('ok'))
            <div class="mb-5 rounded-[14px] border border-[#DCE8E5] bg-[#ECFDF3] px-5 py-3.5 text-[13.5px] font-medium text-[#15803D]">{{ session('ok') }}</div>
        @endif
        @if($errors->any())
            <div class="mb-5 rounded-[14px] border border-[#FECACA] bg-[#FEF2F2] px-5 py-3.5 text-[13.5px] text-[#DC2626]">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <div id="premium-delete-notice" class="mb-4 hidden rounded-[14px] px-5 py-3.5 text-[13.5px]" role="status" aria-live="polite"></div>

        <div class="grid items-stretch gap-5 lg:grid-cols-[360px_minmax(0,1fr)]">
            {{-- LEFT THREAD INBOX --}}
            <aside x-data="{ query: '' }" class="flex flex-col rounded-[20px] bg-white p-4">
                <div class="grid grid-cols-2 gap-1.5">
                    <a href="{{ route('premium.conversations.index') }}" class="flex items-center justify-center gap-1.5 rounded-[12px] bg-[#EDF5F3] px-3 py-2.5 text-[13.5px] font-semibold text-[#0B6357]">
                        <span>Chat Premium</span>
                        <span id="premium-history-count" class="text-[12px] font-semibold text-[#0B6357]/80">{{ $conversations->count() }}</span>
                    </a>
                    <a href="{{ route('keluhan.index') }}" class="flex items-center justify-center rounded-[12px] px-3 py-2.5 text-[13.5px] font-medium text-[#425C57] transition hover:bg-[#F4F8F7] hover:text-[#0B6357]">
                        Keluhan Reguler
                    </a>
                </div>

                <div class="mt-3.5">
                    <input
                        type="search"
                        x-model.trim="query"
                        placeholder="Cari dokter atau topik..."
                        class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-3.5 py-2.5 text-[13.5px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                    >
                </div>

                <div class="mt-3.5 max-h-[340px] flex-1 space-y-1.5 overflow-y-auto lg:max-h-[560px]">
                    @if($draftDoctor)
                        <a href="{{ route('premium.conversations.start', $draftDoctor) }}" class="block rounded-[14px] p-3.5 transition {{ ($showDraft ?? false) ? 'bg-[#EDF5F3]' : 'hover:bg-[#F4F8F7]' }}">
                            <div class="flex items-center gap-3">
                                <div class="flex h-[42px] w-[42px] shrink-0 items-center justify-center rounded-full bg-[#0B6357] text-[13px] font-bold text-white">{{ $makeInitials($draftDoctor->name) }}</div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-[14px] font-bold text-[#0F2623]">Percakapan baru</p>
                                    <p class="truncate text-[12.5px] text-[#0B6357]">{{ $draftDoctor->name }}</p>
                                </div>
                                @if(!($showDraft ?? false))
                                    <svg class="h-4 w-4 shrink-0 text-[#0B6357]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
                                @endif
                            </div>
                        </a>
                    @endif

                    @forelse($conversations as $item)
                        @php
                            $isSelected = !($showDraft ?? false) && $conversation?->id === $item->id;
                            $lastMessage = $item->pesanPremium->last();
                            $unread = $item->pesanPremium->where('sender_id', '!=', $user->id)->whereNull('dibaca_at')->count();
                            $lastActivity = $lastMessage?->created_at ?? $item->created_at;
                            $timeText = $lastActivity->isToday()
                                ? $lastActivity->format('H:i')
                                : ($lastActivity->isYesterday() ? 'Kemarin' : $lastActivity->format('d M'));
                            $avatarTone = $isSelected
                                ? 'bg-[#0B6357] text-white'
                                : (in_array($item->premium_status, ['requested', 'paused'], true) ? 'bg-[#FFF7E6] text-[#92400E]' : 'bg-[#EDF5F3] text-[#0B6357]');
                            $searchKey = mb_strtolower(($item->doctor->name ?? 'Dokter') . ' ' . ($item->doctor?->specialty ?: 'Dokter Umum') . ' ' . $item->judul);
                        @endphp
                        <div
                            class="relative border-b border-[#DCE8E5]/60 pb-1.5 last:border-b-0 last:pb-0"
                            data-premium-history-item
                            data-selected="{{ $isSelected ? 'true' : 'false' }}"
                            data-search="{{ $searchKey }}"
                            x-show="!query || $el.dataset.search.includes(query.toLowerCase())"
                        >
                            <a href="{{ route('premium.conversations.show', array_filter(['keluhan' => $item->id, 'draft_doctor' => $draftDoctor?->id])) }}" class="block rounded-[14px] p-3.5 transition {{ $isSelected ? 'bg-[#EDF5F3]' : 'bg-white hover:bg-[#F4F8F7]' }}">
                                <div class="flex items-start gap-3">
                                    <div class="flex h-[42px] w-[42px] shrink-0 items-center justify-center rounded-full text-[13px] font-bold {{ $avatarTone }}">
                                        {{ $makeInitials($item->doctor->name ?? 'Dokter') }}
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex items-center justify-between gap-2">
                                            <p class="truncate text-[14px] font-bold text-[#0F2623]">{{ $item->doctor->name ?? 'Dokter' }}</p>
                                            <div class="flex shrink-0 items-center gap-1.5">
                                                @if($unread)
                                                    <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-[#0B6357] px-1.5 text-[10px] font-bold text-white">{{ $unread }}</span>
                                                @endif
                                                <span class="text-[11.5px] text-[#6E8580]">{{ $timeText }}</span>
                                            </div>
                                        </div>
                                        <p class="mt-0.5 truncate text-[12.5px] text-[#425C57]">{{ $item->doctor?->specialty ?: 'Dokter Umum' }} · {{ $item->judul }}</p>
                                        <div class="mt-2 flex items-center justify-between gap-2 pr-8">
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $statusClasses[$item->premium_status] ?? 'bg-[#F1F5F4] text-[#6E8580]' }}">
                                                {{ $statusLabels[$item->premium_status] ?? ucfirst($item->premium_status) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                            <form method="POST" action="{{ route('premium.conversations.destroy', $item) }}" data-premium-delete-form class="absolute bottom-3.5 right-3">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="Hapus riwayat {{ $item->judul }}" title="Hapus riwayat" class="flex h-7 w-7 items-center justify-center rounded-lg text-[#6E8580] transition hover:bg-[#FEF2F2] hover:text-[#DC2626] focus:outline-none focus:ring-2 focus:ring-[#DC2626]/30">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 13h12l1-13M9 7V4h6v3"/></svg>
                                </button>
                            </form>
                        </div>
                    @empty
                        @if(!$draftDoctor)
                            <div class="px-3 py-10 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#EDF5F3] text-[#0B6357]">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a10.8 10.8 0 0 1-4-.75L3 20l1.3-3.5A7.35 7.35 0 0 1 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8Z"/></svg>
                                </div>
                                <p class="mt-3 text-[14px] font-semibold text-[#0F2623]">Belum ada percakapan</p>
                                <p class="mt-1 text-[12.5px] leading-5 text-[#6E8580]">Pilih dokter untuk memulai konsultasi Premium.</p>
                            </div>
                        @endif
                    @endforelse
                </div>
            </aside>

            {{-- RIGHT ACTIVE CHAT ROOM --}}
            <section id="premium-conversation-panel" class="flex min-h-[680px] min-w-0 flex-col overflow-hidden rounded-[20px] bg-white">
                @if(($showDraft ?? false) && $draftDoctor)
                    <header class="flex flex-wrap items-center justify-between gap-4 border-b border-[#DCE8E5] px-6 py-4">
                        <div class="flex items-center gap-3.5">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#0B6357] text-[14px] font-bold text-white">{{ $makeInitials($draftDoctor->name) }}</div>
                            <div>
                                <h2 class="text-[16px] font-bold text-[#0F2623]">{{ $draftDoctor->name }}</h2>
                                <p class="text-[13px] font-medium text-[#0B6357]">Terverifikasi · {{ $draftDoctor->specialty ?: 'Dokter Umum' }}</p>
                            </div>
                        </div>
                        <span class="rounded-full bg-[#EDF5F3] px-3 py-1 text-[12px] font-semibold text-[#0B6357]">Percakapan Baru</span>
                    </header>

                    <form
                        x-data="{ fileName: '' }"
                        method="POST"
                        action="{{ route('keluhan.premium.store', $draftDoctor) }}"
                        enctype="multipart/form-data"
                        data-keluhan-confirm-form
                        data-confirm-title="Yakin ingin mengirim keluhan?"
                        data-confirm-desc="Topik dan pesan pertama ini akan langsung dikirim sebagai permintaan konsultasi ke {{ $draftDoctor->name }}."
                        data-confirm-button="Ya, Kirim"
                        data-loading-title="Sedang mengirim keluhan..."
                        data-loading-desc="Mohon tunggu sebentar, permintaan konsultasi Anda sedang diteruskan ke dokter."
                        data-success-title="Keluhan Berhasil Dikirim"
                        data-success-desc="Permintaan konsultasi telah diterima. Klik tombol di bawah untuk membuka ruang percakapan."
                        data-done-label="Buka Percakapan"
                        class="flex min-h-0 flex-1 flex-col"
                    >
                        @csrf
                        <div class="flex flex-1 flex-col justify-between gap-6 overflow-y-auto px-6 py-6">
                            <div class="mx-auto max-w-md rounded-full bg-[#F4F8F7] px-4 py-1.5 text-center text-[12px] text-[#6E8580]">
                                Dokter akan menerima topik dan pesan pertama Anda sebagai permintaan konsultasi.
                            </div>

                            <div class="max-w-xl rounded-[16px] bg-[#F4F8F7] p-5">
                                <label for="judul" class="block text-[12.5px] font-bold text-[#0B6357]">Topik percakapan</label>
                                <input
                                    id="judul"
                                    name="judul"
                                    value="{{ old('judul') }}"
                                    maxlength="150"
                                    required
                                    placeholder="Contoh: Nyeri kepala berulang"
                                    class="mt-2 w-full rounded-[12px] border border-[#DCE8E5] bg-white px-4 py-2.5 text-[14px] text-[#0F2623] placeholder-[#6E8580] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357]"
                                >
                                <p class="mt-2 text-[12px] text-[#6E8580]">Topik membantu dokter memahami konteks percakapan sejak awal.</p>
                            </div>
                        </div>

                        <div class="border-t border-[#DCE8E5] bg-white px-5 py-4">
                            <div x-show="fileName" x-cloak class="mb-2.5 flex items-center justify-between rounded-[10px] bg-[#EDF5F3] px-3.5 py-2 text-[12.5px] text-[#0B6357]">
                                <span class="truncate font-medium" x-text="fileName"></span>
                                <button type="button" @click="fileName = ''; $refs.firstImage.value = ''" class="ml-3 font-semibold text-[#DC2626] hover:underline">Hapus</button>
                            </div>
                            <div class="flex items-end gap-2.5">
                                <label class="inline-flex h-[44px] shrink-0 cursor-pointer items-center justify-center rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 text-[13.5px] font-semibold text-[#425C57] transition hover:bg-[#EDF5F3] hover:text-[#0B6357]" title="Lampirkan gambar maksimal 5 MB">
                                    <span>+ Foto</span>
                                    <input x-ref="firstImage" @change="fileName = $event.target.files[0]?.name || ''" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="sr-only">
                                </label>
                                <textarea
                                    id="pesan"
                                    name="pesan"
                                    rows="1"
                                    maxlength="5000"
                                    required
                                    @keydown.enter.exact.prevent="$el.form.requestSubmit()"
                                    placeholder="Tulis pesan pertama untuk dokter..."
                                    class="max-h-32 min-h-[44px] flex-1 resize-none rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                                >{{ old('pesan') }}</textarea>
                                <button type="submit" class="inline-flex h-[44px] shrink-0 items-center justify-center rounded-[12px] bg-[#0B6357] px-6 text-[14px] font-semibold text-white transition hover:bg-[#09544A]">
                                    Kirim
                                </button>
                            </div>
                            <div class="mt-2 flex items-center justify-between px-1 text-[11px] text-[#6E8580]">
                                <span>Enter untuk kirim · Shift+Enter untuk baris baru</span>
                                <span>Gambar maks. 5 MB</span>
                            </div>
                        </div>
                    </form>
                @elseif($conversation)
                    <header class="flex flex-wrap items-center justify-between gap-4 border-b border-[#DCE8E5] px-6 py-4">
                        <div class="flex items-center gap-3.5 min-w-0">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#0B6357] text-[14px] font-bold text-white">
                                {{ $makeInitials($conversation->doctor->name ?? 'Dokter') }}
                            </div>
                            <div class="min-w-0">
                                <h2 class="truncate text-[16px] font-bold text-[#0F2623]">{{ $conversation->doctor->name ?? 'Dokter' }}</h2>
                                <p class="truncate text-[13px] font-medium text-[#0B6357]">
                                    Terverifikasi · {{ $conversation->doctor?->specialty ?: 'Dokter Umum' }}
                                    <span class="font-normal text-[#6E8580]"> · {{ $conversation->judul }}</span>
                                </p>
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-3">
                            @if($conversation->premium_status === 'active')
                                <form method="POST" action="{{ route('keluhan.premium.close', $conversation) }}" onsubmit="return confirm('Selesaikan konsultasi ini? Riwayat pesan tetap tersimpan.');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-[13.5px] font-semibold text-[#DC2626] transition hover:text-[#B91C1C]">
                                        Tutup Sesi
                                    </button>
                                </form>
                            @else
                                <span class="rounded-full px-3 py-1 text-[12px] font-semibold {{ $statusClasses[$conversation->premium_status] ?? 'bg-[#F1F5F4] text-[#6E8580]' }}">
                                    {{ $statusLabels[$conversation->premium_status] ?? ucfirst($conversation->premium_status) }}
                                </span>
                            @endif
                        </div>
                    </header>

                    @php
                        $sortedMessages = $conversation->pesanPremium->sortBy('created_at')->values();
                        $lastDateKey = null;
                    @endphp
                    <div x-data x-init="$nextTick(() => { $refs.messages.scrollTop = $refs.messages.scrollHeight })" x-ref="messages" class="flex-1 space-y-5 overflow-y-auto bg-white px-6 py-6">
                        @if($sortedMessages->isEmpty())
                            <div class="mx-auto max-w-md rounded-full bg-[#F4F8F7] px-4 py-1.5 text-center text-[12px] text-[#6E8580]">
                                Percakapan privat ini hanya dapat diakses oleh Anda dan dokter.
                            </div>
                        @endif

                        @foreach($sortedMessages as $message)
                            @php
                                $mine = $message->sender_id === $user->id;
                                $dateKey = $message->created_at->format('Y-m-d');
                                $dateLabel = $message->created_at->isToday()
                                    ? 'Hari ini'
                                    : ($message->created_at->isYesterday() ? 'Kemarin' : $message->created_at->translatedFormat('d M Y'));
                            @endphp

                            @if($dateKey !== $lastDateKey)
                                @php $lastDateKey = $dateKey; @endphp
                                <div class="flex justify-center">
                                    <span class="rounded-full bg-[#F4F8F7] px-3.5 py-1 text-[11.5px] font-medium text-[#6E8580]">{{ $dateLabel }}</span>
                                </div>
                            @endif

                            <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                                <div class="max-w-[85%] sm:max-w-[68%]">
                                    <div class="rounded-[16px] p-4 {{ $mine ? 'rounded-tr-[4px] bg-[#0B6357] text-white' : 'rounded-tl-[4px] bg-[#EDF5F3] text-[#0F2623]' }}">
                                        @if(!$mine)
                                            <p class="mb-1.5 text-[12.5px] font-bold text-[#0B6357]">{{ $message->sender->name ?? 'Dokter' }}</p>
                                        @endif

                                        @if($message->gambar)
                                            <a href="{{ route('keluhan.premium.attachment', [$conversation, $message]) }}" target="_blank" class="mb-2.5 block overflow-hidden rounded-[12px] {{ $mine ? 'bg-[#09544A] p-2.5' : 'bg-white p-2.5' }}">
                                                <div class="flex items-center gap-3">
                                                    <img src="{{ route('keluhan.premium.attachment', [$conversation, $message]) }}" alt="Lampiran percakapan" loading="lazy" class="h-14 w-14 shrink-0 rounded-[8px] object-cover">
                                                    <div class="min-w-0">
                                                        <p class="truncate text-[13px] font-semibold {{ $mine ? 'text-white' : 'text-[#0F2623]' }}">Lampiran: {{ basename($message->gambar) }}</p>
                                                        <p class="mt-0.5 text-[11.5px] {{ $mine ? 'text-white/75' : 'text-[#6E8580]' }}">Foto · Terenkripsi · Klik untuk lihat</p>
                                                    </div>
                                                </div>
                                            </a>
                                        @endif

                                        @if($message->pesan)
                                            <p class="whitespace-pre-line text-[14px] leading-[1.6] {{ $mine ? 'text-white' : 'text-[#0F2623]' }}">{{ $message->pesan }}</p>
                                        @endif
                                    </div>
                                    <p class="mt-1.5 text-[11.5px] text-[#6E8580] {{ $mine ? 'text-right' : 'text-left' }}">
                                        {{ $message->created_at->format('H:i') }}@if($mine && $message->dibaca_at) · Dibaca @endif
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($user->hasActivePremium() && in_array($conversation->premium_status, ['requested', 'active'], true))
                        <form x-data="{ fileName: '' }" method="POST" action="{{ route('keluhan.premium.message', $conversation) }}" enctype="multipart/form-data" class="border-t border-[#DCE8E5] bg-white px-5 py-4">
                            @csrf
                            @if($conversation->premium_status === 'requested')
                                <div class="mb-3 rounded-[10px] bg-[#FFF7E6] px-3.5 py-2 text-center text-[12.5px] text-[#92400E]">
                                    <strong>Menunggu dokter menerima konsultasi.</strong> Anda tetap dapat mengirim informasi tambahan.
                                </div>
                            @endif
                            <div x-show="fileName" x-cloak class="mb-2.5 flex items-center justify-between rounded-[10px] bg-[#EDF5F3] px-3.5 py-2 text-[12.5px] text-[#0B6357]">
                                <span class="truncate font-medium" x-text="fileName"></span>
                                <button type="button" @click="fileName = ''; $refs.chatImage.value = ''" class="ml-3 font-semibold text-[#DC2626] hover:underline">Hapus</button>
                            </div>
                            <div class="flex items-end gap-2.5">
                                <label class="inline-flex h-[44px] shrink-0 cursor-pointer items-center justify-center rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 text-[13.5px] font-semibold text-[#425C57] transition hover:bg-[#EDF5F3] hover:text-[#0B6357]" title="Lampirkan gambar maksimal 5 MB">
                                    <span>+ Foto</span>
                                    <input x-ref="chatImage" @change="fileName = $event.target.files[0]?.name || ''" type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="sr-only">
                                </label>
                                <textarea
                                    name="pesan"
                                    rows="1"
                                    maxlength="5000"
                                    @keydown.enter.exact.prevent="$el.form.requestSubmit()"
                                    placeholder="Tulis pesan untuk dokter..."
                                    class="max-h-32 min-h-[44px] flex-1 resize-none rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                                ></textarea>
                                <button type="submit" class="inline-flex h-[44px] shrink-0 items-center justify-center rounded-[12px] bg-[#0B6357] px-6 text-[14px] font-semibold text-white transition hover:bg-[#09544A]">
                                    Kirim
                                </button>
                            </div>
                        </form>
                    @elseif($conversation->premium_status === 'paused' || ! $user->hasActivePremium())
                        <div class="border-t border-[#FDE68A] bg-[#FFF7E6] px-6 py-4">
                            <div class="flex flex-col gap-3 text-center sm:flex-row sm:items-center sm:justify-between sm:text-left">
                                <div>
                                    <p class="text-[14px] font-bold text-[#92400E]">Percakapan dijeda</p>
                                    <p class="mt-0.5 text-[12.5px] text-[#92400E]/90">Riwayat tetap dapat dibaca, tetapi pesan baru hanya bisa dikirim setelah akun Premium diaktifkan kembali.</p>
                                </div>
                                <a href="{{ route('premium.register') }}" class="inline-flex shrink-0 items-center justify-center rounded-[10px] bg-[#0B6357] px-4 py-2.5 text-[13.5px] font-semibold text-white transition hover:bg-[#09544A]">Aktifkan Premium</a>
                            </div>
                        </div>
                    @else
                        <div class="border-t border-[#DCE8E5] bg-[#F4F8F7] px-6 py-4 text-center text-[13.5px] text-[#425C57]">
                            Percakapan ini telah {{ $conversation->premium_status === 'rejected' ? 'ditolak' : 'selesai' }} dan sekarang hanya dapat dibaca.
                        </div>
                    @endif
                @else
                    <div class="flex flex-1 items-center justify-center p-8 text-center">
                        <div class="max-w-sm">
                            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-[#EDF5F3] text-[#0B6357]">
                                <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a10.8 10.8 0 0 1-4-.75L3 20l1.3-3.5A7.35 7.35 0 0 1 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8Z"/></svg>
                            </div>
                            <h2 class="mt-4 text-[20px] font-bold text-[#0F2623]">Mulai percakapan pertama</h2>
                            <p class="mt-2 text-[13.5px] leading-6 text-[#425C57]">Pilih dokter terverifikasi dan ceritakan keluhan Anda melalui ruang konsultasi Premium.</p>
                            <a href="{{ route('doctors.index') }}" class="mt-5 inline-flex items-center justify-center rounded-[12px] bg-[#0B6357] px-5 py-2.5 text-[14px] font-semibold text-white transition hover:bg-[#09544A]">Pilih dokter</a>
                        </div>
                    </div>
                @endif
            </section>
        </div>
    </div>
</main>

<x-ai-orb />

<script>
(() => {
    const notice = document.getElementById('premium-delete-notice');
    document.querySelectorAll('[data-premium-delete-form]').forEach((form) => form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!window.confirm('Hapus riwayat konsultasi ini? Pesan dan lampiran dalam riwayat ini juga akan dihapus.')) return;
        const card = form.closest('[data-premium-history-item]');
        const wasSelected = card.dataset.selected === 'true';
        const button = form.querySelector('button');
        button.disabled = true;
        try {
            const response = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Riwayat gagal dihapus. Silakan coba lagi.');
            const list = card.parentElement;
            card.remove();
            const remaining = document.querySelectorAll('[data-premium-history-item]').length;
            const countEl = document.getElementById('premium-history-count');
            if (countEl) countEl.textContent = remaining;
            if (!remaining) {
                const empty = document.createElement('div');
                empty.className = 'px-3 py-10 text-center text-[13.5px] text-[#6E8580]';
                empty.textContent = 'Belum ada percakapan. Pilih dokter untuk memulai konsultasi Premium.';
                list.append(empty);
            }
            if (wasSelected) document.getElementById('premium-conversation-panel').innerHTML = '<div class="flex flex-1 items-center justify-center p-8 text-center"><div><h2 class="text-[20px] font-bold text-[#0F2623]">Riwayat dihapus</h2><p class="mt-2 text-[13.5px] text-[#6E8580]">Pilih percakapan lain untuk melihat riwayatnya.</p></div></div>';
            notice.textContent = result.message || 'Riwayat konsultasi berhasil dihapus.';
            notice.className = 'mb-4 rounded-[14px] border border-[#DCE8E5] bg-[#ECFDF3] px-5 py-3.5 text-[13.5px] font-medium text-[#15803D]';
        } catch (error) {
            notice.textContent = error.message;
            notice.className = 'mb-4 rounded-[14px] border border-[#FECACA] bg-[#FEF2F2] px-5 py-3.5 text-[13.5px] font-medium text-[#DC2626]';
        } finally { button.disabled = false; }
    }));
})();
</script>
</body>
</html>
