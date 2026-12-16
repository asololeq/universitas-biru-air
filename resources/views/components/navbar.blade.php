@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'public.beranda', 'active' => request()->routeIs('public.beranda')],
        ['label' => 'Profil', 'route' => 'public.profil', 'active' => request()->routeIs('public.profil')],
        ['label' => 'Program Studi', 'route' => 'public.program-studi', 'active' => request()->routeIs('public.program-studi')],
        ['label' => 'Fasilitas', 'route' => 'public.fasilitas', 'active' => request()->routeIs('public.fasilitas')],
        ['label' => 'Berita', 'route' => 'public.berita.index', 'active' => request()->routeIs('public.berita.*')],
    ];
@endphp

<header x-data="{ mobileOpen: false }" class="sticky top-0 z-30 bg-light-surface-container-lowest border-b border-light-outline-variant shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-4 lg:gap-gutter-lg">
        {{-- Identitas Kampus --}}
        <a href="{{ route('public.beranda') }}" class="flex items-center gap-3 sm:gap-gutter-md shrink-0 min-w-0">
            <div class="w-10 h-10 sm:w-11 sm:h-11 rounded bg-light-primary text-light-on-primary flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">school</span>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline font-bold text-title-md sm:text-title-lg text-light-primary leading-tight truncate">Universitas Biru Air</span>
                <span class="font-body text-label-sm sm:text-label-md text-light-on-surface-variant truncate">Unggul dalam Ilmu, Lestari untuk Bangsa</span>
            </div>
        </a>

        {{-- Navigasi Desktop --}}
        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @class([
                        'font-label font-bold text-label-lg py-1 transition-colors duration-150',
                        'text-light-primary border-b-2 border-light-secondary' => $item['active'],
                        'text-light-on-surface-variant hover:text-light-primary' => ! $item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Aksi Desktop & Tombol Menu Mobile --}}
        <div class="flex items-center gap-2 sm:gap-gutter-sm shrink-0">
            <a
                href="#portal-admin"
                title="Portal Admin (tersedia pada tahap autentikasi)"
                class="hidden sm:inline-flex items-center justify-center gap-gutter-sm px-4 py-2 rounded bg-light-surface-container-lowest border border-light-outline-variant text-light-primary font-label font-bold text-label-lg hover:bg-light-secondary-container hover:text-light-on-secondary-container transition-colors duration-150"
            >
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                <span>Portal Admin</span>
            </a>

            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                aria-controls="mobile-menu"
                aria-label="Buka menu navigasi"
                class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-light-outline-variant text-light-primary hover:bg-light-surface-container-low focus:outline-none focus-visible:ring-2 focus-visible:ring-light-accent"
            >
                <span class="material-symbols-outlined text-headline-md" x-show="!mobileOpen" aria-hidden="true">menu</span>
                <span class="material-symbols-outlined text-headline-md" x-show="mobileOpen" x-cloak aria-hidden="true">close</span>
            </button>
        </div>
    </div>

    {{-- Menu Mobile (Alpine.js) --}}
    <div
        id="mobile-menu"
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-150"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-100"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        @click.outside="mobileOpen = false"
        class="lg:hidden bg-light-surface-container-lowest border-t border-light-outline-variant shadow-md"
    >
        <nav aria-label="Navigasi Mobile" class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex flex-col gap-2">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    @click="mobileOpen = false"
                    @class([
                        'px-3 py-2.5 rounded font-label font-bold text-label-lg transition-colors',
                        'bg-light-secondary-container text-light-on-secondary-container' => $item['active'],
                        'text-light-on-surface-variant hover:bg-light-surface-container-low hover:text-light-primary' => ! $item['active'],
                    ])
                >
                    {{ $item['label'] }}
                </a>
            @endforeach

            <div class="pt-2 mt-2 border-t border-light-outline-variant sm:hidden">
                <a
                    href="#portal-admin"
                    class="w-full inline-flex items-center justify-center gap-gutter-sm px-4 py-2.5 rounded bg-light-primary text-light-on-primary font-label font-bold text-label-lg"
                >
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                    <span>Portal Admin</span>
                </a>
            </div>
        </nav>
    </div>
</header>
