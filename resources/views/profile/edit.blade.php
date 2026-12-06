<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil &amp; Tersimpan - Helavio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#F4F8F7] font-sans text-[#0F2623] antialiased">
<x-public-navbar />

@php
    $user = $user ?? Auth::user();
    $nameParts = collect(explode(' ', trim((string) ($user->name ?: 'U'))))->filter()->values();
    $initials = $nameParts->count() >= 2
        ? strtoupper(mb_substr($nameParts[0], 0, 1) . mb_substr($nameParts[1], 0, 1))
        : strtoupper(mb_substr($nameParts[0] ?? 'U', 0, 2));

    $savedArticlesQuery = \App\Models\Article::query()
        ->select('articles.*', 'article_bookmarks.created_at as bookmarked_at')
        ->join('article_bookmarks', 'articles.id', '=', 'article_bookmarks.article_id')
        ->where('article_bookmarks.user_id', $user->id)
        ->where('articles.status', 'published')
        ->with('category')
        ->latest('article_bookmarks.created_at');
    $savedArticlesCount = (clone $savedArticlesQuery)->count();
    $savedArticlesPreview = $savedArticlesQuery->take(3)->get();

    $topicCategoriesMap = [
        'bayi' => 'Bayi',
        'remaja' => 'Remaja',
        'dewasa' => 'Dewasa',
        'lansia' => 'Lansia',
    ];
    $topicBookmarks = \Illuminate\Support\Facades\DB::table('topic_bookmarks')
        ->where('user_id', $user->id)
        ->latest()
        ->get(['category_slug', 'topic_slug', 'created_at']);
    $savedTopicsCount = $topicBookmarks->count();
    $topicLibrary = (new \App\Http\Controllers\TopicLandingController())->topicLibrary();
    $dbTopicGuides = \App\Models\TopicGuide::all()->keyBy(fn ($guide) => $guide->category_slug . '|' . $guide->topic_slug);
    $savedTopicsPreview = $topicBookmarks->take(4)->map(function ($row) use ($topicCategoriesMap, $topicLibrary, $dbTopicGuides) {
        $key = $row->category_slug . '|' . $row->topic_slug;
        $guide = $dbTopicGuides->get($key);
        $fallback = data_get($topicLibrary, $row->category_slug . '.' . $row->topic_slug);
        return [
            'category_slug' => $row->category_slug,
            'category_name' => $topicCategoriesMap[$row->category_slug] ?? \Illuminate\Support\Str::headline($row->category_slug),
            'topic_slug' => $row->topic_slug,
            'title' => $guide->title ?? ($fallback['title'] ?? \Illuminate\Support\Str::headline(str_replace('-', ' ', $row->topic_slug))),
            'created_at' => $row->created_at ? \Illuminate\Support\Carbon::parse($row->created_at) : null,
        ];
    });
@endphp

