<section class="space-y-4">
    <header>
        <h3 class="text-[16px] font-bold text-[#0F2623]">Perbarui Kata Sandi</h3>
        <p class="mt-1 text-[13px] text-[#6E8580]">
            Gunakan kombinasi kata sandi yang kuat untuk melindungi data kesehatan dan aktivitas Anda.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Kata Sandi Saat Ini</label>
            <input
                id="update_password_current_password"
                name="current_password"
                type="password"
                autocomplete="current-password"
                class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
            />
            @if ($errors->updatePassword->has('current_password'))
                <p class="mt-1 text-[12px] text-[#DC2626]">{{ $errors->updatePassword->first('current_password') }}</p>
            @endif
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="update_password_password" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Kata Sandi Baru</label>
                <input
                    id="update_password_password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                />
                @if ($errors->updatePassword->has('password'))
                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $errors->updatePassword->first('password') }}</p>
                @endif
            </div>

            <div>
                <label for="update_password_password_confirmation" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Konfirmasi Kata Sandi</label>
                <input
                    id="update_password_password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                />
                @if ($errors->updatePassword->has('password_confirmation'))
                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $errors->updatePassword->first('password_confirmation') }}</p>
                @endif
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-4 pt-1">
            <button type="submit" class="inline-flex items-center justify-center rounded-[12px] bg-[#0B6357] px-5 py-2.5 text-[13.5px] font-semibold text-white transition hover:bg-[#09544A]">
                Simpan Kata Sandi
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2500)"
                    class="text-[13px] font-semibold text-[#15803D]"
                >Kata sandi berhasil diperbarui.</p>
            @endif
        </div>
    </form>
</section>
