@props([
    'class' => '',
    'showSearch' => true,
    'categories' => collect(),
    'activeCategorySlug' => request()->query('category'),
])

@php
    $categoryItems = collect($categories);
    $staticCategories = [
        ['label' => 'Bayi', 'slug' => 'bayi'],
        ['label' => 'Remaja', 'slug' => 'remaja'],
        ['label' => 'Dewasa', 'slug' => 'dewasa'],
        ['label' => 'Lansia', 'slug' => 'lansia'],
    ];
    $user = Auth::user();
    $isHome = request()->routeIs('home', 'dashboard', 'doctor.dashboard');
    $isArtikel = request()->routeIs('articles.public.*', 'doctor.articles.*');
    $isKalkulator = request()->routeIs('kalkulator.*');
    $isKeluhan = request()->routeIs('keluhan.*');
    $isDokter = request()->routeIs('doctors.*', 'premium.*');
    $isDokterKeluhan = request()->routeIs('dokter.keluhan*');
    $isDokterPremium = request()->routeIs('dokter.premium*');
    $isDokterWithdrawals = request()->routeIs('doctor.withdrawals.*');
    $isKategori = request()->routeIs('categories.*', 'topics.*');
@endphp

<div class="helavio-aurora" aria-hidden="true">
    <span></span>
    <span></span>
    <span></span>
</div>

