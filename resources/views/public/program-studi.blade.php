@extends('layouts.public')

@section('title', 'Program Studi — Universitas Biru Air')

@section('content')
    {{-- PAGE HEADER --}}
    <section class="bg-light-primary text-light-on-primary py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-3">
            <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-light-on-primary-container font-body text-body-sm">
                <a href="{{ route('public.beranda') }}" class="hover:text-light-accent">Beranda</a>
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">chevron_right</span>
                <span class="text-light-on-primary">Program Studi</span>
            </nav>
            <h1 class="font-display font-bold text-3xl sm:text-display-md text-light-on-primary">Program Studi</h1>
            <p class="font-body text-body-md text-light-on-primary-container max-w-2xl">
                Daftar program pendidikan vokasi, sarjana, dan pascasarjana yang diselenggarakan Universitas Biru Air.
            </p>
        </div>
    </section>

    {{-- FILTER & DAFTAR PRODI --}}
    <section class="py-10 sm:py-14 bg-light-surface">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col gap-8">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2" role="navigation" aria-label="Filter jenjang program studi">
                    @php
                        $jenjangList = [null => 'Semua Jenjang', 'D3' => 'Diploma (D3)', 'S1' => 'Sarjana (S1)', 'S2' => 'Magister (S2)'];
                    @endphp
                    @foreach ($jenjangList as $key => $label)
                        @php
                            $isActive = $jenjangFilter === $key;
                        @endphp
                        <a
                            href="{{ $key ? route('public.program-studi', ['jenjang' => $key]) : route('public.program-studi') }}"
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

                <span class="font-mono text-mono-md text-light-on-surface-variant">
                    Menampilkan {{ $programs->count() }} program studi
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($programs as $prodi)
                    <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-6 flex flex-col justify-between gap-4 shadow-sm hover:border-light-secondary/60 transition-colors">
                        <div class="flex flex-col gap-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 rounded bg-light-secondary-container text-light-on-secondary-container font-mono text-mono-md font-bold">
                                    {{ $prodi['kode'] }} &bull; {{ $prodi['jenjang'] }}
                                </span>
                                <span class="px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-label font-bold text-label-sm">
                                    Akreditasi {{ $prodi['akreditasi'] }}
                                </span>
                            </div>

                            <div class="flex items-center gap-3 pt-1">
                                <div class="w-11 h-11 rounded bg-light-primary/10 text-light-primary flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">{{ $prodi['icon'] }}</span>
                                </div>
                                <div>
                                    <h2 class="font-headline font-bold text-title-lg text-light-primary">{{ $prodi['nama'] }}</h2>
                                    <p class="font-body text-label-md text-light-secondary">{{ $prodi['fakultas'] }}</p>
                                </div>
                            </div>

                            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                                {{ $prodi['deskripsi'] }}
                            </p>
                        </div>

                        <div class="pt-3 border-t border-light-outline-variant/60 flex items-center justify-between text-label-md font-label font-bold text-light-on-surface-variant">
                            <span>Jenjang {{ $prodi['jenjang'] }}</span>
                            <span class="text-light-secondary">Status Aktif</span>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
