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
        'closed' => 'bg-[#F4F8F7] text-[#425C57]',
        'rejected' => 'bg-[#FEF2F2] text-[#DC2626]',
    ];
    $waitingCount = $premiumKeluhans->where('premium_status', 'requested')->count();
    $activeCount = $premiumKeluhans->where('premium_status', 'active')->count();
    $doneCount = $premiumKeluhans->whereIn('premium_status', ['closed', 'paused', 'rejected'])->count();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Layanan Premium &amp; Konsultasi · Helavio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important;}</style>
</head>
<body class="min-h-screen bg-[#F4F8F7] font-sans antialiased text-[#0F2623] flex flex-col">

    <x-public-navbar :show-search="false" />

    <main class="flex-1 w-full max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0 py-8">
        {{-- Page Title --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between mb-6">
            <div>
                <h1 class="text-[26px] sm:text-[28px] font-bold tracking-tight text-[#0F2623]">
                    Layanan Premium &amp; Konsultasi
                </h1>
                <p class="mt-1 text-[14px] text-[#6E8580]">
                    Tangani sesi chat pasien Helavio Plus dan keluhan medis secara langsung.
                </p>
            </div>
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center rounded-full bg-white px-3.5 py-1.5 text-[12.5px] font-semibold text-[#425C57]">
                    Total Pasien: <span id="premium-history-count" class="ml-1 text-[#0B6357]">{{ $premiumKeluhans->count() }}</span>
                </span>
                <a href="{{ route('dokter.keluhan') }}"
                   class="inline-flex items-center justify-center rounded-[10px] bg-white px-4 py-2 text-[13px] font-semibold text-[#0B6357] hover:bg-[#EDF5F3] transition">
                    Keluhan Reguler
                </a>
            </div>
        </div>

        @if (session('ok'))
            <div class="mb-5 rounded-[14px] bg-[#ECFDF3] px-5 py-3.5 text-[13.5px] font-medium text-[#15803D]">
                {{ session('ok') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-[14px] bg-[#FEF2F2] px-5 py-3.5 text-[13.5px] text-[#DC2626]">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div id="premium-delete-notice" class="mb-5 hidden rounded-[14px] px-5 py-3.5 text-[13.5px]" role="status" aria-live="polite"></div>

        {{-- Split-Pane Consultation Workspace --}}
        <div x-data="{ filter: 'all' }" class="grid grid-cols-1 lg:grid-cols-[330px_minmax(0,1fr)] gap-5 items-stretch">
            {{-- Left Patient Queue Pane --}}
            <aside class="rounded-[20px] bg-white p-4 flex flex-col min-h-[640px]">
                {{-- Segmented Filter Tabs --}}
                <div class="grid grid-cols-3 gap-1 rounded-[12px] bg-[#F4F8F7] p-1 text-[12px] font-semibold">
                    <button type="button"
                            @click="filter = filter === 'requested' ? 'all' : 'requested'"
                            :class="filter === 'requested' ? 'bg-white text-[#0F2623]' : 'text-[#6E8580] hover:text-[#0F2623]'"
                            class="rounded-[9px] px-2 py-2 transition text-center">
                        Menunggu ({{ $waitingCount }})
                    </button>
                    <button type="button"
                            @click="filter = filter === 'active' ? 'all' : 'active'"
                            :class="filter === 'active' ? 'bg-white text-[#0F2623]' : 'text-[#6E8580] hover:text-[#0F2623]'"
                            class="rounded-[9px] px-2 py-2 transition text-center">
                        Aktif ({{ $activeCount }})
                    </button>
                    <button type="button"
                            @click="filter = filter === 'done' ? 'all' : 'done'"
                            :class="filter === 'done' ? 'bg-white text-[#0F2623]' : 'text-[#6E8580] hover:text-[#0F2623]'"
                            class="rounded-[9px] px-2 py-2 transition text-center">
                        Selesai ({{ $doneCount }})
                    </button>
                </div>

                {{-- Queue List --}}
                <div class="mt-4 flex-1 max-h-[320px] lg:max-h-[580px] overflow-y-auto space-y-1.5">
                    @forelse ($premiumKeluhans as $item)
                        @php
                            $isSelected = $selectedPremium?->id === $item->id;
                            $initials = collect(explode(' ', $item->user->name ?? 'Pasien'))
                                ->filter()
                                ->take(2)
                                ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                                ->implode('');
                            $avatarBg = match ($item->premium_status) {
                                'active' => $isSelected ? 'bg-[#0B6357]' : 'bg-[#425C57]',
                                'requested' => 'bg-[#D97706]',
                                default => 'bg-[#6E8580]',
                            };
                            $filterGroup = in_array($item->premium_status, ['closed', 'paused', 'rejected'], true)
                                ? 'done'
                                : $item->premium_status;
                        @endphp
                        <div class="relative border-b border-[#DCE8E5] last:border-b-0 pb-1.5 last:pb-0"
                             data-premium-history-item
                             data-selected="{{ $isSelected ? 'true' : 'false' }}"
                             x-show="filter === 'all' || filter === '{{ $filterGroup }}'">
                            <a href="{{ route('dokter.premium.show', $item) }}"
                               class="flex items-start gap-3 rounded-[14px] p-3 pr-10 transition {{ $isSelected ? 'bg-[#EDF5F3]' : 'hover:bg-[#F4F8F7]' }}">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full {{ $avatarBg }} text-[12px] font-bold text-white">
                                    {{ $initials }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="truncate text-[13.5px] font-bold text-[#0F2623]">
                                            {{ $item->user->name ?? 'Pasien' }}@if($item->user?->age) &middot; {{ $item->user->age }} th @endif
                                        </p>
                                        <span class="shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $statusClasses[$item->premium_status] ?? 'bg-[#F4F8F7] text-[#425C57]' }}">
                                            {{ $statusLabels[$item->premium_status] ?? ucfirst($item->premium_status) }}
                                        </span>
                                    </div>
                                    <p class="mt-1 truncate text-[12px] text-[#6E8580]">
                                        {{ $item->judul }} &middot; {{ $item->updated_at?->diffForHumans(short: true) }}
                                    </p>
                                </div>
                            </a>
                            <form method="POST"
                                  action="{{ route('dokter.premium.destroy', $item) }}"
                                  data-premium-delete-form
                                  class="absolute right-2 bottom-3">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        aria-label="Hapus riwayat {{ $item->judul }}"
                                        title="Hapus riwayat"
                                        class="flex h-7 w-7 items-center justify-center rounded-lg text-[#6E8580] transition hover:bg-[#FEF2F2] hover:text-[#DC2626]">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6m4-6v6M5 7l1 13h12l1-13M9 7V4h6v3" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="px-3 py-12 text-center text-[13.5px] text-[#6E8580]">
                            Belum ada pasien premium.
                        </div>
                    @endforelse
                </div>
            </aside>

            {{-- Right Active Consultation Room --}}
            <section id="premium-conversation-panel" class="rounded-[20px] bg-white flex flex-col min-h-[640px] min-w-0 overflow-hidden">
                @if ($selectedPremium)
                    @php
                        $selectedInitials = collect(explode(' ', $selectedPremium->user->name ?? 'Pasien'))
                            ->filter()
                            ->take(2)
                            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
                            ->implode('');
                    @endphp
                    {{-- Room Header --}}
                    <header class="flex flex-col gap-4 border-b border-[#DCE8E5] px-6 py-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#0B6357] text-[12.5px] font-bold text-white">
                                {{ $selectedInitials }}
                            </div>
                            <div class="min-w-0">
                                <h2 class="truncate text-[15px] font-bold text-[#0F2623]">
                                    {{ $selectedPremium->user->name ?? 'Pasien' }}@if($selectedPremium->user?->age) &middot; {{ $selectedPremium->user->age }} th @endif &middot; Helavio Plus
                                </h2>
                                <p class="mt-0.5 truncate text-[12.5px] text-[#6E8580]">
                                    Keluhan: {{ $selectedPremium->judul }}@if($selectedPremium->premium_started_at) &middot; Mulai {{ $selectedPremium->premium_started_at->timezone(config('app.timezone'))->format('H:i') }} WIB @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 shrink-0">
                            <span class="rounded-full px-3 py-1 text-[12px] font-semibold {{ $statusClasses[$selectedPremium->premium_status] ?? 'bg-[#F4F8F7] text-[#425C57]' }}">
                                {{ $selectedPremium->premium_status === 'active' ? 'Sesi Aktif' : ($statusLabels[$selectedPremium->premium_status] ?? ucfirst($selectedPremium->premium_status)) }}
                            </span>

                            @if ($selectedPremium->premium_status === 'requested')
                                <form method="POST" action="{{ route('dokter.keluhan-premium.accept', $selectedPremium) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="rounded-[10px] bg-[#0B6357] px-4 py-1.5 text-[12.5px] font-semibold text-white hover:bg-[#09544A] transition">
                                        Terima
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('dokter.keluhan-premium.reject', $selectedPremium) }}"
                                      onsubmit="return confirm('Tolak permintaan konsultasi ini?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="rounded-[10px] bg-[#FEF2F2] px-4 py-1.5 text-[12.5px] font-semibold text-[#DC2626] hover:bg-[#FEE2E2] transition">
                                        Tolak
                                    </button>
                                </form>
                            @elseif ($selectedPremium->premium_status === 'active' && $selectedPremium->user?->hasActivePremium())
                                <form method="POST" action="{{ route('keluhan.premium.close', $selectedPremium) }}"
                                      onsubmit="return confirm('Selesaikan sesi konsultasi ini?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="rounded-[10px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-1.5 text-[12.5px] font-semibold text-[#0F2623] hover:border-[#0B6357] hover:text-[#0B6357] transition">
                                        Selesaikan Sesi
                                    </button>
                                </form>
                            @endif
                        </div>
                    </header>

                    {{-- Messages Stream --}}
                    <div x-data x-init="$nextTick(() => { $refs.messages.scrollTop = $refs.messages.scrollHeight })"
                         x-ref="messages"
                         class="flex-1 space-y-5 overflow-y-auto p-6 bg-white max-h-[500px]">
                        @foreach ($selectedPremium->pesanPremium->sortBy('created_at') as $message)
                            @php $mine = $message->sender_id === auth()->id(); @endphp
                            <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                                <div class="max-w-[88%] sm:max-w-[70%] rounded-[16px] px-5 py-4 {{ $mine ? 'bg-[#0B6357] text-white' : 'bg-[#F4F8F7] text-[#0F2623]' }}">
                                    <p class="text-[11.5px] font-medium {{ $mine ? 'text-white/75' : 'text-[#6E8580]' }}">
                                        {{ $mine ? (auth()->user()->name ?? 'Dokter') : ($message->sender?->name ?? 'Pasien') }} &middot; {{ $message->created_at->timezone(config('app.timezone'))->format('H:i') }} WIB
                                    </p>
                                    @if ($message->pesan)
                                        <p class="mt-1.5 whitespace-pre-line text-[14px] leading-relaxed {{ $mine ? 'text-white' : 'text-[#0F2623]' }}">
                                            {{ $message->pesan }}
                                        </p>
                                    @endif
                                    @if ($message->gambar)
                                        <a href="{{ route('keluhan.premium.attachment', [$selectedPremium, $message]) }}"
                                           target="_blank"
                                           class="mt-3 block overflow-hidden rounded-[12px] bg-[#E8F1EE]">
                                            <img src="{{ route('keluhan.premium.attachment', [$selectedPremium, $message]) }}"
                                                 alt="Lampiran percakapan"
                                                 class="max-h-60 w-full object-cover">
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Reply Composer --}}
                    @if ($selectedPremium->premium_status === 'active' && $selectedPremium->user?->hasActivePremium())
                        <form x-data="{ fileName: '' }"
                              method="POST"
                              action="{{ route('keluhan.premium.message', $selectedPremium) }}"
                              enctype="multipart/form-data"
                              class="border-t border-[#DCE8E5] bg-white px-6 py-4">
                            @csrf
                            <div x-show="fileName" x-cloak class="mb-2.5 inline-flex items-center gap-2 rounded-full bg-[#EDF5F3] px-3 py-1 text-[12px] font-medium text-[#0B6357]">
                                <span x-text="fileName"></span>
                            </div>
                            <div class="flex items-end gap-2.5">
                                <label class="flex h-[44px] w-[44px] shrink-0 cursor-pointer items-center justify-center rounded-[10px] border border-[#DCE8E5] bg-[#F4F8F7] text-[#425C57] hover:border-[#0B6357] hover:text-[#0B6357] transition"
                                       title="Lampirkan gambar (maks. 5 MB)">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.172 7 8 14.172a2.828 2.828 0 1 0 4 4L20 10a5.657 5.657 0 0 0-8-8L4 10a8.485 8.485 0 0 0 12 12l6-6" />
                                    </svg>
                                    <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" class="sr-only" @change="fileName = $event.target.files[0]?.name || ''">
                                </label>
                                <textarea name="pesan"
                                          rows="1"
                                          maxlength="5000"
                                          @keydown.enter.exact.prevent="$el.form.requestSubmit()"
                                          placeholder="Tulis saran klinis atau pertanyaan lanjutan untuk {{ $selectedPremium->user->name ?? 'pasien' }}..."
                                          class="min-h-[44px] max-h-32 flex-1 resize-none rounded-[10px] border border-[#DCE8E5] bg-white px-4 py-2.5 text-[13.5px] text-[#0F2623] placeholder-[#6E8580] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357] focus:outline-none"></textarea>
                                <button type="submit"
                                        class="h-[44px] shrink-0 rounded-[10px] bg-[#0B6357] px-5 text-[13.5px] font-semibold text-white hover:bg-[#09544A] transition">
                                    Kirim Pesan
                                </button>
                            </div>
                        </form>
                    @elseif ($selectedPremium->premium_status === 'requested')
                        <div class="border-t border-[#DCE8E5] bg-[#FFF7E6] px-6 py-4 text-center text-[13.5px] font-medium text-[#92400E]">
                            Terima permintaan terlebih dahulu untuk mulai membalas pesan pasien.
                        </div>
                    @else
                        <div class="border-t border-[#DCE8E5] bg-[#F4F8F7] px-6 py-4 text-center text-[13.5px] text-[#6E8580]">
                            Percakapan ini sudah tidak aktif dan hanya dapat dibaca.
                        </div>
                    @endif
                @else
                    <div class="flex flex-1 items-center justify-center p-10 text-center">
                        <div class="max-w-sm">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-[16px] bg-[#EDF5F3] text-[#0B6357]">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a10.8 10.8 0 0 1-4-.75L3 20l1.3-3.5A7.35 7.35 0 0 1 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8Z" />
                                </svg>
                            </div>
                            <h2 class="mt-4 text-[18px] font-bold text-[#0F2623]">Pilih Pasien Premium</h2>
                            <p class="mt-1.5 text-[13.5px] leading-relaxed text-[#6E8580]">
                                Pilih pasien pada daftar di sebelah kiri untuk membuka ruang konsultasi dan membalas pesan.
                            </p>
                        </div>
                    </div>
                @endif
            </section>
        </div>
    </main>

    <script>
    (() => {
        const notice = document.getElementById('premium-delete-notice');
        document.querySelectorAll('[data-premium-delete-form]').forEach(form => form.addEventListener('submit', async event => {
            event.preventDefault();
            if (!confirm('Hapus riwayat konsultasi ini? Pesan dan lampiran dalam riwayat ini juga akan dihapus.')) return;
            const card = form.closest('[data-premium-history-item]');
            const selected = card.dataset.selected === 'true';
            const button = form.querySelector('button');
            button.disabled = true;
            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin'
                });
                const result = await response.json();
                if (!response.ok) throw new Error(result.message || 'Riwayat gagal dihapus. Silakan coba lagi.');
                const list = card.parentElement;
                card.remove();
                const remaining = document.querySelectorAll('[data-premium-history-item]').length;
                const countEl = document.getElementById('premium-history-count');
                if (countEl) countEl.textContent = remaining;
                if (!remaining) {
                    const empty = document.createElement('div');
                    empty.className = 'px-3 py-12 text-center text-[13.5px] text-[#6E8580]';
                    empty.textContent = 'Belum ada pasien premium.';
                    list.append(empty);
                }
                if (selected) {
                    document.getElementById('premium-conversation-panel').innerHTML = '<div class="flex flex-1 items-center justify-center p-10 text-center"><div><h2 class="text-[18px] font-bold text-[#0F2623]">Riwayat dihapus</h2><p class="mt-1.5 text-[13.5px] text-[#6E8580]">Pilih percakapan lain untuk melihat riwayatnya.</p></div></div>';
                }
                notice.textContent = result.message || 'Riwayat konsultasi berhasil dihapus.';
                notice.className = 'mb-5 rounded-[14px] bg-[#ECFDF3] px-5 py-3.5 text-[13.5px] font-medium text-[#15803D]';
            } catch (error) {
                notice.textContent = error.message;
                notice.className = 'mb-5 rounded-[14px] bg-[#FEF2F2] px-5 py-3.5 text-[13.5px] font-medium text-[#DC2626]';
            } finally {
                button.disabled = false;
            }
        }));
    })();
    </script>
</body>
</html>