<header x-data="{
            mobileOpen: false,
            searchOpen: {{ request('search') ? 'true' : 'false' }},
            openSearch() {
                this.searchOpen = true;
                this.$nextTick(() => {
                    if (this.$refs.navSearchInput) {
                        this.$refs.navSearchInput.focus();
                    }
                });
            },
            closeSearch() {
                this.searchOpen = false;
            }
        }"
        @keydown.escape.window="closeSearch()"
        class="sticky top-0 z-50 pt-4 pb-2 px-4 pointer-events-none {{ $class }}">
    <div class="max-w-[1200px] mx-auto flex justify-center">
        {{-- Floating Capsule Pill Navbar --}}
        <nav class="pointer-events-auto relative w-full lg:w-auto inline-flex items-center justify-between lg:justify-start gap-2 h-[58px] p-[7px] rounded-full bg-white border border-[#DCE8E5] shadow-[0_8px_24px_rgba(15,38,35,0.08)] transition-all duration-300 ease-[cubic-bezier(.22,1,.36,1)]">

            {{-- LEFT: Plain Helavio Wordmark --}}
            <a href="{{ Auth::check() ? route('dashboard') : route('home') }}"
               title="Helavio"
               aria-label="Helavio Beranda"
               class="inline-flex items-center pl-4 sm:pl-5 pr-2 shrink-0 hover:opacity-85 transition">
                <span class="font-brand text-[20px] leading-none text-[#0B6357] tracking-tight">Helavio</span>
            </a>

            {{-- CENTER: Clean Navigation Links (Desktop) --}}
            <div class="hidden lg:flex items-center gap-6 px-5 text-[13.5px] font-medium">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="transition {{ $isHome ? 'text-[#0B6357] font-semibold' : 'text-[#0F2623]/80 hover:text-[#0B6357]' }}">
                        Beranda
                    </a>
                @else
                    <a href="{{ route('home') }}"
                       class="transition {{ $isHome ? 'text-[#0B6357] font-semibold' : 'text-[#0F2623]/80 hover:text-[#0B6357]' }}">
                        Beranda
                    </a>
                @endauth

                <a href="{{ route('articles.public.index') }}"
                   class="transition {{ $isArtikel ? 'text-[#0B6357] font-semibold' : 'text-[#0F2623]/80 hover:text-[#0B6357]' }}">
                    Artikel
                </a>

                @if(!$user || !$user->isApprovedDoctor())
                    <a href="{{ route('kalkulator.public.index') }}"
                       class="transition {{ $isKalkulator ? 'text-[#0B6357] font-semibold' : 'text-[#0F2623]/80 hover:text-[#0B6357]' }}">
                        Kalkulator
                    </a>
                @endif

                @auth
                    @if(!$user->isDokter() && !$user->isAdmin())
                        <a href="{{ route('keluhan.index') }}"
                           class="transition {{ $isKeluhan ? 'text-[#0B6357] font-semibold' : 'text-[#0F2623]/80 hover:text-[#0B6357]' }}">
                            Keluhan
                        </a>
                        <a href="{{ route('doctors.index') }}"
                           class="transition {{ $isDokter ? 'text-[#0B6357] font-semibold' : 'text-[#0F2623]/80 hover:text-[#0B6357]' }}">
                            Pilih Dokter
                        </a>
                    @elseif($user->isApprovedDoctor())
                        <a href="{{ route('dokter.keluhan') }}"
                           class="transition {{ $isDokterKeluhan ? 'text-[#0B6357] font-semibold' : 'text-[#0F2623]/80 hover:text-[#0B6357]' }}">
                            Keluhan Pasien
                        </a>
                        <a href="{{ route('dokter.premium') }}"
                           class="transition {{ $isDokterPremium ? 'text-[#0B6357] font-semibold' : 'text-[#0F2623]/80 hover:text-[#0B6357]' }}">
                            Layanan Premium
                        </a>
                        <a href="{{ route('doctor.withdrawals.index') }}"
                           class="transition {{ $isDokterWithdrawals ? 'text-[#0B6357] font-semibold' : 'text-[#0F2623]/80 hover:text-[#0B6357]' }}">
                            Penarikan
                        </a>
                    @elseif($user->isAdmin())
                        <a href="{{ route('admin.dashboard') }}"
                           class="text-[#0F2623]/80 hover:text-[#0B6357] transition">
                            Admin Panel
                        </a>
                    @endif
                @endauth

                {{-- DROPDOWN KATEGORI --}}
                <div x-data="{ open: false }" class="relative" @click.away="open = false">
                    <button type="button" @click="open = !open"
                            class="inline-flex items-center gap-1 transition {{ $isKategori ? 'text-[#0B6357] font-semibold' : 'text-[#0F2623]/80 hover:text-[#0B6357]' }}">
                        Kategori
                        <svg class="w-3.5 h-3.5 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div x-show="open" x-cloak x-transition.origin.top.left
                         class="absolute left-0 top-full mt-4 z-[60] w-48 rounded-2xl bg-white border border-[#DCE8E5] py-1.5 shadow-[0_12px_28px_rgba(15,38,35,0.10)]">
                        @if($categoryItems->isNotEmpty())
                            @foreach($categoryItems as $category)
                                @php $isAct = $activeCategorySlug === $category->slug; @endphp
                                <a href="{{ route('categories.show', $category->slug) }}"
                                   class="block px-4 py-2 text-[13.5px] transition {{ $isAct ? 'bg-[#EDF5F3] text-[#0B6357] font-semibold' : 'text-[#425C57] hover:bg-[#F4F8F7] hover:text-[#0B6357]' }}">
                                    {{ $category->name }}
                                </a>
                            @endforeach
                        @else
                            @foreach($staticCategories as $cat)
                                <a href="{{ route('categories.show', $cat['slug']) }}"
                                   class="block px-4 py-2 text-[13.5px] text-[#425C57] hover:bg-[#F4F8F7] hover:text-[#0B6357] transition">
                                    {{ $cat['label'] }}
                                </a>
                            @endforeach
                        @endif
                        <div class="my-1 border-t border-[#DCE8E5]"></div>
                        <a href="{{ route('topics.all') }}"
                           class="block px-4 py-2 text-[13px] font-semibold text-[#0B6357] hover:bg-[#EDF5F3] transition">
                            Semua Panduan Topik
                        </a>
                    </div>
                </div>
            </div>

            {{-- RIGHT: Inline Expanding Search + Solid Capsule Pill CTA / User Menu (Desktop) --}}
            <div class="hidden lg:flex items-center gap-2 shrink-0">
                @if($showSearch && (!$user || !$user->isApprovedDoctor()))
                    <form action="{{ route('articles.public.index') }}"
                          method="GET"
                          @click.away="if (!($refs.navSearchInput && $refs.navSearchInput.value.trim())) closeSearch()"
                          :class="searchOpen
                              ? 'w-[252px] bg-[#F4F8F7] pl-3 pr-1.5 gap-1.5'
                              : 'w-9 bg-transparent hover:bg-[#EDF5F3] px-0 justify-center'"
                          class="flex items-center h-[40px] rounded-full overflow-hidden transition-all duration-300 ease-[cubic-bezier(.22,1,.36,1)]">
                        <button type="button"
                                @click="searchOpen ? ($refs.navSearchInput.value.trim() ? $el.closest('form').submit() : $refs.navSearchInput.focus()) : openSearch()"
                                aria-label="Cari artikel"
                                class="w-8 h-8 rounded-full flex items-center justify-center shrink-0 text-[#425C57] hover:text-[#0B6357] transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                            </svg>
                        </button>

                        <input x-ref="navSearchInput"
                               type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari artikel atau gejala..."
                               :tabindex="searchOpen ? 0 : -1"
                               :class="searchOpen ? 'w-full opacity-100' : 'w-0 opacity-0 pointer-events-none'"
                               class="bg-transparent border-0 p-0 text-[13px] text-[#0F2623] placeholder-[#6E8580] focus:ring-0 transition-opacity duration-200">

                        <button type="button"
                                x-show="searchOpen"
                                x-cloak
                                @click="if ($refs.navSearchInput) $refs.navSearchInput.value = ''; closeSearch()"
                                aria-label="Tutup pencarian"
                                class="w-7 h-7 rounded-full flex items-center justify-center shrink-0 text-[#6E8580] hover:bg-[#DCECE8] hover:text-[#0F2623] transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </form>
                @endif

                @auth
                    <div x-data="{ open: false }" class="relative" @click.away="open = false">
                        <button type="button" @click="open = !open"
                                class="inline-flex items-center gap-2 h-[44px] max-w-[220px] px-5 rounded-full bg-[#0B6357] hover:bg-[#09544A] text-white text-[13.5px] font-semibold transition">
                            <span class="truncate">{{ $user->name }}</span>
                            @if($user->hasActivePremium())
                                <span class="shrink-0 rounded-full bg-[#FFF7E6] px-2 py-0.5 text-[10px] font-bold text-[#92400E]">Plus</span>
                            @endif
                            <svg class="w-3.5 h-3.5 text-white/80 shrink-0 transition-transform" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 9-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="open" x-cloak x-transition.origin.top.right
                             class="absolute right-0 top-full mt-3 z-[70] w-52 rounded-2xl bg-white border border-[#DCE8E5] py-1.5 shadow-[0_12px_28px_rgba(15,38,35,0.10)]">
                            <a href="{{ route('profile.edit') }}"
                               class="block px-4 py-2 text-[13.5px] text-[#425C57] hover:bg-[#F4F8F7] hover:text-[#0B6357] transition">
                                Profil & Tersimpan
                            </a>
                            @if(!$user->isDokter() && !$user->isAdmin())
                                <a href="{{ route('ai-assistant.index') }}"
                                   class="block px-4 py-2 text-[13.5px] text-[#425C57] hover:bg-[#F4F8F7] hover:text-[#0B6357] transition">
                                    Asisten AI
                                </a>
                                <a href="{{ route('premium.register') }}"
                                   class="block px-4 py-2 text-[13.5px] text-[#425C57] hover:bg-[#F4F8F7] hover:text-[#0B6357] transition">
                                    Helavio Plus
                                </a>
                            @elseif($user->isApprovedDoctor())
                                <a href="{{ route('doctor.articles.index') }}"
                                   class="block px-4 py-2 text-[13.5px] text-[#425C57] hover:bg-[#F4F8F7] hover:text-[#0B6357] transition">
                                    Kelola Artikel
                                </a>
                                <a href="{{ route('doctor.withdrawals.index') }}"
                                   class="block px-4 py-2 text-[13.5px] text-[#425C57] hover:bg-[#F4F8F7] hover:text-[#0B6357] transition">
                                    Saldo & Penarikan
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" class="mt-1 pt-1 border-t border-[#DCE8E5]">
                                @csrf
                                <button type="submit" class="w-full px-4 py-2 text-left text-[13.5px] font-medium text-[#DC2626] hover:bg-[#FEF2F2] transition">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3.5 py-2 text-[13.5px] font-medium text-[#0F2623]/80 hover:text-[#0B6357] transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center justify-center h-[44px] px-5 rounded-full bg-[#0B6357] hover:bg-[#09544A] text-white text-[13.5px] font-semibold transition">
                        Daftar Gratis
                    </a>
                @endauth
            </div>

            {{-- MOBILE MENU BUTTON --}}
            <button type="button" @click="mobileOpen = !mobileOpen"
                    class="lg:hidden w-[44px] h-[44px] rounded-full bg-[#EDF5F3] text-[#0B6357] flex items-center justify-center shrink-0"
                    aria-label="Toggle menu">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </nav>
    </div>

    {{-- MOBILE COLLAPSED FLOATING PANEL --}}
    <div x-show="mobileOpen" x-cloak x-transition.origin.top
         class="lg:hidden pointer-events-auto max-w-[1200px] mx-auto mt-2.5 rounded-[22px] bg-white border border-[#DCE8E5] p-3 shadow-[0_12px_28px_rgba(15,38,35,0.10)] space-y-1 text-sm">
        @if($showSearch && (!$user || !$user->isApprovedDoctor()))
            <form action="{{ route('articles.public.index') }}" method="GET" class="pb-2 mb-2 border-b border-[#DCE8E5]">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari artikel..."
                       class="w-full h-10 rounded-full bg-[#F4F8F7] border border-[#DCE8E5] px-4 text-[13px] text-[#0F2623] placeholder-[#6E8580] focus:border-[#0B6357] focus:ring-0">
            </form>
        @endif
        <a href="{{ Auth::check() ? route('dashboard') : route('home') }}" class="block px-3.5 py-2 rounded-xl font-medium {{ $isHome ? 'bg-[#EDF5F3] text-[#0B6357]' : 'text-[#425C57]' }}">Beranda</a>
        <a href="{{ route('articles.public.index') }}" class="block px-3.5 py-2 rounded-xl font-medium {{ $isArtikel ? 'bg-[#EDF5F3] text-[#0B6357]' : 'text-[#425C57]' }}">Artikel</a>
        <a href="{{ route('kalkulator.public.index') }}" class="block px-3.5 py-2 rounded-xl font-medium {{ $isKalkulator ? 'bg-[#EDF5F3] text-[#0B6357]' : 'text-[#425C57]' }}">Kalkulator BMI</a>
        <a href="{{ route('topics.all') }}" class="block px-3.5 py-2 rounded-xl font-medium {{ $isKategori ? 'bg-[#EDF5F3] text-[#0B6357]' : 'text-[#425C57]' }}">Panduan Topik</a>
        @auth
            @if(!$user->isDokter() && !$user->isAdmin())
                <a href="{{ route('keluhan.index') }}" class="block px-3.5 py-2 rounded-xl font-medium text-[#425C57]">Keluhan</a>
                <a href="{{ route('doctors.index') }}" class="block px-3.5 py-2 rounded-xl font-medium text-[#425C57]">Pilih Dokter</a>
                <a href="{{ route('ai-assistant.index') }}" class="block px-3.5 py-2 rounded-xl font-medium text-[#0B6357]">Asisten AI</a>
            @elseif($user->isApprovedDoctor())
                <a href="{{ route('dokter.keluhan') }}" class="block px-3.5 py-2 rounded-xl font-medium text-[#425C57]">Keluhan Pasien</a>
                <a href="{{ route('dokter.premium') }}" class="block px-3.5 py-2 rounded-xl font-medium text-[#425C57]">Layanan Premium</a>
                <a href="{{ route('doctor.withdrawals.index') }}" class="block px-3.5 py-2 rounded-xl font-medium text-[#425C57]">Penarikan Saldo</a>
            @endif
            <div class="pt-2 mt-2 border-t border-[#DCE8E5] flex items-center justify-between px-3.5">
                <a href="{{ route('profile.edit') }}" class="font-semibold text-[#0F2623]">{{ $user->name }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs font-semibold text-[#DC2626]">Keluar</button>
                </form>
            </div>
        @else
            <div class="pt-2 mt-2 border-t border-[#DCE8E5] flex gap-2">
                <a href="{{ route('login') }}" class="flex-1 text-center py-2.5 rounded-full border border-[#DCE8E5] font-semibold text-[#0F2623]">Masuk</a>
                <a href="{{ route('register') }}" class="flex-1 text-center py-2.5 rounded-full bg-[#0B6357] font-semibold text-white">Daftar Gratis</a>
            </div>
        @endauth
    </div>
</header>
