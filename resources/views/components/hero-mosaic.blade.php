@props([
    // Liste d'images : ['src' => url, 'alt' => texte] (2 à 4 utilisées).
    'images' => [],
    // « grid » : grille décalée (portraits, équipe) ; « fan » : affiches en éventail (offres, articles).
    'variant' => 'fan',
    'position' => 'object-center',
])
{{-- Mosaïque d'images pour l'en-tête de page ; le slot affiche un badge flottant. --}}
@php
    $images = array_values(array_filter($images, fn ($i) => !empty($i['src'])));
    $badge = trim($slot) !== '' ? $slot : null;
@endphp

@if (count($images) === 0)
    <x-hero-motif />
@elseif ($variant === 'grid')
    @php $images = array_slice($images, 0, 4); @endphp
    <div class="relative ml-auto w-full max-w-[420px]">
        <div class="grid grid-cols-2 gap-4">
            @foreach ([0, 1] as $col)
                <div @class(['space-y-4', 'pt-10' => $col === 1])>
                    @foreach ($images as $i => $img)
                        @continue($i % 2 !== $col)
                        <div class="relative aspect-square overflow-hidden rounded-3xl bg-ink-100 shadow-soft">
                            <img src="{{ $img['src'] }}" alt="{{ $img['alt'] ?? '' }}" decoding="async" @if ($i === 0) fetchpriority="high" @endif
                                 class="absolute inset-0 h-full w-full object-cover {{ $position }}">
                        </div>
                    @endforeach
                    {{-- Badge sous la première colonne (la seconde est décalée vers le bas) --}}
                    @if ($badge && $col === 0)
                        <div class="rounded-2xl border border-line bg-white px-4 py-3 text-sm shadow-soft">{{ $badge }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@else
    @php
        $images = array_slice($images, 0, 3);
        // Ordre d'affichage : côtés d'abord, image principale au-dessus.
        $layout = match (count($images)) {
            1 => [0 => 'left-1/2 top-0 w-[62%] -translate-x-1/2 z-20'],
            2 => [1 => 'left-0 top-[8%] w-[54%] -rotate-[5deg] z-10', 0 => 'right-0 top-0 w-[58%] rotate-[3deg] z-20'],
            default => [
                1 => 'left-0 top-[10%] w-[46%] -rotate-[7deg] z-0',
                2 => 'right-0 top-[10%] w-[46%] rotate-[7deg] z-0',
                0 => 'left-1/2 top-0 w-[54%] -translate-x-1/2 z-20',
            ],
        };
    @endphp
    <div class="relative ml-auto aspect-[1/1] w-full max-w-[500px]">
        @foreach ($layout as $i => $classes)
            <div class="absolute aspect-[4/5] overflow-hidden rounded-[24px] bg-ink-100 shadow-soft-lg ring-[6px] ring-paper {{ $classes }}">
                <img src="{{ $images[$i]['src'] }}" alt="{{ $images[$i]['alt'] ?? '' }}" decoding="async" @if ($i === 0) fetchpriority="high" @else loading="lazy" @endif
                     class="absolute inset-0 h-full w-full object-cover {{ $position }}">
            </div>
        @endforeach
        @if ($badge)
            <div class="absolute bottom-[4%] left-1/2 z-30 -translate-x-1/2 whitespace-nowrap rounded-2xl border border-line bg-white px-5 py-3.5 shadow-soft-lg">{{ $badge }}</div>
        @endif
    </div>
@endif
