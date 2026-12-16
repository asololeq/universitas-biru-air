@extends('layouts.public')

@section('title', 'Beranda — Universitas Biru Air')

@section('content')
    {{-- HERO SLIDER (Alpine.js) --}}
    <section
        aria-label="Sorotan Utama Kampus"
        x-data="{
            activeSlide: 0,
            total: {{ count($heroSlides) }},
            next() { this.activeSlide = (this.activeSlide + 1) % this.total },
            prev() { this.activeSlide = (this.activeSlide - 1 + this.total) % this.total },
            init() {
                setInterval(() => { this.next() }, 7000);
            }
        }"
        class="relative bg-light-primary text-light-on-primary overflow-hidden"
    >
        <div class="relative min-h-[460px] sm:min-h-[500px] flex items-center">
            @foreach ($heroSlides as $index => $slide)
                <div
                    x-show="activeSlide === {{ $index }}"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    @class(['w-full bg-gradient-to-br ' . $slide['gradient']])
                    @if ($index > 0) x-cloak @endif
                >
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-gutter-xl items-center">
                        <div class="lg:col-span-8 flex flex-col gap-5">
                            <span class="inline-flex items-center gap-2 self-start px-3 py-1 rounded-full bg-light-secondary/40 border border-light-accent/40 text-light-secondary-container font-label font-bold text-label-md">
                                <span class="material-symbols-outlined text-label-lg text-light-accent" aria-hidden="true">{{ $slide['accent_icon'] }}</span>
                                <span>{{ $slide['badge'] }}</span>
                            </span>

                            <h1 class="font-display font-bold text-3xl sm:text-display-md lg:text-display-lg text-light-on-primary text-balance">
                                {{ $slide['title'] }}
                            </h1>

                            <p class="font-body text-body-md sm:text-body-lg text-light-on-primary-container max-w-2xl text-pretty">
                                {{ $slide['subtitle'] }}
                            </p>

                            <div class="flex flex-wrap items-center gap-3 pt-2">
                                <a
                                    href="{{ $slide['cta_url'] }}"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded bg-light-accent text-light-on-accent font-label font-bold text-label-lg hover:bg-light-secondary-container transition-colors"
                                >
                                    <span>{{ $slide['cta_label'] }}</span>
                                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                                </a>

                                <a
                                    href="{{ $slide['secondary_url'] }}"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded border border-light-on-primary-container/40 text-light-on-primary font-label font-bold text-label-lg hover:bg-light-on-primary/10 transition-colors"
                                >
                                    <span>{{ $slide['secondary_label'] }}</span>
                                </a>
                            </div>
                        </div>

                        <div class="hidden lg:flex lg:col-span-4 justify-center">
                            <div class="w-64 h-64 rounded-2xl bg-light-on-primary/10 border border-light-on-primary-container/25 backdrop-blur-xs flex flex-col items-center justify-center gap-3 p-6 text-center">
                                <span class="material-symbols-outlined text-7xl text-light-accent" aria-hidden="true">{{ $slide['accent_icon'] }}</span>
                                <span class="font-headline font-bold text-title-lg text-light-on-primary">Universitas Biru Air</span>
                                <span class="font-mono text-mono-md text-light-on-primary-container">Est. 1984 &bull; Surabaya</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Kontrol Slider --}}
        <div class="bg-light-primary-container/80 border-t border-light-on-primary-container/15">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2" role="tablist" aria-label="Pilih slide hero">
                    @foreach ($heroSlides as $index => $slide)
                        <button
                            type="button"
                            @click="activeSlide = {{ $index }}"
                            :aria-selected="(activeSlide === {{ $index }}).toString()"
                            aria-label="Slide {{ $index + 1 }}"
                            :class="activeSlide === {{ $index }} ? 'w-8 bg-light-accent' : 'w-2.5 bg-light-on-primary-container/40 hover:bg-light-on-primary-container/70'"
                            class="h-2.5 rounded-full transition-all duration-200 cursor-pointer"
                        ></button>
                    @endforeach
                </div>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="prev()"
                        aria-label="Slide sebelumnya"
                        class="w-9 h-9 rounded border border-light-on-primary-container/30 text-light-on-primary hover:bg-light-on-primary/10 flex items-center justify-center transition-colors cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_left</span>
                    </button>
                    <button
                        type="button"
                        @click="next()"
                        aria-label="Slide berikutnya"
                        class="w-9 h-9 rounded border border-light-on-primary-container/30 text-light-on-primary hover:bg-light-on-primary/10 flex items-center justify-center transition-colors cursor-pointer"
                    >
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">chevron_right</span>
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- SAMBUTAN PIMPINAN --}}
    <section class="py-12 sm:py-16 bg-light-surface-container-lowest border-b border-light-outline-variant/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-gutter-xl items-center">
            <div class="lg:col-span-4 flex flex-col items-center lg:items-start">
                <div class="w-full max-w-xs bg-light-surface-container-low border border-light-outline-variant rounded-md p-6 flex flex-col items-center text-center gap-4">
                    <div class="w-24 h-24 rounded-full bg-light-primary text-light-on-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-5xl" aria-hidden="true">person</span>
                    </div>
                    <div>
                        <h2 class="font-headline font-bold text-title-lg text-light-primary">{{ $sambutan['nama'] }}</h2>
                        <p class="font-label font-bold text-label-md text-light-secondary mt-1">{{ $sambutan['jabatan'] }}</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8 flex flex-col gap-4">
                <x-section-title
                    eyebrow="Sambutan Pimpinan"
                    title="Mengabdi Melalui Ilmu Pengetahuan dan Kelestarian"
                />

                <blockquote class="pl-4 border-l-4 border-light-secondary font-headline italic text-body-lg text-light-primary text-pretty">
                    "{{ $sambutan['kutipan'] }}"
                </blockquote>

                <div class="flex flex-col gap-3 font-body text-body-md text-light-on-surface-variant text-pretty leading-relaxed">
                    @foreach ($sambutan['isi'] as $paragraf)
                        <p>{{ $paragraf }}</p>
                    @endforeach
                </div>

                <div class="pt-2">
                    <a
                        href="{{ route('public.profil') }}"
                        class="inline-flex items-center gap-2 font-label font-bold text-label-lg text-light-secondary hover:text-light-primary transition-colors"
                    >
                        <span>Baca Profil &amp; Visi Misi Kampus</span>
                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- BERITA & PENGUMUMAN TERBARU --}}
    <section id="berita" class="py-12 sm:py-16 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <x-section-title
                eyebrow="Warta Kampus"
                title="Berita & Pengumuman Terbaru"
                subtitle="Informasi resmi kegiatan akademik, riset, dan agenda sivitas akademika Universitas Biru Air."
            >
                <x-slot:action>
                    <a
                        href="{{ route('public.berita.index') }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label font-bold text-label-lg hover:bg-light-secondary-container hover:text-light-on-secondary-container transition-colors"
                    >
                        <span>Semua Berita</span>
                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
                    </a>
                </x-slot:action>
            </x-section-title>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($beritaTerbaru as $post)
                    <x-news-card :post="$post" />
                @endforeach
            </div>

            {{-- Strip Pengumuman Singkat --}}
            @if ($pengumumanTerbaru->isNotEmpty())
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 sm:p-6 flex flex-col gap-4">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-warning" aria-hidden="true">campaign</span>
                            <h3 class="font-title font-bold text-title-lg text-light-primary">Pengumuman Akademik</h3>
                        </div>
                        <a
                            href="{{ route('public.berita.index', ['kategori' => 'Pengumuman']) }}"
                            class="font-label font-bold text-label-lg text-light-secondary hover:text-light-primary"
                        >
                            Lihat Semua
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        @foreach ($pengumumanTerbaru as $item)
                            <a
                                href="{{ route('public.berita.show', $item['slug']) }}"
                                class="p-4 rounded bg-light-surface-container-low hover:bg-light-secondary-container/40 border border-light-outline-variant/70 transition-colors flex flex-col justify-between gap-2"
                            >
                                <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $item['tanggal'] }}</span>
                                <span class="font-title font-bold text-title-sm text-light-primary line-clamp-2">{{ $item['judul'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- PROGRAM STUDI UNGGULAN --}}
    <section id="program-studi" class="py-12 sm:py-16 bg-light-surface-container-low border-y border-light-outline-variant/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <x-section-title
                eyebrow="Akademik"
                title="Program Studi Pilihan"
                subtitle="Pilihan program diploma, sarjana, dan pascasarjana yang terakreditasi dan relevan dengan kebutuhan masa depan."
            >
                <x-slot:action>
                    <a
                        href="{{ route('public.program-studi') }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label font-bold text-label-lg hover:bg-light-tertiary transition-colors"
                    >
                        <span>Lihat Semua Prodi</span>
                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
                    </a>
                </x-slot:action>
            </x-section-title>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($programStudiUnggulan as $prodi)
                    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 flex flex-col justify-between gap-4 shadow-sm">
                        <div class="flex flex-col gap-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 rounded bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-md font-bold">
                                    {{ $prodi['jenjang'] }}
                                </span>
                                <span class="px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-label font-bold text-label-sm">
                                    Akreditasi {{ $prodi['akreditasi'] }}
                                </span>
                            </div>

                            <div class="w-11 h-11 rounded bg-light-primary/10 text-light-primary flex items-center justify-center">
                                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $prodi['icon'] }}</span>
                            </div>

                            <div>
                                <h3 class="font-headline font-bold text-title-lg text-light-primary">{{ $prodi['nama'] }}</h3>
                                <p class="font-body text-label-md text-light-secondary mt-0.5">{{ $prodi['fakultas'] }}</p>
                            </div>

                            <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-3">
                                {{ $prodi['deskripsi'] }}
                            </p>
                        </div>

                        <a
                            href="{{ route('public.program-studi', ['jenjang' => $prodi['jenjang']]) }}"
                            class="inline-flex items-center gap-1 font-label font-bold text-label-lg text-light-secondary hover:text-light-primary pt-2 border-t border-light-outline-variant/60"
                        >
                            <span>Detail Jenjang {{ $prodi['jenjang'] }}</span>
                            <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- FASILITAS KAMPUS --}}
    <section id="fasilitas" class="py-12 sm:py-16 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <x-section-title
                eyebrow="Sarana &amp; Prasarana"
                title="Fasilitas Penunjang Kampus"
                subtitle="Ekosistem belajar, laboratorium riset, dan layanan mahasiswa yang modern dan terintegrasi."
            >
                <x-slot:action>
                    <a
                        href="{{ route('public.fasilitas') }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label font-bold text-label-lg hover:bg-light-secondary-container hover:text-light-on-secondary-container transition-colors"
                    >
                        <span>Semua Fasilitas</span>
                        <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
                    </a>
                </x-slot:action>
            </x-section-title>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($fasilitasUnggulan as $fasilitas)
                    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-3 shadow-sm">
                        <div class="flex items-center justify-between gap-2">
                            <div class="w-11 h-11 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center">
                                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $fasilitas['icon'] }}</span>
                            </div>
                            <span class="font-label font-bold text-label-sm uppercase tracking-wide text-light-secondary">
                                {{ $fasilitas['kategori'] }}
                            </span>
                        </div>
                        <h3 class="font-headline font-bold text-title-lg text-light-primary">{{ $fasilitas['nama'] }}</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">{{ $fasilitas['deskripsi'] }}</p>
                        <div class="pt-2 mt-auto border-t border-light-outline-variant/60 flex items-center justify-between font-mono text-mono-md text-light-on-surface-variant">
                            <span>{{ $fasilitas['lokasi'] }}</span>
                            <span>{{ $fasilitas['kapasitas'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- TESTIMONI --}}
    <section id="testimoni" class="py-12 sm:py-16 bg-light-primary text-light-on-primary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <x-section-title
                eyebrow="Suara Sivitas &amp; Alumni"
                title="Pengalaman Belajar di Universitas Biru Air"
                :light="true"
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($testimonials as $testi)
                    <article class="bg-light-primary-container border border-light-on-primary-container/20 rounded-md p-6 flex flex-col justify-between gap-6 h-full">
                        <p class="font-body text-body-md text-light-on-primary text-pretty leading-relaxed">
                            "{{ $testi['kutipan'] }}"
                        </p>
                        <div class="flex items-center gap-4 pt-4 border-t border-light-on-primary-container/20">
                            <div class="w-12 h-12 rounded-full bg-light-secondary text-light-on-secondary flex items-center justify-center font-title font-bold text-title-md shrink-0">
                                {{ $testi['inisial'] }}
                            </div>
                            <div class="flex flex-col min-w-0">
                                <span class="font-title font-bold text-title-md text-light-on-primary truncate">{{ $testi['nama'] }}</span>
                                <span class="font-body text-body-sm text-light-on-primary-container truncate">{{ $testi['peran'] }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