<main class="py-8 sm:py-9">
    <div class="mx-auto max-w-[1200px] px-4 sm:px-6 lg:px-0">
        @if(session('status') === 'premium-deactivated')
            <div class="mb-5 flex items-center gap-3 rounded-[14px] border border-[#DCE8E5] bg-[#ECFDF3] px-5 py-3.5 text-[13.5px] font-medium text-[#15803D]">
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 13 4 4L19 7"/></svg>
                <span>Premium berhasil dinonaktifkan. Akun dan riwayat konsultasi Anda tetap tersimpan.</span>
            </div>
        @endif

        {{-- FLAT WHITE PROFILE SUMMARY HEADER --}}
        <section class="rounded-[20px] bg-white px-6 py-6 sm:px-7">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4 min-w-0">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-[#0B6357] text-[18px] font-bold text-white">
                        {{ $initials }}
                    </div>
                    <div class="min-w-0">
                        <h1 class="truncate text-[22px] font-bold leading-tight text-[#0F2623]">{{ $user->name }}</h1>
                        <p class="mt-1 truncate text-[13.5px] text-[#6E8580]">
                            {{ $user->email }} @if($user->phone) · {{ $user->phone }} @endif
                        </p>
                    </div>
                </div>

                <div class="flex flex-col gap-1.5 sm:items-end">
                    @if($user->hasActivePremium())
                        <span class="inline-flex items-center self-start rounded-full bg-[#FFF7E6] px-4 py-1.5 text-[12.5px] font-bold text-[#92400E] sm:self-auto">
                            Helavio Plus Aktif · s.d. {{ $user->premium_until->translatedFormat('d M Y') }}
                        </span>
                        <form method="POST" action="{{ route('profile.premium.deactivate') }}" onsubmit="return confirm('Nonaktifkan Premium sekarang? Riwayat konsultasi Anda akan tetap tersimpan.');">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-[12.5px] font-medium text-[#6E8580] transition hover:text-[#DC2626]">
                                Nonaktifkan Premium
                            </button>
                        </form>
                    @elseif($user->role === 'dokter')
                        <span class="inline-flex items-center self-start rounded-full bg-[#EDF5F3] px-4 py-1.5 text-[12.5px] font-semibold text-[#0B6357] sm:self-auto">
                            Dokter Terverifikasi
                        </span>
                        <a href="{{ route('doctor.withdrawals.index') }}" class="text-[12.5px] font-semibold text-[#0B6357] hover:underline">
                            Saldo &amp; Penarikan &rarr;
                        </a>
                    @elseif($user->role === 'admin')
                        <span class="inline-flex items-center self-start rounded-full bg-[#EDF5F3] px-4 py-1.5 text-[12.5px] font-semibold text-[#0B6357] sm:self-auto">
                            Administrator
                        </span>
                    @else
                        <span class="inline-flex items-center self-start rounded-full bg-[#EDF5F3] px-4 py-1.5 text-[12.5px] font-semibold text-[#0B6357] sm:self-auto">
                            Akun Gratis
                        </span>
                        <a href="{{ route('premium.register') }}" class="text-[12.5px] font-semibold text-[#0B6357] hover:underline">
                            Aktifkan Helavio Plus &rarr;
                        </a>
                    @endif
                </div>
            </div>
        </section>

        {{-- MAIN 2-COLUMN GRID --}}
        <div class="mt-6 grid items-start gap-6 lg:grid-cols-[1.35fr_1fr]">
            {{-- LEFT COLUMN: DATA PRIBADI + KEAMANAN AKUN --}}
            <div class="space-y-5">
                <div class="rounded-[20px] bg-white p-6 sm:p-7">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div
                    x-data="{ openPassword: {{ $errors->updatePassword->isNotEmpty() || session('status') === 'password-updated' ? 'true' : 'false' }} }"
                    class="rounded-[20px] bg-white p-6 sm:p-7"
                >
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h2 class="text-[17px] font-bold text-[#0F2623]">Keamanan Akun</h2>
                            <p class="mt-0.5 text-[13px] text-[#6E8580]">Kelola kata sandi atau hapus akun secara permanen.</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button
                                type="button"
                                @click="openPassword = !openPassword"
                                class="rounded-[12px] bg-[#EDF5F3] px-4 py-2.5 text-[13.5px] font-semibold text-[#0B6357] transition hover:bg-[#DCECE8]"
                            >
                                <span x-text="openPassword ? 'Tutup Form Sandi' : 'Ubah Kata Sandi'">Ubah Kata Sandi</span>
                            </button>

                            <button
                                type="button"
                                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
                                class="px-2 py-2.5 text-[13.5px] font-semibold text-[#DC2626] transition hover:text-[#B91C1C]"
                            >
                                Hapus Akun
                            </button>
                        </div>
                    </div>

                    <div x-show="openPassword" x-cloak x-transition class="mt-5 border-t border-[#DCE8E5] pt-5">
                        @include('profile.partials.update-password-form')
                    </div>

                    @include('profile.partials.delete-user-form', ['showTrigger' => false])
                </div>
            </div>

            {{-- RIGHT COLUMN: TERSIMPAN DI AKUN + PORTAL SHORTCUT --}}
            <div class="space-y-5">
                <section x-data="{ activeTab: 'articles' }" class="rounded-[20px] bg-white p-6 sm:p-7">
                    <h2 class="text-[18px] font-bold text-[#0F2623]">Tersimpan di Akun</h2>

                    <div class="mt-4 flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            @click="activeTab = 'articles'"
                            :class="activeTab === 'articles' ? 'bg-[#EDF5F3] text-[#0B6357] font-semibold' : 'bg-[#F4F8F7] text-[#425C57] font-medium hover:text-[#0B6357]'"
                            class="rounded-[10px] px-4 py-2 text-[13px] transition"
                        >
                            Artikel Tersimpan ({{ $savedArticlesCount }})
                        </button>
                        <button
                            type="button"
                            @click="activeTab = 'topics'"
                            :class="activeTab === 'topics' ? 'bg-[#EDF5F3] text-[#0B6357] font-semibold' : 'bg-[#F4F8F7] text-[#425C57] font-medium hover:text-[#0B6357]'"
                            class="rounded-[10px] px-4 py-2 text-[13px] transition"
                        >
                            Topik ({{ $savedTopicsCount }})
                        </button>
                    </div>

                    {{-- TAB: ARTIKEL TERSIMPAN --}}
                    <div x-show="activeTab === 'articles'" class="mt-5">
                        @forelse($savedArticlesPreview as $savedArticle)
                            @php
                                $wordCount = str_word_count(strip_tags((string) $savedArticle->content));
                                $readMinutes = max(1, (int) ceil($wordCount / 200));
                                $savedAt = $savedArticle->bookmarked_at ? \Illuminate\Support\Carbon::parse($savedArticle->bookmarked_at)->diffForHumans() : null;
                            @endphp
                            <article class="border-b border-[#DCE8E5] py-4 first:pt-0 last:border-b-0">
                                <span class="inline-flex rounded-full bg-[#EDF5F3] px-3 py-0.5 text-[11.5px] font-semibold text-[#0B6357]">
                                    {{ optional($savedArticle->category)->name ?? 'Kesehatan' }}
                                </span>
                                <h3 class="mt-2 text-[15px] font-bold leading-snug text-[#0F2623]">
                                    <a href="{{ route('articles.public.show', $savedArticle->slug) }}" class="transition hover:text-[#0B6357]">
                                        {{ $savedArticle->title }}
                                    </a>
                                </h3>
                                <p class="mt-1.5 text-[12px] text-[#6E8580]">
                                    {{ $readMinutes }} menit baca @if($savedAt) · Disimpan {{ $savedAt }} @endif
                                </p>
                            </article>
                        @empty
                            <div class="rounded-[14px] bg-[#F4F8F7] px-4 py-6 text-center">
                                <p class="text-[13.5px] font-medium text-[#425C57]">Belum ada artikel tersimpan.</p>
                                <p class="mt-1 text-[12.5px] text-[#6E8580]">Simpan artikel kesehatan favorit Anda untuk dibaca ulang kapan saja.</p>
                            </div>
                        @endforelse

                        <div class="mt-5 flex flex-col gap-2 border-t border-[#DCE8E5] pt-4">
                            <a href="{{ route('profile.saved-articles') }}" class="text-[13.5px] font-semibold text-[#0B6357] transition hover:underline">
                                Kelola Artikel Tersimpan &rarr;
                            </a>
                            <a href="{{ route('articles.public.index') }}" class="text-[13px] font-medium text-[#425C57] transition hover:text-[#0B6357]">
                                Lihat semua artikel di halaman Artikel &rarr;
                            </a>
                        </div>
                    </div>

                    {{-- TAB: TOPIK GEJALA --}}
                    <div x-show="activeTab === 'topics'" x-cloak class="mt-5">
                        @forelse($savedTopicsPreview as $savedTopic)
                            <article class="border-b border-[#DCE8E5] py-4 first:pt-0 last:border-b-0">
                                <span class="inline-flex rounded-full bg-[#EDF5F3] px-3 py-0.5 text-[11.5px] font-semibold text-[#0B6357]">
                                    {{ $savedTopic['category_name'] }}
                                </span>
                                <h3 class="mt-2 text-[15px] font-bold leading-snug text-[#0F2623]">
                                    <a href="{{ route('topics.show', ['category' => $savedTopic['category_slug'], 'topic' => $savedTopic['topic_slug']]) }}" class="transition hover:text-[#0B6357]">
                                        {{ $savedTopic['title'] }}
                                    </a>
                                </h3>
                                @if($savedTopic['created_at'])
                                    <p class="mt-1.5 text-[12px] text-[#6E8580]">Disimpan {{ $savedTopic['created_at']->diffForHumans() }}</p>
                                @endif
                            </article>
                        @empty
                            <div class="rounded-[14px] bg-[#F4F8F7] px-4 py-6 text-center">
                                <p class="text-[13.5px] font-medium text-[#425C57]">Belum ada topik gejala tersimpan.</p>
                                <p class="mt-1 text-[12.5px] text-[#6E8580]">Pantau panduan gejala penyakit sesuai kategori usia.</p>
                            </div>
                        @endforelse

                        <div class="mt-5 flex flex-col gap-2 border-t border-[#DCE8E5] pt-4">
                            <a href="{{ route('profile.symptoms') }}" class="text-[13.5px] font-semibold text-[#0B6357] transition hover:underline">
                                Kelola Gejala &amp; Topik Tersimpan &rarr;
                            </a>
                            <a href="{{ route('topics.all') }}" class="text-[13px] font-medium text-[#425C57] transition hover:text-[#0B6357]">
                                Jelajahi semua panduan topik &rarr;
                            </a>
                        </div>
                    </div>
                </section>

                @if($user->role === 'pengguna')
                    <a href="{{ route('premium.conversations.index') }}" class="flex items-center justify-between gap-4 rounded-[20px] bg-white px-6 py-5 transition hover:ring-2 hover:ring-[#0B6357]/20">
                        <div>
                            <p class="text-[15px] font-bold text-[#0F2623]">Percakapan Premium</p>
                            <p class="mt-0.5 text-[13px] text-[#6E8580]">Buka konsultasi aktif dan riwayat chat dokter Anda.</p>
                        </div>
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#EDF5F3] text-[#0B6357]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
                        </span>
                    </a>
                @elseif($user->role === 'dokter')
                    <a href="{{ route('doctor.withdrawals.index') }}" class="flex items-center justify-between gap-4 rounded-[20px] bg-white px-6 py-5 transition hover:ring-2 hover:ring-[#0B6357]/20">
                        <div>
                            <p class="text-[15px] font-bold text-[#0F2623]">Pengajuan Penarikan</p>
                            <p class="mt-0.5 text-[13px] text-[#6E8580]">Ajukan penarikan saldo dan pantau riwayat pencairan.</p>
                        </div>
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#EDF5F3] text-[#0B6357]">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 5 7 7-7 7"/></svg>
                        </span>
                    </a>
                @endif
            </div>
        </div>
    </div>
</main>

<x-ai-orb />
</body>
</html>
