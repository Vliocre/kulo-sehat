@php
    $documentTitle = trim($__env->yieldContent('title')) ?: 'Admin Panel';
    $navLinks = [
        [
            'label' => 'Dasbor Utama',
            'route' => 'admin.dashboard',
            'pattern' => 'admin.dashboard',
        ],
        [
            'label' => 'Kelola Pengguna/Dokter',
            'route' => 'admin.users.index',
            'pattern' => 'admin.users.*',
        ],
        [
            'label' => 'Kelola Artikel',
            'route' => 'admin.articles.index',
            'pattern' => 'admin.articles.*',
        ],
        [
            'label' => 'Konten Topik',
            'route' => 'admin.topic-guides.index',
            'pattern' => 'admin.topic-guides.*',
        ],
        [
            'label' => 'Keluhan User',
            'route' => 'admin.keluhan',
            'pattern' => 'admin.keluhan*',
        ],
        [
            'label' => 'Layanan Premium',
            'route' => 'admin.premium.index',
            'pattern' => 'admin.premium.*',
        ],
        [
            'label' => 'Pengajuan Penarikan',
            'route' => 'admin.withdrawals.index',
            'pattern' => 'admin.withdrawals.*',
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $documentTitle }} · Helavio Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
</head>
<body class="font-sans antialiased bg-[#F4F8F7] text-[#0F2623]">
    <x-page-transition />
    <div class="min-h-screen flex">
        {{-- Clean 256px White Left Sidebar (Exact Figma 2156:627 / 2156:628) --}}
        <aside class="w-64 shrink-0 bg-white border-r border-[#DCE8E5] hidden md:flex flex-col">
            <div class="px-6 py-6 border-b border-[#DCE8E5]">
                <a href="{{ route('admin.dashboard') }}" class="font-brand text-[22px] leading-none text-[#0B6357] tracking-tight block">
                    Helavio
                </a>
                <p class="text-[12px] font-medium text-[#6E8580] mt-1">Admin Panel</p>
            </div>

            <nav class="flex-1 px-4 py-5 space-y-1">
                @foreach ($navLinks as $link)
                    @php $isActive = request()->routeIs($link['pattern']); @endphp
                    <a href="{{ route($link['route']) }}"
                       class="flex items-center px-3.5 py-2.5 rounded-xl text-[13.5px] transition {{ $isActive ? 'bg-[#EDF5F3] text-[#0B6357] font-semibold' : 'text-[#425C57] font-medium hover:bg-[#F4F8F7] hover:text-[#0F2623]' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="px-4 pb-5">
                <a href="{{ route('home') }}"
                   class="block text-center rounded-xl bg-[#F4F8F7] px-3 py-2 text-xs font-semibold text-[#425C57] hover:text-[#0B6357] transition">
                    Lihat Halaman Publik
                </a>
            </div>
        </aside>

        <div class="flex-1 flex flex-col min-w-0">
            {{-- 68px White Header --}}
            <header class="h-[68px] bg-white border-b border-[#DCE8E5] px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="min-w-0">
                    <h1 class="text-[18px] font-bold text-[#0F2623] truncate">
                        @hasSection('header-title')
                            @yield('header-title')
                        @else
                            {{ $documentTitle }}
                        @endif
                    </h1>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    @yield('header-actions')
                    <span class="hidden sm:inline text-[13px] font-medium text-[#6E8580]">
                        @hasSection('header-subtitle')
                            @yield('header-subtitle')
                        @else
                            Halo, Admin
                        @endif
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center rounded-[10px] border border-[#DCE8E5] bg-[#F4F8F7] px-3.5 py-1.5 text-[13px] font-semibold text-[#425C57] hover:border-[#DC2626] hover:text-[#DC2626] transition">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 px-6 lg:px-8 py-7 space-y-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
