@php
    $user = Auth::user();
    $isDoctor = $user && $user->isApprovedDoctor();

    $featurePills = [
        [
            'label' => 'Chat Dokter',
            'icon' => asset('images/figma/features/pesan.svg'),
            'href' => $isDoctor ? route('dokter.premium') : ($user ? route('doctors.index') : route('login')),
        ],
        [
            'label' => 'Asisten AI',
            'icon' => asset('images/figma/features/alice.svg'),
            'href' => $user ? route('ai-assistant.index') : route('login'),
        ],
        [
            'label' => 'Peta Faskes',
            'icon' => asset('images/figma/features/faskes.svg'),
            'href' => $user ? route('dashboard') . '#peta-faskes' : route('home') . '#peta-faskes',
        ],
        [
            'label' => 'Kalkulator BMI',
            'icon' => asset('images/figma/features/bmi.svg'),
            'href' => route('kalkulator.public.index'),
        ],
        [
            'label' => 'Panduan Topik',
            'icon' => asset('images/figma/features/panduan.svg'),
            'href' => $user ? route('topics.all') : route('login'),
        ],
        [
            'label' => 'Artikel Sehat',
            'icon' => asset('images/figma/features/artikel.svg'),
            'href' => $user ? route('articles.public.index') : route('login'),
        ],
    ];
@endphp

