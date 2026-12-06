@php
    $showTrigger = $showTrigger ?? true;
@endphp

<section>
    @if($showTrigger)
        <div class="space-y-4">
            <header>
                <h3 class="text-[16px] font-bold text-[#0F2623]">Hapus Akun</h3>
                <p class="mt-1 text-[13px] text-[#6E8580]">
                    Menghapus akun akan menghilangkan seluruh data dan riwayat aktivitas Anda secara permanen.
                </p>
            </header>

            <button
                type="button"
                class="inline-flex items-center justify-center rounded-[12px] border border-[#FECACA] bg-[#FEF2F2] px-5 py-2.5 text-[13.5px] font-semibold text-[#DC2626] transition hover:bg-[#FEE2E2]"
                x-data=""
                x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            >
                Hapus Akun Saya
            </button>
        </div>
    @endif

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="space-y-5 p-6 sm:p-7">
            @csrf
            @method('delete')

            <div>
                <h2 class="text-[19px] font-bold text-[#0F2623]">
                    Yakin ingin menghapus akun?
                </h2>
                <p class="mt-1.5 text-[13.5px] leading-relaxed text-[#425C57]">
                    Tindakan ini tidak dapat dibatalkan. Masukkan kata sandi Anda untuk mengonfirmasi penghapusan permanen akun beserta semua data terkait.
                </p>
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Kata Sandi</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#DC2626] focus:bg-white focus:ring-1 focus:ring-[#DC2626]"
                    placeholder="Masukkan kata sandi Anda"
                />
                @if ($errors->userDeletion->has('password'))
                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $errors->userDeletion->first('password') }}</p>
                @endif
            </div>

            <div class="flex flex-wrap items-center justify-end gap-2.5 pt-2">
                <button
                    type="button"
                    class="rounded-[12px] bg-[#F4F8F7] px-5 py-2.5 text-[13.5px] font-semibold text-[#425C57] transition hover:bg-[#EDF5F3]"
                    x-on:click="$dispatch('close')"
                >
                    Batalkan
                </button>
                <button
                    type="submit"
                    class="rounded-[12px] bg-[#DC2626] px-5 py-2.5 text-[13.5px] font-semibold text-white transition hover:bg-[#B91C1C]"
                >
                    Hapus Permanen
                </button>
            </div>
        </form>
    </x-modal>
</section>
