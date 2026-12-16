@props([
    'eyebrow' => null,
    'title',
    'subtitle' => null,
    'light' => false,
])

<div {{ $attributes->merge(['class' => 'flex flex-col sm:flex-row sm:items-end justify-between gap-4']) }}>
    <div class="flex flex-col gap-2 max-w-2xl">
        @if ($eyebrow)
            <span @class([
                'font-label font-bold text-label-md uppercase tracking-wider',
                'text-light-accent' => $light,
                'text-light-secondary' => ! $light,
            ])>
                {{ $eyebrow }}
            </span>
        @endif

        <h2 @class([
            'font-headline font-bold text-headline-md sm:text-headline-lg text-balance',
            'text-light-on-primary' => $light,
            'text-light-primary' => ! $light,
        ])>
            {{ $title }}
        </h2>

        @if ($subtitle)
            <p @class([
                'font-body text-body-md text-pretty',
                'text-light-on-primary-container' => $light,
                'text-light-on-surface-variant' => ! $light,
            ])>
                {{ $subtitle }}
            </p>
        @endif
    </div>

    @if (isset($action))
        <div class="shrink-0">
            {{ $action }}
        </div>
    @endif
</div>
