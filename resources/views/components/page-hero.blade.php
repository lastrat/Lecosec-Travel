@props([
    'eyebrow' => null,
    'title',
    'lead' => null,
    'image' => null,
    'crumbs' => [],
])
{{-- En-tête de page : texte à gauche, visuel en retrait à droite (si fourni) --}}
<section class="border-b border-line">
    <div class="container pb-14 pt-10 md:pb-20 md:pt-14">
        @if ($crumbs)
            <x-breadcrumbs :items="$crumbs" class="mb-10 md:mb-14" />
        @endif

        <div @class(['grid items-end gap-10 lg:items-center', 'lg:grid-cols-12' => $image])>
            <div @class(['lg:col-span-7' => $image, 'max-w-4xl' => !$image])>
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

            @if ($image)
                <div class="lg:col-span-5">
                    <div class="relative aspect-[4/3] overflow-hidden rounded-[28px] bg-ink-100 lg:aspect-[5/6]">
                        <img src="{{ $image }}" alt="" class="absolute inset-0 h-full w-full object-cover" fetchpriority="high" decoding="async">
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>
