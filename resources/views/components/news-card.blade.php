@props(['post'])

@php
    $isAnnouncement = ($post['kategori'] ?? 'Berita') === 'Pengumuman';
@endphp

<article class="group bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden shadow-sm hover:shadow-md hover:border-light-secondary/60 transition-all duration-150 flex flex-col h-full">
    {{-- Visual Thumbnail Placeholder --}}
    <div class="relative h-44 bg-gradient-to-br {{ $isAnnouncement ? 'from-light-secondary via-light-tertiary to-light-primary' : 'from-light-primary via-light-primary-container to-light-secondary' }} flex items-center justify-center overflow-hidden">
        <span class="material-symbols-outlined text-6xl text-light-on-primary/25 group-hover:scale-110 transition-transform duration-200" aria-hidden="true">
            {{ $post['icon'] ?? ($isAnnouncement ? 'campaign' : 'newspaper') }}
        </span>

        <span @class([
            'absolute top-3 left-3 inline-flex items-center gap-1 px-2.5 py-1 rounded-full font-label font-bold text-label-sm uppercase tracking-wide',
            'bg-warning-container text-on-warning-container' => $isAnnouncement,
            'bg-light-secondary-container text-light-on-secondary-container' => ! $isAnnouncement,
        ])>
            <span class="material-symbols-outlined text-label-md" aria-hidden="true">
                {{ $isAnnouncement ? 'campaign' : 'article' }}
            </span>
            <span>{{ $post['kategori'] }}</span>
        </span>
    </div>

    {{-- Konten Kartu --}}
    <div class="p-5 sm:p-gutter-lg flex-1 flex flex-col justify-between gap-4">
        <div class="flex flex-col gap-2.5">
            <div class="flex items-center gap-2 font-mono text-mono-md text-light-on-surface-variant">
                <span class="material-symbols-outlined text-body-sm" aria-hidden="true">calendar_today</span>
                <time>{{ $post['tanggal'] }}</time>
            </div>

            <h3 class="font-headline font-bold text-title-lg text-light-primary group-hover:text-light-secondary transition-colors line-clamp-2">
                <a href="{{ route('public.berita.show', $post['slug']) }}" class="focus:outline-none">
                    {{ $post['judul'] }}
                </a>
            </h3>

            <p class="font-body text-body-sm text-light-on-surface-variant line-clamp-3 text-pretty">
                {{ $post['ringkasan'] }}
            </p>
        </div>

        <div class="pt-3 border-t border-light-outline-variant/60 flex items-center justify-between">
            <span class="font-body text-label-md text-light-on-surface-variant truncate pr-2">
                {{ $post['penulis'] }}
            </span>
            <a
                href="{{ route('public.berita.show', $post['slug']) }}"
                class="inline-flex items-center gap-1 font-label font-bold text-label-lg text-light-secondary hover:text-light-primary shrink-0"
            >
                <span>Baca</span>
                <span class="material-symbols-outlined text-title-sm" aria-hidden="true">arrow_forward</span>
            </a>
        </div>
    </div>
</article>
