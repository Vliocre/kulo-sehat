<section>
    <header>
        <h2 class="text-[18px] font-bold text-[#0F2623]">Data Pribadi</h2>
        <p class="mt-1 text-[13px] text-[#6E8580]">
            Perbarui identitas untuk sinkronisasi konsultasi dan rekam medis.
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
        @csrf
        @method('patch')

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="profile-name" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Nama Lengkap</label>
                <input
                    id="profile-name"
                    type="text"
                    name="name"
                    required
                    value="{{ old('name', $user->name) }}"
                    class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                >
                @error('name')
                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="profile-email" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Email</label>
                <input
                    id="profile-email"
                    type="email"
                    name="email"
                    required
                    value="{{ old('email', $user->email) }}"
                    class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                >
                @error('email')
                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="profile-phone" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Nomor WhatsApp</label>
                <input
                    id="profile-phone"
                    type="text"
                    name="phone"
                    maxlength="50"
                    placeholder="Contoh: 085922069016"
                    value="{{ old('phone', $user->phone) }}"
                    class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                >
                @error('phone')
                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="profile-age" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Usia (tahun)</label>
                <input
                    id="profile-age"
                    type="number"
                    name="age"
                    min="0"
                    placeholder="Contoh: 24"
                    value="{{ old('age', $user->age) }}"
                    class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                >
                @error('age')
                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label for="profile-height" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Tinggi Badan (cm)</label>
                <input
                    id="profile-height"
                    type="number"
                    name="height"
                    min="0"
                    step="any"
                    placeholder="Contoh: 170"
                    value="{{ old('height', $user->height) }}"
                    class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                >
                @error('height')
                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="profile-weight" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Berat Badan (kg)</label>
                <input
                    id="profile-weight"
                    type="number"
                    name="weight"
                    min="0"
                    step="any"
                    placeholder="Contoh: 65"
                    value="{{ old('weight', $user->weight) }}"
                    class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                >
                @error('weight')
                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>
        </div>

        @if($user->role === 'dokter')
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="profile-specialty" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Spesialis</label>
                    <input
                        id="profile-specialty"
                        type="text"
                        name="specialty"
                        maxlength="255"
                        value="{{ old('specialty', $user->specialty) }}"
                        placeholder="Contoh: Penyakit Dalam"
                        class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                    >
                    @error('specialty')
                        <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="profile-workplace" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Tempat Praktik</label>
                    <input
                        id="profile-workplace"
                        type="text"
                        name="workplace"
                        maxlength="255"
                        value="{{ old('workplace', $user->workplace) }}"
                        placeholder="Contoh: RS Umum Helavio"
                        class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                    >
                    @error('workplace')
                        <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="profile-about" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Tentang Dokter</label>
                <textarea
                    id="profile-about"
                    name="about"
                    rows="3"
                    maxlength="2000"
                    placeholder="Ringkasan pengalaman praktik dan fokus layanan medis Anda..."
                    class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                >{{ old('about', $user->about) }}</textarea>
                @error('about')
                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>
        @else
            <div>
                <label for="profile-about" class="mb-1.5 block text-[13px] font-semibold text-[#0F2623]">Riwayat Alergi Obat (Opsional)</label>
                <input
                    id="profile-about"
                    type="text"
                    name="about"
                    maxlength="2000"
                    value="{{ old('about', $user->about) }}"
                    placeholder="Tidak ada alergi obat yang diketahui"
                    class="w-full rounded-[12px] border border-[#DCE8E5] bg-[#F4F8F7] px-4 py-2.5 text-[14px] text-[#0F2623] placeholder-[#6E8580] transition focus:border-[#0B6357] focus:bg-white focus:ring-1 focus:ring-[#0B6357]"
                >
                @error('about')
                    <p class="mt-1 text-[12px] text-[#DC2626]">{{ $message }}</p>
                @enderror
            </div>
        @endif

        <div class="flex flex-wrap items-center gap-4 border-t border-[#DCE8E5] pt-5">
            <button type="submit" class="inline-flex items-center justify-center rounded-[12px] bg-[#0B6357] px-6 py-3 text-[14px] font-semibold text-white transition hover:bg-[#09544A]">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p class="text-[13px] font-semibold text-[#15803D]">
                    Perubahan tersimpan.
                </p>
            @elseif($user->updated_at)
                <p class="text-[12.5px] text-[#6E8580]">
                    Terakhir diperbarui {{ $user->updated_at->translatedFormat('d M Y') }}
                </p>
            @endif
        </div>
    </form>
</section>
