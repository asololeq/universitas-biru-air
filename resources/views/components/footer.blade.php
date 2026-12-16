@php
    $systemLinks = [
        ['label' => 'SIAKAD Mahasiswa', 'url' => '#siakad'],
        ['label' => 'E-Learning UBA', 'url' => '#elearning'],
        ['label' => 'Perpustakaan Digital', 'url' => '#digilib'],
        ['label' => 'SIMPEG Dosen & Staf', 'url' => '#simpeg'],
        ['label' => 'Repository Riset', 'url' => '#repo'],
        ['label' => 'Portal Admisi PMB', 'url' => '#pmb'],
    ];
@endphp

<footer class="bg-light-primary-container text-light-on-primary border-t border-light-on-primary-container/20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 grid grid-cols-1 md:grid-cols-12 gap-8 lg:gap-gutter-xl">
        {{-- Identitas & Kontak --}}
        <div class="md:col-span-5 lg:col-span-4 flex flex-col gap-gutter-md">
            <div class="flex items-center gap-gutter-sm">
                <span class="material-symbols-outlined text-headline-md text-light-accent" aria-hidden="true">school</span>
                <span class="font-headline font-bold text-title-lg text-light-on-primary">Universitas Biru Air</span>
            </div>
            <p class="font-body text-body-sm text-light-on-primary-container text-pretty leading-relaxed">
                Jl. Samudra Raya No. 88, Kawasan Pendidikan Terpadu, Surabaya 60111, Jawa Timur.
            </p>
            <p class="font-mono text-mono-md text-light-on-primary-container">
                humas@biruair.ac.id &bull; (031) 555-0192
            </p>
        </div>

        {{-- Tautan Sistem Informasi --}}
        <div class="md:col-span-4 lg:col-span-5 flex flex-col gap-gutter-sm">
            <h3 class="font-title font-bold text-title-md text-light-on-primary">Tautan Sistem Informasi</h3>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-sm font-body text-body-sm text-light-on-primary-container">
                @foreach ($systemLinks as $link)
                    <li>
                        <a href="{{ $link['url'] }}" class="inline-flex items-center gap-1.5 hover:text-light-accent transition-colors">
                            <span class="material-symbols-outlined text-body-sm" aria-hidden="true">open_in_new</span>
                            <span>{{ $link['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Navigasi Portal --}}
        <div class="md:col-span-3 lg:col-span-3 flex flex-col gap-gutter-sm">
            <h3 class="font-title font-bold text-title-md text-light-on-primary">Navigasi Portal</h3>
            <ul class="flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-primary-container">
                <li><a href="{{ route('public.beranda') }}" class="hover:text-light-accent transition-colors">Beranda Portal</a></li>
                <li><a href="{{ route('public.profil') }}" class="hover:text-light-accent transition-colors">Profil &amp; Visi Misi</a></li>
                <li><a href="{{ route('public.program-studi') }}" class="hover:text-light-accent transition-colors">Program Studi</a></li>
                <li><a href="{{ route('public.fasilitas') }}" class="hover:text-light-accent transition-colors">Fasilitas Kampus</a></li>
                <li><a href="{{ route('public.berita.index') }}" class="hover:text-light-accent transition-colors">Daftar &amp; Detail Berita</a></li>
            </ul>
        </div>
    </div>

    <div class="bg-light-primary border-t border-light-on-primary-container/15">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
            <span class="font-body text-body-sm text-light-on-primary-container">&copy; 2026 Universitas Biru Air. Hak Cipta Dilindungi.</span>
            <span class="font-body text-body-sm text-light-on-primary-container">Portal Resmi Institusi</span>
        </div>
    </div>
</footer>
