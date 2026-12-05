@props([
    'eyebrow' => null,
    'title',
    'lead' => null,
    'image' => null,
    'crumbs' => [],
])
{{--
    En-tête de page : texte à gauche, visuel à droite.
    Visuel = slot nommé « aside » (mosaïque, carte…), sinon image, sinon motif de la charte.
    Le visuel n'apparaît qu'à partir de l'écran large : sur mobile, le contenu de la page suit directement.
--}}
@php $hasAside = isset($aside) && trim($aside) !== ''; @endphp
<section class="relative overflow-hidden border-b border-line">
    {{-- Halo discret derrière le visuel --}}
    <div aria-hidden="true" class="pointer-events-none absolute -right-40 top-1/2 hidden h-[560px] w-[560px] -translate-y-1/2 rounded-full bg-accent/[0.06] blur-3xl lg:block"></div>

    <div class="container relative pb-14 pt-10 md:pb-20 md:pt-14">
        @if ($crumbs)
            <x-breadcrumbs :items="$crumbs" class="mb-10 md:mb-14" />
        @endif

        <div class="grid items-end gap-10 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-7">
                @if ($eyebrow)
                    <p class="eyebrow mb-6">{{ $eyebrow }}</p>
                @endif
                <h1 class="text-display-lg text-balance">{{ $title }}</h1>
                @if ($lead)
                    <p class="lead mt-6 max-w-2xl text-pretty">{{ $lead }}</p>
                @endif
                @if (trim($slot))
                    <div class="mt-9 flex flex-wrap items-center gap-3">{{ $slot }}</div>
                @endif
            </div>

            @if ($hasAside)
                <div {{ $aside->attributes->class('hidden lg:col-span-5 lg:block') }}>{{ $aside }}</div>
            @elseif ($image)
                <div class="lg:col-span-5">
                    <div class="relative aspect-[4/3] overflow-hidden rounded-[28px] bg-ink-100 lg:aspect-[5/6]">
                        <img src="{{ $image }}" alt="" class="absolute inset-0 h-full w-full object-cover" fetchpriority="high" decoding="async">
                    </div>
                </div>
            @else
                <div class="hidden lg:col-span-5 lg:block">
                    <x-hero-motif />
                </div>
            @endif
        </div>
    </div>
</section>
