@extends('layouts.public')

@section('title', 'Profil & Visi Misi — Universitas Biru Air')

@section('content')
    {{-- PAGE HEADER --}}
    <section class="bg-light-primary text-light-on-primary py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-3">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-light-on-primary-container font-body text-body-sm">
                <a href="{{ route('public.beranda') }}" class="hover:text-light-accent">Beranda</a>
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">chevron_right</span>
                <span class="text-light-on-primary">Profil Universitas</span>
            </nav>
            <h1 class="font-display font-bold text-3xl sm:text-display-md text-light-on-primary">Profil &amp; Visi Misi</h1>
            <p class="font-body text-body-md text-light-on-primary-container max-w-2xl">
                Mengenal jati diri, sejarah, visi, misi, dan nilai-nilai utama yang menjadi landasan Universitas Biru Air.
            </p>
        </div>
    </section>

    {{-- SEJARAH SINGKAT --}}
    <section class="py-12 sm:py-16 bg-light-surface-container-lowest border-b border-light-outline-variant/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-4">
                <x-section-title
                    eyebrow="Sejarah Singkat"
                    title="Dedikasi Sejak 1984"
                    subtitle="{{ $profil['tagline'] }}"
                />
            </div>
            <div class="lg:col-span-8 flex flex-col gap-4 font-body text-body-md sm:text-body-lg text-light-on-surface leading-relaxed text-pretty">
                @foreach ($profil['sejarah'] as $paragraf)
                    <p>{{ $paragraf }}</p>
                @endforeach
            </div>
        </div>
    </section>

    {{-- VISI & MISI --}}
    <section class="py-12 sm:py-16 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
            {{-- Visi --}}
            <article class="lg:col-span-5 bg-light-primary text-light-on-primary rounded-md p-6 sm:p-8 flex flex-col gap-4 shadow-sm">
                <div class="w-12 h-12 rounded bg-light-accent/20 text-light-accent flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">visibility</span>
                </div>
                <h2 class="font-headline font-bold text-headline-md">Visi Universitas</h2>
                <p class="font-body text-body-lg text-light-on-primary-container leading-relaxed text-pretty">
                    {{ $profil['visi'] }}
                </p>
            </article>

            {{-- Misi --}}
            <article class="lg:col-span-7 bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 sm:p-8 flex flex-col gap-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">flag</span>
                    </div>
                    <h2 class="font-headline font-bold text-headline-md text-light-primary">Misi Universitas</h2>
                </div>

                <ol class="flex flex-col gap-4">
                    @foreach ($profil['misi'] as $index => $item)
                        <li class="flex items-start gap-3">
                            <span class="w-7 h-7 rounded-full bg-light-primary text-light-on-primary font-mono text-mono-md font-bold flex items-center justify-center shrink-0 mt-0.5">
                                {{ $index + 1 }}
                            </span>
                            <p class="font-body text-body-md text-light-on-surface leading-relaxed text-pretty">{{ $item }}</p>
                        </li>
                    @endforeach
                </ol>
            </article>
        </div>
    </section>

    {{-- NILAI UTAMA --}}
    <section class="py-12 sm:py-16 bg-light-surface-container-low border-t border-light-outline-variant/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <x-section-title
                eyebrow="Budaya Akademik"
                title="Nilai-Nilai Utama"
                subtitle="Prinsip yang menuntun setiap langkah tridarma perguruan tinggi di Universitas Biru Air."
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($profil['nilai'] as $nilai)
                    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col gap-3 shadow-sm">
                        <div class="w-11 h-11 rounded bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $nilai['icon'] }}</span>
                        </div>
                        <h3 class="font-headline font-bold text-title-lg text-light-primary">{{ $nilai['judul'] }}</h3>
                        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">{{ $nilai['deskripsi'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
