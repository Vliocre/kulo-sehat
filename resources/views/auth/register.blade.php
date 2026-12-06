<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Daftar Akun - Helavio</title>

    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important;}</style>
</head>
<body class="font-sans antialiased bg-[#F4F8F7] text-[#0F2623]">
    @php
        $initialRole = old('role', request('role') === 'dokter' ? 'dokter' : 'pengguna');
    @endphp

    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-[35%_65%]">

        {{-- Left Solid Teal Brand Panel --}}
        <div class="bg-[#0B6357] text-white flex flex-col justify-between px-8 py-9 sm:px-12 lg:px-12 lg:py-12">
            <div>
                <a href="{{ route('home') }}" class="font-brand text-[26px] leading-none text-white tracking-tight">
                    Helavio
                </a>
            </div>

            <div class="my-10 lg:my-0 max-w-[360px]">
                <h1 class="text-[32px] sm:text-[38px] font-bold leading-[1.15] tracking-[-0.02em] text-white">
                    Buat akun untuk layanan kesehatan terpadu.
                </h1>
                <p class="mt-4 text-[14.5px] leading-[1.6] text-white/80">
                    Pilih peran sebagai pasien untuk konsultasi harian, atau dokter untuk bergabung dalam jejaring medis terverifikasi.
                </p>

                <ul class="mt-8 space-y-3.5 text-[13.5px] text-white/90">
                    <li class="flex items-start gap-2.5">
                        <span class="mt-2 h-1.5 w-1.5 rounded-full bg-white shrink-0"></span>
                        <span>Pendaftaran gratis untuk pengguna umum</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-2 h-1.5 w-1.5 rounded-full bg-white shrink-0"></span>
                        <span>Proteksi keamanan Cloudflare Turnstile</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-2 h-1.5 w-1.5 rounded-full bg-white shrink-0"></span>
                        <span>Verifikasi STR resmi untuk akun dokter</span>
                    </li>
                </ul>
            </div>

            <p class="text-[12px] text-white/65">
                &copy; {{ date('Y') }} Helavio Indonesia
            </p>
        </div>

        {{-- Right Registration Canvas with Animated Green Aurora --}}
        <div class="relative overflow-hidden bg-[#F4F8F7] flex items-center justify-center px-5 py-10 sm:px-10">
            <div class="helavio-aurora helavio-aurora--pane" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div x-data="{ role: '{{ $initialRole }}' }"
                 class="relative z-10 w-full max-w-[590px] bg-white rounded-[20px] p-7 sm:p-9">
                <div>
                    <h2 class="text-[24px] font-bold text-[#0F2623] tracking-[-0.015em]">Buat Akun Baru</h2>
                    <p class="mt-1 text-[13.5px] text-[#6E8580]">Lengkapi data di bawah ini untuk mulai menggunakan Helavio.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
                    @csrf

                    {{-- 2-Segment Role Toggle --}}
                    <div>
                        <div class="grid grid-cols-2 gap-1 rounded-[12px] bg-[#EDF5F3] p-1">
                            <label class="cursor-pointer">
                                <input type="radio"
                                       name="role"
                                       value="pengguna"
                                       x-model="role"
                                       class="sr-only"
                                       {{ $initialRole === 'pengguna' ? 'checked' : '' }}>
                                <span :class="role === 'pengguna' ? 'bg-white text-[#0B6357] font-semibold' : 'text-[#425C57] font-medium hover:text-[#0F2623]'"
                                      class="flex items-center justify-center rounded-[9px] py-2.5 px-3 text-[13px] text-center transition">
                                    Pasien / Pengguna
                                </span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio"
                                       name="role"
                                       value="dokter"
                                       x-model="role"
                                       class="sr-only"
                                       {{ $initialRole === 'dokter' ? 'checked' : '' }}>
                                <span :class="role === 'dokter' ? 'bg-white text-[#0B6357] font-semibold' : 'text-[#425C57] font-medium hover:text-[#0F2623]'"
                                      class="flex items-center justify-center rounded-[9px] py-2.5 px-3 text-[13px] text-center transition">
                                    Dokter (Perlu Verifikasi)
                                </span>
                            </label>
                        </div>
                        <x-input-error :messages="$errors->get('role')" class="mt-1.5" />
                    </div>

                    {{-- Row 1: Nama Lengkap & Email --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-[13px] font-semibold text-[#0F2623] mb-1.5">Nama Lengkap</label>
                            <input id="name"
                                   type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   placeholder="Raka Pratama"
                                   required
                                   autofocus
                                   autocomplete="name"
                                   class="helavio-input" />
                            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                        </div>

                        <div>
                            <label for="email" class="block text-[13px] font-semibold text-[#0F2623] mb-1.5">Email</label>
                            <input id="email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   placeholder="raka@email.com"
                                   required
                                   autocomplete="username"
                                   class="helavio-input" />
                            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                        </div>
                    </div>

                    {{-- Row 2: Nomor Telepon & Tanggal Lahir (Optional profile metadata) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="phone" class="block text-[13px] font-semibold text-[#0F2623] mb-1.5">Nomor Telepon</label>
                            <input id="phone"
                                   type="tel"
                                   name="phone"
                                   value="{{ old('phone') }}"
                                   placeholder="0812 3456 7890"
                                   autocomplete="tel"
                                   class="helavio-input" />
                        </div>

                        <div>
                            <label for="birth_date" class="block text-[13px] font-semibold text-[#0F2623] mb-1.5">Tanggal Lahir</label>
                            <input id="birth_date"
                                   type="text"
                                   name="birth_date"
                                   value="{{ old('birth_date') }}"
                                   placeholder="14 / 05 / 1998"
                                   class="helavio-input" />
                        </div>
                    </div>

                    {{-- Conditional Doctor-Only Info & Verification Preparation --}}
                    <div x-show="role === 'dokter'" x-cloak
                         class="rounded-[12px] bg-[#EDF5F3] p-4 space-y-3">
                        <div>
                            <p class="text-[12.5px] font-bold text-[#0B6357]">Persiapan Verifikasi Dokter</p>
                            <p class="mt-1 text-[12px] leading-[1.55] text-[#425C57]">
                                Setelah klik Buat Akun, Anda akan diarahkan ke tahap verifikasi untuk mengisi Nomor IDI dan mengunggah berkas STR serta SIP (PDF/JPG/PNG, maks. 4MB).
                            </p>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="doctor_specialty_preview" class="block text-[12px] font-semibold text-[#0F2623] mb-1">Spesialisasi Klinik (Opsional)</label>
                                <input id="doctor_specialty_preview"
                                       type="text"
                                       name="specialty"
                                       value="{{ old('specialty') }}"
                                       placeholder="Dokter Umum / Sp.PD / Sp.A"
                                       class="helavio-input bg-white" />
                            </div>
                            <div>
                                <label for="doctor_idi_preview" class="block text-[12px] font-semibold text-[#0F2623] mb-1">Nomor IDI / STR (Disiapkan)</label>
                                <input id="doctor_idi_preview"
                                       type="text"
                                       name="idi_preview"
                                       value="{{ old('idi_preview') }}"
                                       placeholder="Akan diverifikasi pada langkah berikutnya"
                                       class="helavio-input bg-white" />
                            </div>
                        </div>
                    </div>

                    {{-- Row 3: Kata Sandi & Konfirmasi Kata Sandi --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div x-data="{ show: false }">
                            <label for="password" class="block text-[13px] font-semibold text-[#0F2623] mb-1.5">Kata Sandi</label>
                            <div class="relative">
                                <input id="password"
                                       :type="show ? 'text' : 'password'"
                                       type="password"
                                       name="password"
                                       placeholder="Minimal 8 karakter"
                                       required
                                       autocomplete="new-password"
                                       class="helavio-input pr-11" />
                                <button type="button"
                                        @click="show = !show"
                                        :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                        class="absolute inset-y-0 right-0 flex items-center justify-center w-10 text-[#6E8580] hover:text-[#0B6357] transition">
                                    <svg x-show="!show" class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg x-show="show" x-cloak class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587A3 3 0 0014.413 14.416M9.88 5.09A9.77 9.77 0 0112 4.875c6 0 9.75 7.125 9.75 7.125a18.2 18.2 0 01-3.16 4.19M6.23 6.23A18.3 18.3 0 002.25 12s3.75 7.125 9.75 7.125a9.7 9.7 0 004.12-.9"/>
                                    </svg>
                                </button>
                            </div>
                            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                        </div>

                        <div x-data="{ show: false }">
                            <label for="password_confirmation" class="block text-[13px] font-semibold text-[#0F2623] mb-1.5">Konfirmasi Kata Sandi</label>
                            <div class="relative">
                                <input id="password_confirmation"
                                       :type="show ? 'text' : 'password'"
                                       type="password"
                                       name="password_confirmation"
                                       placeholder="Ulangi kata sandi"
                                       required
                                       autocomplete="new-password"
                                       class="helavio-input pr-11" />
                                <button type="button"
                                        @click="show = !show"
                                        :aria-label="show ? 'Sembunyikan konfirmasi kata sandi' : 'Tampilkan konfirmasi kata sandi'"
                                        class="absolute inset-y-0 right-0 flex items-center justify-center w-10 text-[#6E8580] hover:text-[#0B6357] transition">
                                    <svg x-show="!show" class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.75-6.75 9.75-6.75S21.75 12 21.75 12s-3.75 6.75-9.75 6.75S2.25 12 2.25 12z"/>
                                        <circle cx="12" cy="12" r="3"/>
                                    </svg>
                                    <svg x-show="show" x-cloak class="w-[18px] h-[18px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.584 10.587A3 3 0 0014.413 14.416M9.88 5.09A9.77 9.77 0 0112 4.875c6 0 9.75 7.125 9.75 7.125a18.2 18.2 0 01-3.16 4.19M6.23 6.23A18.3 18.3 0 002.25 12s3.75 7.125 9.75 7.125a9.7 9.7 0 004.12-.9"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Terms Agreement --}}
                    <div class="pt-0.5">
                        <label for="terms_agreement" class="inline-flex items-start gap-2.5 cursor-pointer">
                            <input id="terms_agreement"
                                   type="checkbox"
                                   checked
                                   required
                                   class="mt-0.5 h-4 w-4 rounded border-[#DCE8E5] text-[#0B6357] focus:ring-[#0B6357]">
                            <span class="text-[12.5px] leading-snug text-[#425C57]">
                                Saya menyetujui Syarat &amp; Ketentuan serta Kebijakan Privasi Helavio.
                            </span>
                        </label>
                    </div>

                    {{-- Cloudflare Turnstile Widget --}}
                    <div class="rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-3.5">
                        <div class="flex justify-center overflow-x-auto">
                            <div class="cf-turnstile"
                                 data-sitekey="{{ config('services.turnstile.site_key') }}"
                                 data-response-field-name="turnstile_token"
                                 data-theme="light"
                                 data-action="register"></div>
                        </div>
                        <x-input-error :messages="$errors->get('turnstile_token')" class="mt-2 text-center" />
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit"
                            class="w-full rounded-[10px] bg-[#0B6357] py-3 text-[14px] font-semibold text-white hover:bg-[#09544A] transition">
                        Buat Akun
                    </button>

                    {{-- Google OAuth --}}
                    <div class="flex items-center gap-3 py-0.5">
                        <div class="h-px flex-1 bg-[#DCE8E5]"></div>
                        <span class="text-[11.5px] font-medium text-[#6E8580]">atau</span>
                        <div class="h-px flex-1 bg-[#DCE8E5]"></div>
                    </div>

                    <a href="{{ route('auth.google.redirect') }}"
                       class="inline-flex w-full items-center justify-center gap-2.5 rounded-[10px] border border-[#DCE8E5] bg-white px-4 py-2.5 text-[13.5px] font-semibold text-[#0F2623] hover:bg-[#F4F8F7] transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" aria-hidden="true">
                            <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.3h6.44a5.5 5.5 0 0 1-2.39 3.61v3h3.87c2.26-2.08 3.57-5.15 3.57-8.64Z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.93-2.91l-3.87-3a7.17 7.17 0 0 1-10.68-3.77H1.38v3.09A12 12 0 0 0 12 24Z"/>
                            <path fill="#FBBC05" d="M5.38 14.32a7.21 7.21 0 0 1 0-4.64V6.59H1.38a12 12 0 0 0 0 10.82l4-3.09Z"/>
                            <path fill="#EA4335" d="M12 4.75c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0A12 12 0 0 0 1.38 6.59l4 3.09A7.16 7.16 0 0 1 12 4.75Z"/>
                        </svg>
                        <span>Daftar dengan Google</span>
                    </a>

                    <p class="text-center text-[13px] text-[#6E8580] pt-1">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                            Masuk di sini
                        </a>
                    </p>
                </form>

                {{-- Bottom Quiet Doctor Note --}}
                <div class="mt-5 rounded-[12px] bg-[#EDF5F3] px-4 py-3.5">
                    <p class="text-[12.5px] font-bold text-[#0B6357]">Mendaftar sebagai dokter?</p>
                    <p class="mt-1 text-[12px] leading-[1.55] text-[#425C57]">
                        Pilih tab Dokter di atas untuk mengunggah nomor STR dan memilih spesialisasi klinik.
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
