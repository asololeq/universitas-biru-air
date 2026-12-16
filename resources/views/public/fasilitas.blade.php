@extends('layouts.public')

@section('title', 'Fasilitas Kampus — Universitas Biru Air')

@section('content')
    {{-- PAGE HEADER --}}
    <section class="bg-light-primary text-light-on-primary py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-3">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-light-on-primary-container font-body text-body-sm">
                <a href="{{ route('public.beranda') }}" class="hover:text-light-accent">Beranda</a>
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">chevron_right</span>
                <span class="text-light-on-primary">Fasilitas</span>
            </nav>
            <h1 class="font-display font-bold text-3xl sm:text-display-md text-light-on-primary">Fasilitas Kampus</h1>
            <p class="font-body text-body-md text-light-on-primary-container max-w-2xl">
                Sarana dan prasarana penunjang akademik, penelitian, serta kesejahteraan mahasiswa di lingkungan Universitas Biru Air.
            </p>
        </div>
    </section>

    {{-- DAFTAR FASILITAS --}}
    <section class="py-10 sm:py-14 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <x-section-title
                eyebrow="Infrastruktur"
                title="Fasilitas Terpadu Universitas"
                subtitle="Dirancang untuk mendukung pembelajaran aktif, riset kolaboratif, dan kenyamanan sivitas akademika."
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($facilities as $fasilitas)
                    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm hover:border-light-secondary/60 transition-colors flex flex-col h-full">
                        <div class="h-36 bg-gradient-to-br from-light-primary via-light-primary-container to-light-secondary flex items-center justify-center relative">
                            <span class="material-symbols-outlined text-6xl text-light-on-primary/30" aria-hidden="true">{{ $fasilitas['icon'] }}</span>
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label font-bold text-label-sm">
                                {{ $fasilitas['kategori'] }}
                            </span>
                        </div>

                        <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                            <div class="flex flex-col gap-2">
                                <h2 class="font-headline font-bold text-title-lg text-light-primary">{{ $fasilitas['nama'] }}</h2>
                                <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                    {{ $fasilitas['deskripsi'] }}
                                </p>
                            </div>

                            <div class="pt-3 border-t border-light-outline-variant/60 flex flex-wrap items-center justify-between gap-2 font-mono text-mono-md text-light-on-surface-variant">
                                <span class="inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-body-sm text-light-secondary" aria-hidden="true">location_on</span>
                                    {{ $fasilitas['lokasi'] }}
                                </span>
                                <span class="inline-flex items-center gap-1">
                                    <span class="material-symbols-outlined text-body-sm text-light-secondary" aria-hidden="true">groups</span>
                                    {{ $fasilitas['kapasitas'] }}
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
