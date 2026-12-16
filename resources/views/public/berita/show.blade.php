@extends('layouts.public')

@section('title', $post['judul'] . ' — Universitas Biru Air')

@section('content')
    {{-- PAGE HEADER --}}
    <section class="bg-light-primary text-light-on-primary py-8 sm:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-3">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1.5 text-light-on-primary-container font-body text-body-sm">
                <a href="{{ route('public.beranda') }}" class="hover:text-light-accent">Beranda</a>
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">chevron_right</span>
                <a href="{{ route('public.berita.index') }}" class="hover:text-light-accent">Berita &amp; Pengumuman</a>
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">chevron_right</span>
                <span class="text-light-on-primary truncate max-w-xs sm:max-w-md">{{ $post['judul'] }}</span>
            </nav>
        </div>
    </section>

    {{-- KONTEN DETAIL & SIDEBAR BERITA LAINNYA --}}
    <section class="py-10 sm:py-12 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            {{-- ARTIKEL DETAIL --}}
            <article class="lg:col-span-8 bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm">
                <div class="h-56 sm:h-72 bg-gradient-to-br from-light-primary via-light-primary-container to-light-secondary flex items-center justify-center relative">
                    <span class="material-symbols-outlined text-8xl text-light-on-primary/25" aria-hidden="true">{{ $post['icon'] ?? 'newspaper' }}</span>
                    <span @class([
                        'absolute top-4 left-4 inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-label font-bold text-label-sm uppercase tracking-wide',
                        'bg-warning-container text-on-warning-container' => $post['kategori'] === 'Pengumuman',
                        'bg-light-secondary-container text-light-on-secondary-container' => $post['kategori'] !== 'Pengumuman',
                    ])>
                        {{ $post['kategori'] }}
                    </span>
                </div>

                <div class="p-6 sm:p-8 flex flex-col gap-6">
                    <div class="flex flex-col gap-3 border-b border-light-outline-variant/60 pb-5">
                        <div class="flex flex-wrap items-center gap-4 font-mono text-mono-md text-light-on-surface-variant">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-body-sm text-light-secondary" aria-hidden="true">calendar_today</span>
                                {{ $post['tanggal'] }}
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-body-sm text-light-secondary" aria-hidden="true">person</span>
                                {{ $post['penulis'] }}
                            </span>
                        </div>

                        <h1 class="font-display font-bold text-2xl sm:text-display-md text-light-primary text-balance">
                            {{ $post['judul'] }}
                        </h1>

                        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty">
                            {{ $post['ringkasan'] }}
                        </p>
                    </div>

                    <div class="flex flex-col gap-4 font-body text-body-md sm:text-body-lg text-light-on-surface leading-relaxed text-pretty">
                        @foreach ($post['konten'] as $paragraf)
                            <p>{{ $paragraf }}</p>
                        @endforeach
                    </div>

                    <div class="pt-6 border-t border-light-outline-variant/60 flex items-center justify-between">
                        <a
                            href="{{ route('public.berita.index') }}"
                            class="inline-flex items-center gap-2 px-4 py-2 rounded border border-light-outline-variant text-light-primary font-label font-bold text-label-lg hover:bg-light-secondary-container hover:text-light-on-secondary-container transition-colors"
                        >
                            <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_back</span>
                            <span>Kembali ke Daftar Berita</span>
                        </a>
                    </div>
                </div>
            </article>

            {{-- SIDEBAR BERITA TERKAIT --}}
            <aside class="lg:col-span-4 flex flex-col gap-4">
                <div class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 sm:p-6 flex flex-col gap-4 shadow-sm">
                    <h2 class="font-headline font-bold text-headline-sm text-light-primary pb-3 border-b border-light-outline-variant/60">
                        Berita &amp; Pengumuman Lainnya
                    </h2>

                    <div class="flex flex-col gap-4">
                        @foreach ($relatedPosts as $related)
                            <a
                                href="{{ route('public.berita.show', $related['slug']) }}"
                                class="group flex flex-col gap-1.5 pb-4 border-b border-light-outline-variant/50 last:border-b-0 last:pb-0"
                            >
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-label font-bold text-label-sm uppercase text-light-secondary">{{ $related['kategori'] }}</span>
                                    <span class="font-mono text-mono-md text-light-on-surface-variant">{{ $related['tanggal'] }}</span>
                                </div>
                                <h3 class="font-title font-bold text-title-sm text-light-primary group-hover:text-light-secondary transition-colors line-clamp-2">
                                    {{ $related['judul'] }}
                                </h3>
                            </a>
                        @endforeach
                    </div>
                </div>
            </aside>
        </div>
    </section>
@endsection
