@php
    $documentTitle = trim($__env->yieldContent('title')) ?: 'Admin Panel';
    $navLinks = [
        [
            'label' => 'Dasbor Utama',
            'route' => 'admin.dashboard',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 7h18M3 12h18M5 17h14" />',
            'pattern' => 'admin.dashboard',
        ],
        [
            'label' => 'Kelola Pengguna/Dokter',
            'route' => 'admin.users.index',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16 14a4 4 0 10-8 0m8 0v1a4 4 0 01-4 4H6m10-5v1a4 4 0 004 4h2" />',
            'pattern' => 'admin.users.*',
        ],
        [
            'label' => 'Kelola Artikel',
            'route' => 'admin.articles.index',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h10" />',
            'pattern' => 'admin.articles.*',
        ],
        [
            'label' => 'Konten Topik',
            'route' => 'admin.topic-guides.index',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 7h14M5 12h10M5 17h8" />',
            'pattern' => 'admin.topic-guides.*',
        ],
        [
            'label' => 'Keluhan User',
            'route' => 'admin.keluhan',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l2 2m6-2a8 8 0 11-16 0 8 8 0 0116 0z" />',
            'pattern' => 'admin.keluhan*',
        ],
        [
            'label' => 'Layanan Premium',
            'route' => 'admin.premium.index',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="m12 3 2.5 5.5L20 11l-5.5 2.5L12 19l-2.5-5.5L4 11l5.5-2.5L12 3z" />',
            'pattern' => 'admin.premium.*',
        ],
        [
            'label' => 'Pengajuan Penarikan',
            'route' => 'admin.withdrawals.index',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 19h14" />',
            'pattern' => 'admin.withdrawals.*',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="en" class="aos-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $documentTitle }} • Helavio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body class="font-sans bg-gradient-to-br from-emerald-50 via-white to-lime-100 text-gray-900">
    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-slate-950/40 lg:hidden" aria-hidden="true"></div>
        <aside :class="{ 'translate-x-0': sidebarOpen }" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-emerald-100 bg-white/85 shadow-lg backdrop-blur transition-transform duration-200 lg:relative lg:inset-auto lg:z-auto lg:translate-x-0">
            <div class="px-8 py-10">
                <span class="text-2xl font-bold text-emerald-600">Hela</span><span class="text-2xl font-bold text-gray-900">Vio</span>
                <p class="text-sm text-gray-500 mt-1">Healthcare Admin Panel</p>
            </div>
            <nav class="flex-1 px-6 space-y-2">
                @foreach ($navLinks as $link)
                    @php
                        $isActive = request()->routeIs($link['pattern']);
                    @endphp
                    <a href="{{ route($link['route']) }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-2xl transition {{ $isActive ? 'bg-emerald-100 text-emerald-700 font-semibold' : 'text-gray-600 hover:bg-gray-100' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">{!! $link['icon'] !!}</svg>
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>
            <div class="px-6 pb-6 mt-auto">
                <div class="rounded-2xl border border-emerald-100 bg-emerald-50 px-4 py-5 text-sm text-gray-600">
                    <p class="font-semibold text-gray-800">Tips</p>
                    <p>Periksa laporan konten mingguan untuk menjaga kualitas artikel.</p>
                </div>
            </div>
        </aside>
        <div class="min-w-0 flex-1 flex flex-col">
            <header class="flex items-center justify-between border-b border-emerald-100 bg-white/80 px-4 py-4 backdrop-blur sm:px-6 lg:px-10">
                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" @click="sidebarOpen = true"
                            class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-gray-200 text-gray-600 transition hover:border-emerald-300 hover:text-emerald-600 lg:hidden"
                            aria-label="Buka menu admin">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div class="min-w-0">
                    <p class="text-sm text-gray-500">
                        @hasSection('header-subtitle')
                            @yield('header-subtitle')
                        @else
                            Halo, Admin
                        @endif
                    </p>
                    <h1 class="truncate text-xl font-bold text-gray-900 sm:text-2xl">
                        @hasSection('header-title')
                            @yield('header-title')
                        @else
                            {{ $documentTitle }}
                        @endif
                    </h1>
                    </div>
                </div>
                <div class="ml-3 flex shrink-0 items-center gap-3">
                    @yield('header-actions')
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600 hover:text-red-500 hover:border-red-300 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12H3m12 0l-4-4m4 4l-4 4"/></svg>
                            <span class="hidden sm:inline">Log Out</span>
                        </button>
                    </form>
                </div>
            </header>
            <main class="min-w-0 flex-1 space-y-8 px-4 py-6 page-enter sm:px-6 sm:py-8 lg:px-10">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
