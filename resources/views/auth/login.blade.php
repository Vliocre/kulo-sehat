<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk - Helavio</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important;}</style>
</head>
<body class="font-sans antialiased bg-[#F4F8F7] text-[#0F2623]">
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-[39%_61%]">

        {{-- Left Solid Teal Brand Panel --}}
        <div class="bg-[#0B6357] text-white flex flex-col justify-between px-8 py-9 sm:px-12 lg:px-14 lg:py-12">
            <div>
                <a href="{{ route('home') }}" class="font-brand text-[26px] leading-none text-white tracking-tight">
                    Helavio
                </a>
            </div>

            <div class="my-10 lg:my-0 max-w-[380px]">
                <h1 class="text-[32px] sm:text-[40px] font-bold leading-[1.14] tracking-[-0.02em] text-white">
                    Masuk ke ruang kesehatanmu.
                </h1>
                <p class="mt-4 text-[15px] leading-[1.6] text-white/80">
                    Akses riwayat konsultasi, hasil BMI, dan ringkasan Alice AI dari satu akun.
                </p>

                <ul class="mt-8 space-y-3.5 text-[14px] text-white/90">
                    <li class="flex items-start gap-2.5">
                        <span class="mt-2 h-1.5 w-1.5 rounded-full bg-white shrink-0"></span>
                        <span>Riwayat keluhan dan foto gejala tersimpan rapi</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-2 h-1.5 w-1.5 rounded-full bg-white shrink-0"></span>
                        <span>Terhubung dengan dokter terverifikasi STR</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="mt-2 h-1.5 w-1.5 rounded-full bg-white shrink-0"></span>
                        <span>Tersinkron otomatis dengan aplikasi mobile Helavio</span>
                    </li>
                </ul>
            </div>

            <p class="text-[12px] text-white/65">
                &copy; {{ date('Y') }} Helavio Indonesia
            </p>
        </div>

        {{-- Right Form Canvas with Animated Green Aurora --}}
        <div class="relative overflow-hidden bg-[#F4F8F7] flex items-center justify-center px-5 py-10 sm:px-10">
            <div class="helavio-aurora helavio-aurora--pane" aria-hidden="true">
                <span></span>
                <span></span>
                <span></span>
            </div>

            <div class="relative z-10 w-full max-w-[440px] bg-white rounded-[20px] p-7 sm:p-9">
                <div>
                    <h2 class="text-[24px] font-bold text-[#0F2623] tracking-[-0.015em]">Masuk ke Helavio</h2>
                    <p class="mt-1 text-[13.5px] text-[#6E8580]">Gunakan email dan kata sandi yang terdaftar.</p>
                </div>

                <x-auth-session-status class="mt-4 rounded-[10px] bg-[#EDF5F3] px-3.5 py-2.5 text-[13px] font-medium text-[#0B6357]" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-[13px] font-semibold text-[#0F2623] mb-1.5">Email</label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               required
                               autofocus
                               autocomplete="username"
                               class="helavio-input" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    {{-- Kata Sandi --}}
                    <div x-data="{ show: false }">
                        <label for="password" class="block text-[13px] font-semibold text-[#0F2623] mb-1.5">Kata Sandi</label>
                        <div class="relative">
                            <input id="password"
                                   :type="show ? 'text' : 'password'"
                                   type="password"
                                   name="password"
                                   placeholder="••••••••"
                                   required
                                   autocomplete="current-password"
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

                    {{-- Role Selection (Required for Pengguna/Dokter, Optional/Empty for Admin) --}}
                    <div>
                        <div class="mb-1.5 flex items-center justify-between gap-2">
                            <span class="text-[13px] font-semibold text-[#0F2623]">Masuk sebagai</span>
                            <button type="button"
                                    id="clear-role"
                                    class="text-[12px] font-medium text-[#6E8580] hover:text-[#0B6357] transition">
                                Kosongkan pilihan
                            </button>
                        </div>
                        <div class="grid grid-cols-2 gap-1 rounded-[12px] bg-[#EDF5F3] p-1">
                            <label class="cursor-pointer">
                                <input type="radio"
                                       name="role"
                                       value="pengguna"
                                       class="sr-only peer"
                                       {{ old('role') === 'pengguna' ? 'checked' : '' }}>
                                <span class="flex items-center justify-center rounded-[9px] py-2 text-[13px] font-medium text-[#425C57] peer-checked:bg-white peer-checked:text-[#0B6357] peer-checked:font-semibold transition">
                                    Pasien / Pengguna
                                </span>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio"
                                       name="role"
                                       value="dokter"
                                       class="sr-only peer"
                                       {{ old('role') === 'dokter' ? 'checked' : '' }}>
                                <span class="flex items-center justify-center rounded-[9px] py-2 text-[13px] font-medium text-[#425C57] peer-checked:bg-white peer-checked:text-[#0B6357] peer-checked:font-semibold transition">
                                    Dokter
                                </span>
                            </label>
                        </div>
                        <x-input-error :messages="$errors->get('role')" class="mt-1.5" />
                    </div>

                    {{-- Ingat saya & Lupa sandi --}}
                    <div class="flex items-center justify-between pt-0.5">
                        <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                            <input id="remember_me"
                                   type="checkbox"
                                   name="remember"
                                   class="h-4 w-4 rounded border-[#DCE8E5] text-[#0B6357] focus:ring-[#0B6357]">
                            <span class="text-[13px] text-[#425C57]">Ingat saya</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-[13px] font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                                Lupa sandi?
                            </a>
                        @endif
                    </div>

                    {{-- Submit Button --}}
                    <button type="submit"
                            class="w-full rounded-[10px] bg-[#0B6357] py-3 text-[14px] font-semibold text-white hover:bg-[#09544A] transition">
                        Masuk
                    </button>

                    {{-- Google OAuth --}}
                    <div class="flex items-center gap-3 py-1">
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
                        <span>Masuk dengan Google</span>
                    </a>

                    <p class="text-center text-[13px] text-[#6E8580] pt-1">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-[#0B6357] hover:text-[#09544A] transition">
                            Daftar di sini
                        </a>
                    </p>
                </form>

                {{-- Doctor Account Quiet Note --}}
                <div class="mt-6 rounded-[12px] bg-[#EDF5F3] px-4 py-3.5">
                    <p class="text-[12.5px] font-bold text-[#0B6357]">Akun Dokter</p>
                    <p class="mt-1 text-[12px] leading-[1.55] text-[#425C57]">
                        Dokter baru dapat masuk setelah nomor STR dan izin praktik diverifikasi oleh tim Helavio.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const clearRoleButton = document.getElementById('clear-role');
            const roleInputs = document.querySelectorAll('input[name="role"]');

            if (!clearRoleButton || roleInputs.length === 0) {
                return;
            }

            clearRoleButton.addEventListener('click', function () {
                roleInputs.forEach(function (input) {
                    input.checked = false;
                });
            });
        });
    </script>
</body>
</html>
