@props(['offer'])
@php
    $image = $offer->imageUrl() ?: Site::image('travel');
    $meta = array_filter([$offer->t('duration'), $offer->t('dates')]);
@endphp
<a href="{{ route('offers.show', $offer) }}" {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-3xl border border-line bg-white transition duration-300 hover:-translate-y-1 hover:shadow-soft-lg']) }}>
    <div class="relative aspect-[4/5] overflow-hidden bg-ink-100">
        <img src="{{ $image }}" alt="" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]">
        <span class="absolute left-4 top-4 rounded-full bg-white/95 px-3 py-1 text-xs font-semibold text-ink-900 shadow-soft">{{ $offer->categoryLabel() }}</span>
    </div>
    <div class="flex flex-1 flex-col p-6">
        @if ($offer->t('destination'))
            <p class="flex items-center gap-1.5 text-xs font-medium uppercase tracking-wider text-ink-400"><x-icon name="map-pin" :size="13" /> {{ $offer->t('destination') }}</p>
        @endif
        <h3 class="mt-2 text-lg leading-snug transition-colors group-hover:text-accent">{{ $offer->t('title') }}</h3>
        @if ($meta)
            <p class="mt-2 flex items-center gap-1.5 text-sm text-ink-500"><x-icon name="calendar" :size="14" class="shrink-0" /> {{ implode(' · ', $meta) }}</p>
        @endif
        <div class="mt-auto flex items-end justify-between gap-3 pt-5">
            @if ($offer->t('price'))
                <p class="leading-tight">
                    <span class="block text-[11px] font-medium uppercase tracking-wider text-ink-400">{{ __('content.offers_page.from') }}</span>
                    <span class="font-display text-lg font-extrabold text-accent">{{ \Illuminate\Support\Str::before($offer->t('price'), ' ·') }}</span>
                </p>
            @endif
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-ink-900 text-white transition-colors group-hover:bg-accent">
                <x-icon name="arrow-up-right" :size="16" />
            </span>
        </div>
    </div>
</a>
