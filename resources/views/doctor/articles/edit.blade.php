<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Artikel · Helavio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important;}</style>
</head>
<body class="min-h-screen bg-[#F4F8F7] font-sans antialiased text-[#0F2623]">

    <x-public-navbar :show-search="false" />

    <main class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0 py-8 space-y-6">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-[26px] sm:text-[28px] font-bold tracking-tight text-[#0F2623]">
                    Edit Artikel
                </h1>
                <p class="mt-1 text-[14px] text-[#6E8580]">
                    Perbarui konten edukasi yang sudah Anda publikasikan.
                </p>
            </div>
            <a href="{{ route('doctor.articles.index') }}"
               class="inline-flex items-center justify-center rounded-[10px] bg-white px-4 py-2 text-[13px] font-semibold text-[#425C57] hover:text-[#0B6357] transition w-fit">
                &larr; Kembali ke Daftar
            </a>
        </div>

        <section class="rounded-[20px] bg-white p-6 sm:p-8 max-w-4xl">
            @if ($errors->any())
                <div class="mb-6 rounded-[14px] bg-[#FEF2F2] px-5 py-3.5 text-[13.5px] text-[#DC2626]">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('doctor.articles.update', $article) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="block text-[13px] font-semibold text-[#425C57]">Judul Artikel</label>
                    <input type="text"
                           name="title"
                           id="title"
                           value="{{ old('title', $article->title) }}"
                           class="mt-1.5 block w-full rounded-[10px] border border-[#DCE8E5] bg-white px-3.5 py-2.5 text-[14px] text-[#0F2623] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357]"
                           required>
                </div>

                <div>
                    <label for="category_id" class="block text-[13px] font-semibold text-[#425C57]">Kategori</label>
                    <select name="category_id"
                            id="category_id"
                            class="mt-1.5 block w-full rounded-[10px] border border-[#DCE8E5] bg-white px-3.5 py-2.5 text-[14px] text-[#0F2623] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357]"
                            required>
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-[13px] font-semibold text-[#425C57]">Gambar Saat Ini</label>
                    @if ($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}"
                             alt="{{ $article->title }}"
                             class="mt-2 w-56 h-36 rounded-[14px] object-cover bg-[#E8F1EE]">
                    @else
                        <p class="mt-1.5 text-[13px] text-[#6E8580]">Belum ada gambar.</p>
                    @endif
                    <label for="image" class="mt-4 block text-[13px] font-semibold text-[#425C57]">Ubah Gambar</label>
                    <input type="file"
                           name="image"
                           id="image"
                           class="mt-1.5 block w-full rounded-[10px] border border-[#DCE8E5] bg-[#F4F8F7] px-3 py-2 text-[13px] text-[#425C57] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#EDF5F3] file:px-3 file:py-1.5 file:text-[12.5px] file:font-semibold file:text-[#0B6357] hover:file:bg-[#DCECE8]">
                </div>

                <div>
                    <label for="content" class="block text-[13px] font-semibold text-[#425C57]">Isi Artikel</label>
                    <textarea name="content"
                              id="content"
                              rows="10"
                              class="mt-1.5 block w-full rounded-[10px] border border-[#DCE8E5] bg-white px-3.5 py-3 text-[14px] leading-relaxed text-[#0F2623] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357]"
                              required>{{ old('content', $article->content) }}</textarea>
                </div>

                <div class="pt-4 border-t border-[#DCE8E5] flex items-center justify-end gap-3">
                    <a href="{{ route('doctor.articles.index') }}"
                       class="rounded-[10px] border border-[#DCE8E5] bg-[#F4F8F7] px-5 py-2.5 text-[13.5px] font-semibold text-[#425C57] hover:text-[#0F2623] transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="rounded-[10px] bg-[#0B6357] px-6 py-2.5 text-[13.5px] font-semibold text-white hover:bg-[#09544A] transition">
                        Perbarui Artikel
                    </button>
                </div>
            </form>
        </section>
    </main>

</body>
</html>
