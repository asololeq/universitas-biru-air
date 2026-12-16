@extends('layouts.public')

@section('title', 'Berita & Pengumuman — Universitas Biru Air')

@section('content')
    {{-- PAGE HEADER & PENCARIAN --}}
    <section class="bg-light-primary text-light-on-primary py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-4">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-light-on-primary-container font-body text-body-sm">
                <a href="{{ route('public.beranda') }}" class="hover:text-light-accent">Beranda</a>
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">chevron_right</span>
                <span class="text-light-on-primary">Berita &amp; Pengumuman</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="flex flex-col gap-1.5 max-w-2xl">
                    <h1 class="font-display font-bold text-3xl sm:text-display-md text-light-on-primary">Pusat Berita Universitas Biru Air</h1>
                    <p class="font-body text-body-md text-light-on-primary-container">
                        Warta resmi kegiatan akademik, pencapaian riset, dan pengumuman sivitas akademika.
                    </p>
                </div>

                <form action="{{ route('public.berita.index') }}" method="GET" class="w-full lg:w-96">
                    @if ($kategori !== '')
                        <input type="hidden" name="kategori" value="{{ $kategori }}">
                    @endif
                    <label class="block">
                        <span class="sr-only">Cari berita</span>
                        <div class="relative flex items-center">
                            <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
                            <input
                                type="search"
                                name="q"
                                value="{{ $search }}"
                                placeholder="Cari judul atau topik berita..."
                                class="w-full rounded border border-light-outline-variant bg-light-surface-container-lowest pl-10 pr-24 py-2.5 text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:border-light-accent focus-visible:ring-2 focus-visible:ring-light-accent focus:outline-none"
                            >
                            <button
                                type="submit"
                                class="absolute right-1.5 px-3 py-1.5 rounded bg-light-primary text-light-on-primary font-label font-bold text-label-md hover:bg-light-tertiary transition-colors cursor-pointer"
                            >
                                Cari
                            </button>
                        </div>
                    </label>
                </form>
            </div>
        </div>
    </section>

    {{-- FILTER KATEGORI & DAFTAR BERITA --}}
    <section class="py-10 sm:py-12 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="Filter kategori berita">
                    @php
                        $kategoriList = ['' => 'Semua', 'Berita' => 'Berita', 'Pengumuman' => 'Pengumuman'];
                    @endphp
                    @foreach ($kategoriList as $key => $label)
                        @php
                            $isActive = $kategori === $key;
                            $params = array_filter(['kategori' => $key, 'q' => $search]);
                        @endphp
                        <a
                            href="{{ route('public.berita.index', $params) }}"
                            @class([
                                'px-4 py-2 rounded-full font-label font-bold text-label-lg border transition-colors',
                                'bg-light-primary text-light-on-primary border-light-primary' => $isActive,
                                'bg-light-surface-container-lowest text-light-on-surface-variant border-light-outline-variant hover:border-light-secondary hover:text-light-primary' => ! $isActive,
                            ])
                        >
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <div class="flex items-center gap-3">
                    @if ($search !== '')
                        <a
                            href="{{ route('public.berita.index', $kategori ? ['kategori' => $kategori] : []) }}"
                            class="inline-flex items-center gap-1 font-label font-bold text-label-md text-light-secondary hover:text-light-primary"
                        >
                            <span class="material-symbols-outlined text-body-sm" aria-hidden="true">close</span>
                            <span>Reset pencarian "{{ $search }}"</span>
                        </a>
                    @endif
                    <span class="font-mono text-mono-md text-light-on-surface-variant">
                        {{ $posts->total() }} artikel ditemukan
                    </span>
                </div>
            </div>

            @if ($posts->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($posts as $post)
                        <x-news-card :post="$post" />
                    @endforeach
                </div>

                {{-- Paginasi --}}
                @if ($posts->hasPages())
                    <div class="pt-4 border-t border-light-outline-variant/60">
                        {{ $posts->links() }}
                    </div>
                @endif
            @else
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-10 text-center flex flex-col items-center gap-3">
                    <span class="material-symbols-outlined text-5xl text-light-outline" aria-hidden="true">search_off</span>
                    <h2 class="font-headline font-bold text-headline-sm text-light-primary">Berita tidak ditemukan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
                        Tidak ada berita atau pengumuman yang sesuai dengan kata kunci pencarian Anda.
                    </p>
                    <a
                        href="{{ route('public.berita.index') }}"
                        class="mt-2 inline-flex items-center gap-2 px-4 py-2 rounded bg-light-primary text-light-on-primary font-label font-bold text-label-lg hover:bg-light-tertiary transition-colors"
                    >
                        Tampilkan Semua Berita
                    </a>
                </div>
            @endif
        </div>
    </section>
@endsection
