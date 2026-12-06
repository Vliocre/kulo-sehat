<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panduan Topik Penyakit - Helavio</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F4F8F7] text-[#0F2623] font-sans antialiased min-h-screen flex flex-col">

    <x-public-navbar />

    @php
        $flatTopics = [];
        foreach ($categories as $catSlug => $catName) {
            foreach (($topicsByCategory[$catSlug] ?? []) as $topicSlug => $topicData) {
                $title = $topicData['title'] ?? \Illuminate\Support\Str::headline(str_replace('-', ' ', $topicSlug));
                $summary = $topicData['summary'] ?? 'Pelajari gejala umum, langkah awal di rumah, serta tanda bahaya yang perlu diwaspadai.';
                $flatTopics[] = [
                    'key' => $catSlug . ':' . $topicSlug,
                    'category_slug' => $catSlug,
                    'category_name' => $catName,
                    'topic_slug' => $topicSlug,
                    'title' => $title,
                    'summary' => $summary,
                    'url' => route('topics.show', ['category' => $catSlug, 'topic' => $topicSlug]),
                    'ai_url' => route('ai-assistant.index', ['prompt' => 'Jelaskan gejala awal dan penanganan untuk ' . $title . ' (' . $catName . ').']),
                    'articles_url' => route('articles.public.index', ['search' => $title]),
                ];
            }
        }
        $defaultCategory = array_key_exists('dewasa', $categories) ? 'dewasa' : 'all';
    @endphp

    <main
        data-aos-disabled
        class="flex-1 py-8 pb-16"
        x-data="{
            topics: @js($flatTopics),
            search: '',
            activeCategory: @js($defaultCategory),
            selectedKey: null,
            init() {
                const hash = (window.location.hash || '').replace('#category-', '').trim().toLowerCase();
                if (hash && ['bayi', 'remaja', 'dewasa', 'lansia'].includes(hash)) {
                    this.activeCategory = hash;
                }
                const first = this.filteredTopics[0];
                this.selectedKey = first ? first.key : (this.topics[0]?.key || null);
            },
            setCategory(slug) {
                this.activeCategory = slug;
                const list = this.filteredTopics;
                if (list.length && !list.some(t => t.key === this.selectedKey)) {
                    this.selectedKey = list[0].key;
                }
            },
            get filteredTopics() {
                const q = this.search.trim().toLowerCase();
                return this.topics.filter(t => {
                    const catMatch = this.activeCategory === 'all' || t.category_slug === this.activeCategory;
                    if (!catMatch) return false;
                    if (!q) return true;
                    return t.title.toLowerCase().includes(q)
                        || t.summary.toLowerCase().includes(q)
                        || t.category_name.toLowerCase().includes(q);
                });
            },
            get selectedTopic() {
                return this.topics.find(t => t.key === this.selectedKey) || this.filteredTopics[0] || this.topics[0] || null;
            }
        }"
    >
        <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-0">

            {{-- Anchor targets for dashboard category jumps --}}
            @foreach ($categories as $slug => $name)
                <span id="category-{{ $slug }}" class="sr-only"></span>
            @endforeach

            {{-- Header --}}
            <section>
                <h1 class="text-2xl sm:text-[28px] font-bold tracking-tight text-[#0F2623]">
                    Panduan Topik Penyakit
                </h1>
                <p class="mt-1.5 text-sm text-[#6E8580]">
                    Kenali gejala umum, langkah awal di rumah, dan tanda bahaya berdasarkan kelompok usia
                </p>

                {{-- Search + Age Tabs --}}
                <div class="mt-5 flex flex-col sm:flex-row sm:items-center gap-3">
                    <div class="relative w-full sm:w-[340px]">
                        <input
                            type="text"
                            x-model="search"
                            placeholder="Cari nama penyakit atau gejala..."
                            aria-label="Cari nama penyakit atau gejala"
                            class="w-full rounded-[12px] border border-[#DCE8E5] bg-white px-4 py-2.5 text-sm text-[#0F2623] placeholder-[#6E8580] focus:border-[#0B6357] focus:ring-1 focus:ring-[#0B6357] focus:outline-none transition"
                        >
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            @click="setCategory('all')"
                            :class="activeCategory === 'all' ? 'bg-[#0B6357] text-white' : 'bg-white text-[#425C57] hover:text-[#0B6357]'"
                            class="rounded-full px-4 py-2 text-xs sm:text-[13px] font-semibold transition"
                        >
                            Semua
                        </button>
                        @foreach ($categories as $slug => $name)
                            <button
                                type="button"
                                @click="setCategory('{{ $slug }}')"
                                :class="activeCategory === '{{ $slug }}' ? 'bg-[#0B6357] text-white' : 'bg-white text-[#425C57] hover:text-[#0B6357]'"
                                class="rounded-full px-4 py-2 text-xs sm:text-[13px] font-semibold transition"
                            >
                                {{ $name }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Master-Detail Split Layout (matching Figma 2156-619) --}}
            <section class="mt-6 grid lg:grid-cols-[1.08fr_0.92fr] gap-6 items-start">

                {{-- Left Column: 2-Column Topic Cards --}}
                <div>
                    <div class="grid sm:grid-cols-2 gap-4" x-show="filteredTopics.length > 0">
                        <template x-for="topic in filteredTopics" :key="topic.key">
                            <div
                                @click="selectedKey = topic.key"
                                :class="selectedTopic && selectedTopic.key === topic.key ? 'bg-[#EDF5F3]' : 'bg-white hover:bg-[#FAFDFC]'"
                                class="rounded-[20px] p-5 flex flex-col justify-between gap-4 cursor-pointer transition min-h-[178px]"
                            >
                                <div>
                                    <p class="text-xs font-medium text-[#6E8580]" x-text="topic.category_name + ' · Panduan'"></p>
                                    <h2
                                        class="mt-1.5 text-base font-bold leading-snug"
                                        :class="selectedTopic && selectedTopic.key === topic.key ? 'text-[#0B6357]' : 'text-[#0F2623]'"
                                        x-text="topic.title"
                                    ></h2>
                                    <p class="mt-2 text-xs leading-relaxed text-[#425C57] line-clamp-3" x-text="topic.summary"></p>
                                </div>

                                <div class="flex items-center justify-between gap-2 pt-1">
                                    <span
                                        x-show="selectedTopic && selectedTopic.key === topic.key"
                                        class="text-xs font-semibold text-[#0B6357]"
                                    >
                                        Sedang dibuka
                                    </span>
                                    <a
                                        :href="topic.url"
                                        @click.stop
                                        class="inline-flex items-center gap-1 text-xs font-semibold text-[#0B6357] hover:text-[#09544A] transition"
                                    >
                                        <span x-text="selectedTopic && selectedTopic.key === topic.key ? 'Buka penuh' : 'Lihat panduan'"></span>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div x-show="filteredTopics.length === 0" x-cloak class="rounded-[20px] bg-white px-6 py-14 text-center">
                        <p class="text-base font-bold text-[#0F2623]">Topik tidak ditemukan</p>
                        <p class="mt-1.5 text-sm text-[#6E8580]">
                            Coba ubah kata kunci pencarian atau pilih kelompok usia lain.
                        </p>
                        <button
                            type="button"
                            @click="search = ''; setCategory('all')"
                            class="mt-4 inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-4 py-2 text-xs font-semibold text-white hover:bg-[#09544A] transition"
                        >
                            Reset Pencarian
                        </button>
                    </div>
                </div>

                {{-- Right Column: Sticky Detail Preview Card --}}
                <aside class="lg:sticky lg:top-[96px]">
                    <div x-show="selectedTopic" class="rounded-[24px] bg-white p-6 sm:p-7">
                        <span
                            class="inline-flex items-center rounded-full bg-[#EDF5F3] px-3.5 py-1 text-xs font-semibold text-[#0B6357]"
                            x-text="selectedTopic ? (selectedTopic.category_name + ' · Panduan Topik') : ''"
                        ></span>

                        <h2
                            class="mt-3.5 text-2xl font-bold leading-snug text-[#0F2623]"
                            x-text="selectedTopic?.title"
                        ></h2>

                        <p
                            class="mt-2.5 text-sm leading-relaxed text-[#425C57]"
                            x-text="selectedTopic?.summary"
                        ></p>

                        <div class="my-5 border-t border-[#DCE8E5]"></div>

                        <div>
                            <h3 class="text-sm font-bold text-[#0F2623]">Gejala Umum</h3>
                            <ul class="mt-2.5 space-y-1.5 text-sm text-[#425C57] list-disc list-inside">
                                <li>Kenali perubahan suhu, nyeri, atau keluhan khas sesuai panduan lengkap topik ini.</li>
                                <li>Catat durasi keluhan, pola munculnya gejala, dan riwayat pemicu harian.</li>
                                <li>Perhatikan gejala penyerta seperti lemas berat, mual, atau gangguan tidur.</li>
                            </ul>
                        </div>

                        <div class="mt-5">
                            <h3 class="text-sm font-bold text-[#0F2623]">Perawatan Awal di Rumah</h3>
                            <ul class="mt-2.5 space-y-1.5 text-sm text-[#425C57] list-disc list-inside">
                                <li>Pastikan cairan tubuh terpenuhi dan beri waktu istirahat yang cukup.</li>
                                <li>Hindari konsumsi obat keras tanpa anjuran tenaga medis.</li>
                                <li>Buka halaman panduan lengkap untuk checklist langkah perawatan spesifik.</li>
                            </ul>
                        </div>

                        {{-- Quiet #FEF2F2 Tanda Bahaya IGD --}}
                        <div class="mt-6 rounded-[16px] bg-[#FEF2F2] p-4 sm:p-5">
                            <p class="text-sm font-bold text-[#DC2626]">Tanda Bahaya IGD</p>
                            <p class="mt-1.5 text-xs sm:text-sm leading-relaxed text-[#425C57]">
                                Segera ke IGD jika gejala memburuk cepat, disertai sesak napas, nyeri dada hebat, kejang, demam tinggi menetap, atau penurunan kesadaran.
                            </p>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="mt-6 flex flex-wrap items-center gap-2.5">
                            <a
                                :href="selectedTopic?.url"
                                class="inline-flex items-center justify-center rounded-[10px] bg-[#0B6357] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#09544A] transition"
                            >
                                Buka Panduan Lengkap
                            </a>
                            <a
                                :href="selectedTopic?.ai_url"
                                class="inline-flex items-center justify-center rounded-[10px] bg-[#EDF5F3] px-4 py-2.5 text-sm font-semibold text-[#0B6357] hover:bg-[#DCECE8] transition"
                            >
                                Tanya Alice AI
                            </a>
                            <a
                                href="{{ route('doctors.index') }}"
                                class="inline-flex items-center justify-center rounded-[10px] bg-[#F4F8F7] px-4 py-2.5 text-sm font-semibold text-[#0F2623] hover:bg-[#EDF5F3] transition"
                            >
                                Pilih Dokter
                            </a>
                        </div>

                        <p class="mt-5 text-[11px] leading-relaxed text-[#6E8580]">
                            Informasi ini bersifat edukatif dan tidak menggantikan pemeriksaan dokter secara langsung.
                        </p>
                    </div>
                </aside>

            </section>

            {{-- Category Quick Links --}}
            <section class="mt-10 rounded-[20px] bg-white p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <h2 class="text-base font-bold text-[#0F2623]">Jelajahi Berdasarkan Halaman Kategori</h2>
                        <p class="mt-0.5 text-xs text-[#6E8580]">Buka kurasi lengkap untuk setiap kelompok usia.</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($categories as $slug => $name)
                            <a href="{{ route('categories.show', $slug) }}"
                               class="inline-flex items-center gap-1 rounded-full bg-[#EDF5F3] px-4 py-2 text-xs font-semibold text-[#0B6357] hover:bg-[#DCECE8] transition">
                                Kategori {{ $name }}
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </section>

        </div>
    </main>

    <x-site-footer />

    <x-ai-orb />
</body>
</html>