<footer class="relative mt-16 overflow-hidden">
    {{-- Sweeping Deep Teal Wave Top (harmonizes with dark teal hero/CTA) --}}
    <div class="w-full leading-none text-[#09544A] pointer-events-none select-none" aria-hidden="true">
        <svg viewBox="0 0 1440 80" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-full h-[44px] sm:h-[64px] lg:h-[80px] block" preserveAspectRatio="none">
            <path d="M0 32C240 -10 490 -4 760 28C1030 60 1245 58 1440 16V80H0V32Z" fill="currentColor"/>
        </svg>
    </div>

    <div class="bg-[#09544A] text-white pt-6 pb-10">
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8">

                {{-- LEFT COLUMN: Brand + 6 Feature Pills + Borderless App Promo + Contact --}}
                <div class="lg:col-span-5 space-y-6">
                    {{-- Plain Helavio Brand Wordmark --}}
                    <a href="{{ $user ? route('dashboard') : route('home') }}" class="inline-flex items-center hover:opacity-90 transition">
                        <span class="font-brand text-[28px] leading-none text-white tracking-tight">Helavio</span>
                    </a>

                    {{-- 6 Borderless Pill Feature Shortcuts with Exact Figma SVGs --}}
                    <div class="flex flex-wrap gap-2.5 max-w-[400px]">
                        @foreach($featurePills as $pill)
                            <a href="{{ $pill['href'] }}"
                               class="inline-flex items-center gap-2 rounded-full bg-[#0E695D] hover:bg-[#137C6E] pl-1.5 pr-3.5 py-1.5 text-[12.5px] font-semibold text-white transition">
                                <span class="w-6 h-6 rounded-full bg-white flex items-center justify-center shrink-0">
                                    <img src="{{ $pill['icon'] }}" alt="" class="w-4 h-4 object-contain">
                                </span>
                                <span>{{ $pill['label'] }}</span>
                            </a>
                        @endforeach
                    </div>

                    {{-- Borderless Editorial App Download Strip (no stroke/outline, tailored 10px corners) --}}
                    <a href="https://github.com/Vliocre/kulo-sehat/releases"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="block max-w-[380px] rounded-[10px] bg-[#063E37] hover:bg-[#05352F] px-5 py-4 transition group">
                        <div class="flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <p class="text-[11.5px] font-semibold uppercase tracking-[0.08em] text-[#8CD3C4]">Sehat Dari Mana Saja</p>
                                <p class="mt-0.5 text-[15px] font-bold text-white leading-snug">Unduh Aplikasi Helavio</p>
                                <p class="mt-1 text-[12px] text-[#B8DFD6]">Sinkron akun, Asisten AI &amp; chat dokter</p>
                            </div>
                            <span class="shrink-0 inline-flex items-center gap-1.5 rounded-[8px] bg-white px-3.5 py-2 text-[12px] font-bold text-[#09544A] group-hover:bg-[#E6F4F1] transition">
                                Unduh
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/>
                                </svg>
                            </span>
                        </div>
                    </a>

                    {{-- Direct Contact --}}
                    <div class="space-y-2 pt-1 text-[13px] text-[#C4E4DC]">
                        <a href="mailto:support@helavio.my.id" class="flex items-center gap-2.5 hover:text-white transition">
                            <svg class="w-4 h-4 text-[#8CD3C4] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <span>support@helavio.my.id</span>
                        </a>
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 text-[#8CD3C4] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.6 9h16.8M3.6 15h16.8M12 3a14 14 0 010 18M12 3a14 14 0 000 18"/>
                            </svg>
                            <span>helavio.my.id</span>
                        </div>
                    </div>
                </div>

                {{-- RIGHT 3 LINK COLUMNS --}}
                <div class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-3 gap-8 pt-2">
                    <div>
                        <h4 class="text-[11.5px] font-bold uppercase tracking-[0.12em] text-[#8CD3C4] mb-4">
                            Bantuan &amp; Panduan
                        </h4>
                        <ul class="space-y-2.5 text-[13.5px] text-[#DCEFE9]">
                            <li><a href="{{ $user ? route('ai-assistant.index') : route('login') }}" class="hover:text-white transition">Asisten AI</a></li>
                            <li><a href="{{ $user ? route('topics.all') : route('login') }}" class="hover:text-white transition">Panduan Penyakit</a></li>
                            <li><a href="{{ route('kalkulator.public.index') }}" class="hover:text-white transition">Kalkulator BMI</a></li>
                            <li><a href="{{ $user ? route('dashboard') . '#peta-faskes' : route('home') . '#peta-faskes' }}" class="hover:text-white transition">Peta Faskes Terdekat</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-[11.5px] font-bold uppercase tracking-[0.12em] text-[#8CD3C4] mb-4">
                            Helavio
                        </h4>
                        <ul class="space-y-2.5 text-[13.5px] text-[#DCEFE9]">
                            <li><a href="{{ $user ? route('dashboard') : route('home') }}" class="hover:text-white transition">Beranda</a></li>
                            <li><a href="{{ $user ? route('articles.public.index') : route('login') }}" class="hover:text-white transition">Artikel Kesehatan</a></li>
                            <li><a href="{{ $user && !$isDoctor ? route('keluhan.index') : ($isDoctor ? route('dokter.keluhan') : route('login')) }}" class="hover:text-white transition">Keluhan Kesehatan</a></li>
                            <li><a href="{{ $user && !$isDoctor ? route('doctors.index') : ($isDoctor ? route('dokter.premium') : route('login')) }}" class="hover:text-white transition">Konsultasi Dokter</a></li>
                            <li><a href="{{ $user && !$isDoctor ? route('premium.register') : route('login') }}" class="hover:text-white transition">Helavio Plus</a></li>
                            @auth
                                <li><a href="{{ route('profile.edit') }}" class="hover:text-white transition">Profil &amp; Tersimpan</a></li>
                            @endauth
                        </ul>
                    </div>

                    <div class="col-span-2 sm:col-span-1">
                        <h4 class="text-[11.5px] font-bold uppercase tracking-[0.12em] text-[#8CD3C4] mb-4">
                            Akun &amp; Tim Medis
                        </h4>
                        <ul class="space-y-2.5 text-[13.5px] text-[#DCEFE9]">
                            @guest
                                <li><a href="{{ route('login') }}" class="hover:text-white transition">Masuk Akun</a></li>
                                <li><a href="{{ route('register') }}" class="hover:text-white transition">Daftar Pasien</a></li>
                                <li><a href="{{ route('register') }}?role=dokter" class="hover:text-white transition">Gabung Tim Dokter</a></li>
                            @else
                                @if($isDoctor)
                                    <li><a href="{{ route('doctor.articles.index') }}" class="hover:text-white transition">Kelola Artikel</a></li>
                                    <li><a href="{{ route('doctor.withdrawals.index') }}" class="hover:text-white transition">Saldo &amp; Penarikan</a></li>
                                @else
                                    <li><a href="{{ route('profile.saved-articles') }}" class="hover:text-white transition">Artikel Tersimpan</a></li>
                                    <li><a href="{{ route('profile.symptoms') }}" class="hover:text-white transition">Topik Tersimpan</a></li>
                                @endif
                            @endguest
                            <li><a href="{{ route('categories.show', 'dewasa') }}" class="hover:text-white transition">Panduan Dewasa</a></li>
                            <li><a href="{{ route('categories.show', 'bayi') }}" class="hover:text-white transition">Panduan Bayi</a></li>
                        </ul>
                    </div>
                </div>

            </div>

            {{-- Bottom Bar --}}
            <div class="mt-10 pt-6 border-t border-white/15 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-[12px] text-[#A4D2C7]">
                <p>&copy; {{ date('Y') }} Helavio. Seluruh hak cipta dilindungi.</p>
                <p>Informasi kesehatan awal bukan pengganti pemeriksaan dokter. Dalam kondisi darurat, segera menuju IGD.</p>
            </div>
        </div>
    </div>
</footer>
