<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Alice AI · Helavio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
        .chat-scroll {
            scrollbar-width: thin;
            scrollbar-color: #DCE8E5 transparent;
        }
        .chat-scroll::-webkit-scrollbar {
            width: 6px;
        }
        .chat-scroll::-webkit-scrollbar-thumb {
            background-color: #DCE8E5;
            border-radius: 9999px;
        }
    </style>
</head>
<body class="bg-[#F4F8F7] text-[#0F2623] font-sans antialiased min-h-screen flex flex-col">

    <x-public-navbar />

    @php
        $user = auth()->user();
        $isDoctor = $user && $user->role === 'dokter';
        $doctorChatRoute = $isDoctor ? route('dokter.premium') : route('doctors.index');
        $keluhanRoute = $isDoctor ? route('dokter.keluhan') : route('keluhan.index');
        $hasMessages = $conversation?->messages->isNotEmpty() ?? false;
        $initialPrompt = request('prompt', '');
        $quickPrompts = [
            'Demam dua hari disertai pusing dan batuk kering',
            'Bantu baca hasil cek kolesterol dan gula darah',
            'Pertolongan awal saat maag kambuh malam hari',
        ];
        $resetRoute = \Illuminate\Support\Facades\Route::has('ai-assistant.reset')
            ? route('ai-assistant.reset')
            : null;
    @endphp

    <main data-aos-disabled class="flex-1 py-4 sm:py-6">
        <div class="max-w-[1120px] mx-auto px-3 sm:px-6 lg:px-0">
            <div class="grid grid-cols-1 lg:grid-cols-[260px_minmax(0,1fr)] gap-4 sm:gap-5 items-stretch">

                {{-- Left 260px Flat White Utility Panel --}}
                <aside class="min-w-0 rounded-[20px] bg-white p-5 flex flex-col justify-between lg:h-[calc(100dvh-120px)]">
                    <div>
                        {{-- Alice Identity --}}
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[#0B6357] flex items-center justify-center shrink-0">
                                <img src="{{ asset('images/figma/alice-face.svg') }}" alt="Alice" class="w-6 h-6 object-contain">
                            </div>
                            <div>
                                <p class="text-[15px] font-bold text-[#0F2623] leading-tight">Alice</p>
                                <p class="text-xs font-medium text-[#0B6357] mt-0.5">Asisten AI</p>
                            </div>
                        </div>

                        {{-- Primary Utility Buttons --}}
                        <div class="mt-5 space-y-2.5">
                            <button
                                type="button"
                                id="new-chat-btn"
                                class="w-full rounded-[10px] bg-[#0B6357] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#09544A] transition"
                            >
                                Percakapan Baru
                            </button>
                            <button
                                type="button"
                                id="reset-history-btn"
                                class="w-full rounded-[10px] bg-[#EDF5F3] px-4 py-2.5 text-sm font-semibold text-[#0B6357] hover:bg-[#DCECE8] transition"
                            >
                                Reset Riwayat
                            </button>
                        </div>

                        <div class="my-4 border-t border-[#DCE8E5]"></div>

                        {{-- Photo Upload Trigger Box --}}
                        <button
                            type="button"
                            id="upload-trigger-card"
                            class="w-full text-left rounded-[14px] bg-[#EDF5F3] p-4 hover:bg-[#E1F0EC] transition"
                        >
                            <p class="text-xs font-bold text-[#0F2623]">Kirim Foto Obat / Gejala</p>
                            <p class="mt-1 text-xs leading-relaxed text-[#425C57]">
                                Unggah foto ruam, label obat, atau hasil lab untuk dibantu Alice.
                            </p>
                        </button>

                        {{-- Quick Prompt Suggestions --}}
                        <div class="mt-5">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#6E8580]">
                                Contoh Pertanyaan
                            </p>
                            <div class="mt-2.5 space-y-2">
                                @foreach ($quickPrompts as $prompt)
                                    <button
                                        type="button"
                                        data-prompt="{{ $prompt }}"
                                        class="w-full text-left rounded-[12px] bg-[#F4F8F7] px-3.5 py-2.5 text-xs leading-relaxed text-[#425C57] hover:bg-[#EDF5F3] hover:text-[#0F2623] transition"
                                    >
                                        {{ $prompt }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Medical Disclaimer --}}
                    <p class="mt-6 pt-4 text-[11px] leading-relaxed text-[#6E8580]">
                        Alice membantu skrining awal, bukan pengganti diagnosis dokter.
                    </p>
                </aside>

                {{-- Right Flat White Chat Canvas --}}
                <section class="min-w-0 rounded-[20px] bg-white flex flex-col overflow-hidden min-h-[580px] lg:h-[calc(100dvh-120px)]">
                    {{-- Header --}}
                    <div class="border-b border-[#DCE8E5] px-5 sm:px-7 py-4 flex items-center gap-3">
                        <h1 class="text-sm sm:text-[15px] font-bold text-[#0F2623]">
                            Alice &middot; Asisten AI
                        </h1>
                    </div>

                    {{-- Scrollable Conversation Area --}}
                    <div id="conversation" class="chat-scroll flex-1 overflow-y-auto px-5 sm:px-7 py-6 flex flex-col" aria-live="polite">
                        {{-- Empty State (Matched with Helavio Mobile Welcome Screen) --}}
                        <div id="empty-state" class="my-auto mx-auto w-full max-w-[540px] py-4 {{ $hasMessages ? 'hidden' : '' }}">
                            <div class="w-[52px] h-[52px] rounded-full bg-[#0B6357] flex items-center justify-center">
                                <img src="{{ asset('images/figma/alice-face.svg') }}" alt="Alice" class="w-7 h-7 object-contain">
                            </div>

                            <h2 class="mt-4 text-[22px] font-extrabold tracking-tight text-[#0F2623]">
                                Ada keluhan apa hari ini?
                            </h2>
                            <p class="mt-1.5 text-[13.5px] leading-relaxed text-[#6E8580]">
                                Tulis gejala atau kirim foto obat, keluhan kulit, dan hasil lab. Riwayat tersimpan dan sinkron antara website dan aplikasi mobile Helavio.
                            </p>

                            {{-- Upload Photo Action Card --}}
                            <button type="button"
                                    data-upload-trigger
                                    class="mt-5 w-full flex items-center gap-3.5 rounded-[16px] bg-[#F4F8F7] hover:bg-[#EDF5F3] px-4 py-3.5 text-left transition">
                                <span class="w-10 h-10 rounded-[12px] bg-[#DCECE8] text-[#0B6357] flex items-center justify-center shrink-0">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.25A2.25 2.25 0 015.25 6h2.086a1.5 1.5 0 001.06-.44l.914-.914A1.5 1.5 0 0110.37 4.2h3.26a1.5 1.5 0 011.06.44l.914.914a1.5 1.5 0 001.06.44h2.086A2.25 2.25 0 0121 8.25v9.5A2.25 2.25 0 0118.75 20H5.25A2.25 2.25 0 013 17.75v-9.5z"/>
                                        <circle cx="12" cy="13" r="3.25"/>
                                    </svg>
                                </span>
                                <span class="flex-1 min-w-0">
                                    <span class="block text-[13.5px] font-bold text-[#0F2623]">Kirim foto obat atau hasil lab</span>
                                    <span class="block text-[12px] text-[#6E8580] mt-0.5">Ambil lewat kamera atau pilih dari galeri</span>
                                </span>
                                <svg class="w-4 h-4 text-[#6E8580] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>

                            {{-- Mobile-Synced Quick Prompts --}}
                            <p class="mt-5 text-[12.5px] font-semibold text-[#6E8580]">
                                Atau mulai dari pertanyaan cepat
                            </p>
                            <div class="mt-2.5 space-y-2">
                                @foreach ($quickPrompts as $prompt)
                                    <button type="button"
                                            data-prompt="{{ $prompt }}"
                                            data-auto-submit="true"
                                            class="w-full rounded-[12px] bg-[#F4F8F7] hover:bg-[#EDF5F3] px-4 py-3 text-left text-[13px] font-semibold text-[#0F2623] hover:text-[#0B6357] transition flex items-center justify-between gap-3">
                                        <span>{{ $prompt }}</span>
                                        <svg class="w-4 h-4 text-[#8DA6A0] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </button>
                                @endforeach
                            </div>

                            <p class="mt-4 flex items-center gap-1.5 text-[11.5px] text-[#6E8580]">
                                <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8h.01M11 12h1v4h1"/>
                                </svg>
                                <span>Bukan pengganti diagnosis dokter. Jika darurat, segera ke IGD.</span>
                            </p>
                        </div>

                        {{-- Message List --}}
                        <div id="messages" class="w-full space-y-5 {{ $hasMessages ? '' : 'hidden' }}">
                            @foreach ($conversation?->messages ?? [] as $savedMessage)
                                @if ($savedMessage->role === 'assistant')
                                    <div class="flex justify-start">
                                        <div class="max-w-[90%] sm:max-w-[78%] rounded-[18px] bg-[#EDF5F3] p-5 text-[#0F2623]">
                                            <p class="text-xs font-bold text-[#0B6357]">Alice &middot; Asisten Kesehatan</p>
                                            <div class="mt-2 whitespace-pre-line text-sm leading-relaxed text-[#0F2623]">{{ $savedMessage->content }}</div>
                                            <div class="mt-3.5 flex items-center gap-2">
                                                <button
                                                    type="button"
                                                    data-copy-btn
                                                    data-copy-text="{{ $savedMessage->content }}"
                                                    data-tip="Salin jawaban"
                                                    aria-label="Salin jawaban"
                                                    class="helavio-tip inline-flex h-8 w-8 items-center justify-center rounded-full bg-white text-[#425C57] hover:bg-[#DCECE8] hover:text-[#0B6357] transition"
                                                >
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                                        <rect x="9" y="9" width="11" height="11" rx="2"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/>
                                                    </svg>
                                                </button>
                                                <a href="{{ $doctorChatRoute }}"
                                                   data-tip="Chat Dokter"
                                                   aria-label="Chat Dokter"
                                                   class="helavio-tip inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#0B6357] text-white hover:bg-[#09544A] transition">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3.75h6m-7.5 7.5l3.75-3h9.75a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15A2.25 2.25 0 002.25 6.75v7.5A2.25 2.25 0 004.5 16.5H6v3z"/>
                                                    </svg>
                                                </a>
                                                <a href="{{ $keluhanRoute }}"
                                                   data-tip="Ke Keluhan"
                                                   aria-label="Ke Keluhan"
                                                   class="helavio-tip inline-flex h-8 w-8 items-center justify-center rounded-full bg-white text-[#0B6357] hover:bg-[#DCECE8] transition">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 6v4m-2-2h4"/>
                                                    </svg>
                                                </a>
                                            </div>
                                            <p class="mt-2.5 text-[10px] text-[#6E8580]">
                                                {{ $savedMessage->created_at->format('d M Y, H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex justify-end">
                                        <div class="max-w-[85%] sm:max-w-[68%] rounded-[18px] bg-[#0B6357] p-3.5 sm:p-4 text-white">
                                            @if (!empty($savedMessage->images))
                                                <div class="space-y-2 {{ $savedMessage->content ? 'mb-2.5' : '' }}">
                                                    @foreach ($savedMessage->images as $imageIndex => $path)
                                                        <a href="{{ route('ai-assistant.image', [$savedMessage, $imageIndex]) }}"
                                                           target="_blank"
                                                           rel="noopener"
                                                           class="relative block overflow-hidden rounded-[12px] bg-[#09544A]">
                                                            <img
                                                                src="{{ route('ai-assistant.image', [$savedMessage, $imageIndex]) }}"
                                                                alt="Gambar lampiran"
                                                                loading="lazy"
                                                                class="max-h-64 w-full object-cover"
                                                            >
                                                            <span class="absolute bottom-2 left-2 rounded-full bg-white px-2.5 py-0.5 text-[11px] font-medium text-[#0F2623]">
                                                                {{ basename($path) }}
                                                            </span>
                                                        </a>
                                                    @endforeach
                                                </div>
                                            @endif
                                            @if ($savedMessage->content)
                                                <p class="whitespace-pre-line text-sm leading-relaxed text-white">{{ $savedMessage->content }}</p>
                                            @endif
                                            <p class="mt-1.5 text-right text-[10px] text-[#BBDAD4]">
                                                {{ $savedMessage->created_at->format('d M Y, H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        {{-- Animated Thinking Card (shown while awaiting server/Vision reply) --}}
                        <div id="thinking-indicator" class="hidden mt-5" aria-live="polite">
                            <div class="w-full max-w-[85%] sm:max-w-[440px] rounded-[18px] bg-[#EDF5F3] p-5">
                                <div class="flex items-center gap-2.5">
                                    <div class="flex items-center gap-1" aria-hidden="true">
                                        <span class="alice-dot"></span>
                                        <span class="alice-dot"></span>
                                        <span class="alice-dot"></span>
                                    </div>
                                    <span class="text-xs font-bold text-[#0B6357]">Alice sedang berpikir...</span>
                                </div>
                                <div class="mt-3.5 space-y-2.5">
                                    <div class="alice-shimmer-bar w-[92%]"></div>
                                    <div class="alice-shimmer-bar w-[76%]"></div>
                                    <div class="alice-shimmer-bar w-[52%]"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Composer --}}
                    <div class="border-t border-[#DCE8E5] bg-white px-3 sm:px-7 py-3 sm:py-4">
                        <div
                            id="notice"
                            class="mb-3 hidden rounded-[12px] px-4 py-2.5 text-xs font-medium leading-5"
                            role="status"
                            aria-live="polite"
                        ></div>

                        <div id="image-preview" class="mb-3 hidden flex-wrap gap-2.5" aria-live="polite"></div>

                        <form id="chat-form" enctype="multipart/form-data" class="flex w-full min-w-0 items-end gap-2 sm:gap-3">
                            <label for="message" class="sr-only">Tulis keluhan atau pertanyaan</label>

                            <div class="min-w-0 flex-1 flex items-end gap-1.5 sm:gap-2 rounded-[24px] border border-[#DCE8E5] bg-[#F4F8F7] pl-3.5 sm:pl-5 pr-1.5 sm:pr-2 py-1.5 focus-within:border-[#0B6357] focus-within:bg-white transition">
                                <textarea
                                    id="message"
                                    rows="1"
                                    maxlength="2000"
                                    placeholder="Tulis keluhan..."
                                    class="min-w-0 w-full flex-1 max-h-28 min-h-[36px] resize-none overflow-y-hidden border-0 bg-transparent px-0 py-2 text-[13.5px] sm:text-sm leading-5 text-[#0F2623] placeholder:text-[#6E8580] focus:ring-0 focus:outline-none"
                                >{{ $initialPrompt }}</textarea>

                                <label
                                    for="camera-image"
                                    data-tip="Kamera"
                                    aria-label="Kamera"
                                    class="helavio-tip mb-0.5 inline-flex h-8 w-8 sm:h-9 sm:w-9 items-center justify-center rounded-full bg-white text-[#0B6357] hover:bg-[#EDF5F3] cursor-pointer transition shrink-0"
                                >
                                    <svg class="w-[17px] h-[17px] sm:w-[18px] sm:h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8.25A2.25 2.25 0 015.25 6h2.086a1.5 1.5 0 001.06-.44l.914-.914A1.5 1.5 0 0110.37 4.2h3.26a1.5 1.5 0 011.06.44l.914.914a1.5 1.5 0 001.06.44h2.086A2.25 2.25 0 0121 8.25v9.5A2.25 2.25 0 0118.75 20H5.25A2.25 2.25 0 013 17.75v-9.5z"/>
                                        <circle cx="12" cy="13" r="3.25"/>
                                    </svg>
                                    <input
                                        id="camera-image"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp,image/gif"
                                        capture="environment"
                                        class="sr-only"
                                    >
                                </label>

                                <label
                                    for="images"
                                    data-tip="Galeri"
                                    aria-label="Galeri"
                                    class="helavio-tip mb-0.5 inline-flex h-8 w-8 sm:h-9 sm:w-9 items-center justify-center rounded-full bg-white text-[#0B6357] hover:bg-[#EDF5F3] cursor-pointer transition shrink-0"
                                >
                                    <svg class="w-[17px] h-[17px] sm:w-[18px] sm:h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                        <rect x="3.5" y="4.5" width="17" height="15" rx="2.5"/>
                                        <circle cx="9" cy="10" r="1.5"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.5 15.5l-4.5-4.5-6.5 6.5"/>
                                    </svg>
                                    <input
                                        id="images"
                                        name="images[]"
                                        type="file"
                                        accept="image/jpeg,image/png,image/webp,image/gif"
                                        multiple
                                        class="sr-only"
                                    >
                                </label>
                            </div>

                            <button
                                id="send-button"
                                type="submit"
                                aria-label="Kirim pesan"
                                class="mb-0.5 flex h-10 w-10 sm:h-11 sm:w-11 shrink-0 items-center justify-center rounded-full bg-[#0B6357] text-white hover:bg-[#09544A] transition disabled:cursor-wait disabled:opacity-50"
                            >
                                <svg class="h-[18px] w-[18px] sm:h-5 sm:w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </section>

            </div>
        </div>
    </main>

    <script>
        (() => {
            const form = document.getElementById('chat-form');
            const input = document.getElementById('message');
            const conversation = document.getElementById('conversation');
            const emptyState = document.getElementById('empty-state');
            const messages = document.getElementById('messages');
            const thinking = document.getElementById('thinking-indicator');
            const notice = document.getElementById('notice');
            const fileInput = document.getElementById('images');
            const cameraInput = document.getElementById('camera-image');
            const uploadTriggerCard = document.getElementById('upload-trigger-card');
            const newChatBtn = document.getElementById('new-chat-btn');
            const resetHistoryBtn = document.getElementById('reset-history-btn');
            const preview = document.getElementById('image-preview');
            const sendButton = document.getElementById('send-button');
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

            const storeUrl = @json(route('ai-assistant.messages.store'));
            const resetUrl = @json($resetRoute);
            const doctorChatUrl = @json($doctorChatRoute);
            const keluhanUrl = @json($keluhanRoute);

            let selectedImages = [];

            const scrollToBottom = () => {
                if (conversation) {
                    conversation.scrollTop = conversation.scrollHeight;
                }
            };

            const hideNotice = () => {
                notice.classList.add('hidden');
                notice.textContent = '';
            };

            const showNotice = (text, tone = 'info') => {
                notice.textContent = text;
                notice.classList.remove(
                    'hidden',
                    'bg-[#EDF5F3]', 'text-[#0B6357]',
                    'bg-[#FFF7E6]', 'text-[#92400E]',
                    'bg-[#FEF2F2]', 'text-[#DC2626]'
                );
                if (tone === 'error') {
                    notice.classList.add('bg-[#FEF2F2]', 'text-[#DC2626]');
                } else if (tone === 'warning') {
                    notice.classList.add('bg-[#FFF7E6]', 'text-[#92400E]');
                } else {
                    notice.classList.add('bg-[#EDF5F3]', 'text-[#0B6357]');
                }
            };

            const COPY_ICON_SVG = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>';
            const CHECK_ICON_SVG = '<svg class="h-4 w-4 text-[#15803D]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
            const CHAT_ICON_SVG = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3.75h6m-7.5 7.5l3.75-3h9.75a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15A2.25 2.25 0 002.25 6.75v7.5A2.25 2.25 0 004.5 16.5H6v3z"/></svg>';
            const KELUHAN_ICON_SVG = '<svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 6v4m-2-2h4"/></svg>';

            const bindCopyButton = (button, text) => {
                button.addEventListener('click', async () => {
                    try {
                        if (navigator.clipboard?.writeText) {
                            await navigator.clipboard.writeText(text);
                        } else {
                            const temp = document.createElement('textarea');
                            temp.value = text;
                            document.body.appendChild(temp);
                            temp.select();
                            document.execCommand('copy');
                            temp.remove();
                        }
                        button.innerHTML = CHECK_ICON_SVG;
                        button.dataset.tip = 'Tersalin';
                        setTimeout(() => {
                            button.innerHTML = COPY_ICON_SVG;
                            button.dataset.tip = 'Salin jawaban';
                        }, 1800);
                    } catch (_) {
                        showNotice('Gagal menyalin teks ke clipboard.', 'error');
                    }
                });
            };

            document.querySelectorAll('[data-copy-btn]').forEach((btn) => {
                bindCopyButton(btn, btn.dataset.copyText || '');
            });

            const renderPreview = () => {
                preview.querySelectorAll('img').forEach((img) => URL.revokeObjectURL(img.src));
                preview.replaceChildren();
                preview.classList.toggle('hidden', selectedImages.length === 0);
                preview.classList.toggle('flex', selectedImages.length > 0);

                selectedImages.forEach((file, index) => {
                    const card = document.createElement('div');
                    card.className = 'relative h-20 w-20 overflow-hidden rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7]';

                    const image = document.createElement('img');
                    image.src = URL.createObjectURL(file);
                    image.alt = file.name;
                    image.className = 'h-full w-full object-cover';

                    const remove = document.createElement('button');
                    remove.type = 'button';
                    remove.className = 'absolute right-1 top-1 flex h-5 w-5 items-center justify-center rounded-full bg-[#0F2623] text-xs font-bold text-white';
                    remove.setAttribute('aria-label', 'Hapus ' + file.name);
                    remove.textContent = '×';
                    remove.addEventListener('click', () => {
                        selectedImages.splice(index, 1);
                        renderPreview();
                    });

                    card.append(image, remove);
                    preview.append(card);
                });
            };

            const addFiles = (files) => {
                if (!files || !files.length) return;
                selectedImages.push(...Array.from(files));
                renderPreview();
                input.focus();
            };

            fileInput?.addEventListener('change', () => {
                addFiles(fileInput.files);
                fileInput.value = '';
            });

            cameraInput?.addEventListener('change', () => {
                addFiles(cameraInput.files);
                cameraInput.value = '';
            });

            uploadTriggerCard?.addEventListener('click', () => {
                fileInput?.click();
            });

            document.querySelectorAll('[data-upload-trigger]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    fileInput?.click();
                });
            });

            const autoResizeInput = () => {
                input.style.height = 'auto';
                const maxHeight = 112;
                const nextHeight = Math.min(Math.max(input.scrollHeight, 36), maxHeight);
                input.style.height = `${nextHeight}px`;
                input.style.overflowY = input.scrollHeight > maxHeight ? 'auto' : 'hidden';
            };

            input.addEventListener('input', autoResizeInput);

            document.querySelectorAll('[data-prompt]').forEach((button) => {
                button.addEventListener('click', () => {
                    input.value = button.dataset.prompt || '';
                    autoResizeInput();
                    if (button.dataset.autoSubmit === 'true') {
                        form?.requestSubmit();
                    } else {
                        input.focus();
                    }
                });
            });

            newChatBtn?.addEventListener('click', () => {
                input.value = '';
                autoResizeInput();
                selectedImages = [];
                renderPreview();
                hideNotice();
                input.focus();
                scrollToBottom();
            });

            resetHistoryBtn?.addEventListener('click', async () => {
                if (resetUrl) {
                    try {
                        const res = await fetch(resetUrl, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrf,
                                'Accept': 'application/json',
                            },
                            credentials: 'same-origin',
                        });
                        if (!res.ok) {
                            throw new Error('Gagal mereset riwayat percakapan.');
                        }
                    } catch (err) {
                        showNotice(err.message || 'Gagal mereset riwayat percakapan.', 'error');
                        return;
                    }
                }

                messages.replaceChildren();
                messages.classList.add('hidden');
                emptyState.classList.remove('hidden');
                input.value = '';
                autoResizeInput();
                selectedImages = [];
                renderPreview();
                showNotice('Riwayat percakapan dibersihkan. Silakan mulai pertanyaan baru.', 'info');
                input.focus();
            });

            const buildUserBubble = ({ content, images, created_at, fileNames = [] }) => {
                const row = document.createElement('div');
                row.className = 'flex justify-end';

                const bubble = document.createElement('div');
                bubble.className = 'max-w-[85%] sm:max-w-[68%] rounded-[18px] bg-[#0B6357] p-3.5 sm:p-4 text-white';

                if (images && images.length) {
                    const imageStack = document.createElement('div');
                    imageStack.className = 'space-y-2' + (content ? ' mb-2.5' : '');

                    images.forEach((url, idx) => {
                        const link = document.createElement('a');
                        link.href = url;
                        link.target = '_blank';
                        link.rel = 'noopener';
                        link.className = 'relative block overflow-hidden rounded-[12px] bg-[#09544A]';

                        const img = document.createElement('img');
                        img.src = url;
                        img.alt = 'Gambar lampiran';
                        img.loading = 'lazy';
                        img.className = 'max-h-64 w-full object-cover';
                        link.append(img);

                        const badgeText = fileNames[idx] || `lampiran_${idx + 1}.jpg`;
                        const badge = document.createElement('span');
                        badge.className = 'absolute bottom-2 left-2 rounded-full bg-white px-2.5 py-0.5 text-[11px] font-medium text-[#0F2623]';
                        badge.textContent = badgeText;
                        link.append(badge);

                        imageStack.append(link);
                    });

                    bubble.append(imageStack);
                }

                if (content) {
                    const text = document.createElement('p');
                    text.className = 'whitespace-pre-line text-sm leading-relaxed text-white';
                    text.textContent = content;
                    bubble.append(text);
                }

                const time = document.createElement('p');
                time.className = 'mt-1.5 text-right text-[10px] text-[#BBDAD4]';
                time.textContent = created_at || 'Baru saja';
                bubble.append(time);

                row.append(bubble);
                return row;
            };

            const buildAssistantBubble = (reply, hasPhoto) => {
                const row = document.createElement('div');
                row.className = 'flex justify-start';

                const card = document.createElement('div');
                card.className = 'max-w-[90%] sm:max-w-[78%] rounded-[18px] bg-[#EDF5F3] p-5 text-[#0F2623]';

                const header = document.createElement('p');
                header.className = 'text-xs font-bold text-[#0B6357]';
                header.textContent = hasPhoto
                    ? 'Alice · Analisis Foto Gejala'
                    : 'Alice · Asisten Kesehatan';
                card.append(header);

                const body = document.createElement('div');
                body.className = 'mt-2 whitespace-pre-line text-sm leading-relaxed text-[#0F2623]';
                body.textContent = reply.content || '';
                card.append(body);

                const actions = document.createElement('div');
                actions.className = 'mt-3.5 flex items-center gap-2';

                const copyBtn = document.createElement('button');
                copyBtn.type = 'button';
                copyBtn.dataset.tip = 'Salin jawaban';
                copyBtn.setAttribute('aria-label', 'Salin jawaban');
                copyBtn.className = 'helavio-tip inline-flex h-8 w-8 items-center justify-center rounded-full bg-white text-[#425C57] hover:bg-[#DCECE8] hover:text-[#0B6357] transition';
                copyBtn.innerHTML = COPY_ICON_SVG;
                bindCopyButton(copyBtn, reply.content || '');

                const doctorLink = document.createElement('a');
                doctorLink.href = doctorChatUrl;
                doctorLink.dataset.tip = 'Chat Dokter';
                doctorLink.setAttribute('aria-label', 'Chat Dokter');
                doctorLink.className = 'helavio-tip inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#0B6357] text-white hover:bg-[#09544A] transition';
                doctorLink.innerHTML = CHAT_ICON_SVG;

                const keluhanLink = document.createElement('a');
                keluhanLink.href = keluhanUrl;
                keluhanLink.dataset.tip = 'Ke Keluhan';
                keluhanLink.setAttribute('aria-label', 'Ke Keluhan');
                keluhanLink.className = 'helavio-tip inline-flex h-8 w-8 items-center justify-center rounded-full bg-white text-[#0B6357] hover:bg-[#DCECE8] transition';
                keluhanLink.innerHTML = KELUHAN_ICON_SVG;

                actions.append(copyBtn, doctorLink, keluhanLink);
                card.append(actions);

                const time = document.createElement('p');
                time.className = 'mt-2.5 text-[10px] text-[#6E8580]';
                time.textContent = reply.created_at || 'Baru saja';
                card.append(time);

                row.append(card);
                return row;
            };

            input?.addEventListener('keydown', (event) => {
                if (event.key === 'Enter' && !event.shiftKey) {
                    event.preventDefault();
                    form.requestSubmit();
                }
            });

            form?.addEventListener('submit', async (event) => {
                event.preventDefault();
                const content = input.value.trim();
                if (!content && !selectedImages.length) return;

                const draftFiles = [...selectedImages];
                const draftFileNames = draftFiles.map((file) => file.name);
                const draftPreviewUrls = draftFiles.map((file) => URL.createObjectURL(file));

                const body = new FormData();
                if (content) body.append('content', content);
                draftFiles.forEach((file) => body.append('images[]', file));

                emptyState.classList.add('hidden');
                messages.classList.remove('hidden');
                hideNotice();

                const pendingUserRow = buildUserBubble({
                    content,
                    images: draftPreviewUrls,
                    created_at: 'Mengirim...',
                    fileNames: draftFileNames,
                });
                messages.append(pendingUserRow);

                thinking.classList.remove('hidden');
                sendButton.disabled = true;
                input.value = '';
                autoResizeInput();
                selectedImages = [];
                renderPreview();
                scrollToBottom();

                try {
                    const response = await fetch(storeUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json',
                        },
                        body,
                        credentials: 'same-origin',
                    });

                    const result = await response.json();
                    if (!response.ok) {
                        throw new Error(
                            result.message
                            || Object.values(result.errors || {}).flat().join(' ')
                            || 'Pesan gagal dikirim.'
                        );
                    }

                    const persistedUserRow = buildUserBubble({
                        content: result.message?.content || '',
                        images: result.message?.images || [],
                        created_at: result.message?.created_at || 'Baru saja',
                        fileNames: draftFileNames,
                    });
                    pendingUserRow.replaceWith(persistedUserRow);

                    if (result.reply) {
                        const replyRow = buildAssistantBubble(result.reply, draftFiles.length > 0);
                        messages.append(replyRow);
                    } else if (result.notice) {
                        showNotice(result.notice, 'warning');
                    }
                } catch (error) {
                    pendingUserRow.remove();
                    if (!messages.children.length) {
                        messages.classList.add('hidden');
                        emptyState.classList.remove('hidden');
                    }
                    input.value = content;
                    autoResizeInput();
                    selectedImages = draftFiles;
                    renderPreview();
                    showNotice(error.message || 'Terjadi kesalahan saat mengirim pesan.', 'error');
                } finally {
                    draftPreviewUrls.forEach((url) => URL.revokeObjectURL(url));
                    thinking.classList.add('hidden');
                    sendButton.disabled = false;
                    scrollToBottom();
                    input.focus();
                }
            });

            autoResizeInput();
            scrollToBottom();
        })();
    </script>
</body>
</html>
