@extends('layouts.app')

@section('title', $page['meta_title'])
@section('description', $page['meta_description'])

@section('content')

<x-page-hero :eyebrow="$page['eyebrow']" :title="$page['title']" :lead="$page['lead']"
             :crumbs="[['label' => __('ui.nav.offers')]]">
    <a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener" class="btn-whatsapp !px-7 !py-4"><x-icon name="whatsapp" :size="17" /> WhatsApp</a>
    <a href="{{ route('service.show', 'circuits-touristiques-et-sejours') }}" class="btn-ghost !px-7 !py-4">{{ __('content.services.circuits-touristiques-et-sejours.nav') }} <x-icon name="arrow-right" :size="16" /></a>
    <x-slot:aside>
        <x-hero-mosaic :images="$heroOffers->map(fn ($o) => ['src' => $o->imageUrl(), 'alt' => $o->t('title')])->all()">
            <p class="flex items-center gap-2 font-semibold text-ink-900"><x-icon name="plane" :size="18" class="text-accent" /> {{ trans_choice('ui.hero.offers', $offersCount, ['count' => $offersCount]) }}</p>
        </x-hero-mosaic>
    </x-slot:aside>
</x-page-hero>

<section class="section">
    <div class="container">
        @php
            // Conserve recherche / catégorie / tri d'un lien à l'autre.
            $params = fn (array $over = []) => array_filter(array_merge(['q' => $q, 'categorie' => $category, 'tri' => $sort === 'recommended' ? null : $sort], $over), fn ($v) => $v !== null && $v !== '');
        @endphp

        {{-- Recherche + tri --}}
        <form method="GET" action="{{ route('offers') }}" role="search" class="mb-6 flex flex-col gap-3 sm:flex-row">
            @if ($category) <input type="hidden" name="categorie" value="{{ $category }}"> @endif
            <label for="offer-search" class="sr-only">{{ $page['search_label'] }}</label>
            <div class="relative flex-1">
                <x-icon name="search" :size="19" class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-ink-400" />
                <input id="offer-search" type="search" name="q" value="{{ $q }}" maxlength="80" autocomplete="off"
                       placeholder="{{ $page['search_placeholder'] }}"
                       class="input-field !rounded-full !py-3.5 !pl-12 !pr-4 text-base">
            </div>
            <div class="flex gap-3">
                <label for="offer-sort" class="sr-only">{{ $page['sort_label'] }}</label>
                <select id="offer-sort" name="tri" onchange="this.form.submit()" class="input-field !w-auto !rounded-full !py-3.5 !pl-5 !pr-10 text-sm">
                    @foreach ($page['sort'] as $key => $label)
                        <option value="{{ $key === 'recommended' ? '' : $key }}" @selected($sort === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="btn-primary shrink-0 !rounded-full !px-6"><x-icon name="search" :size="16" /> <span class="hidden sm:inline">{{ $page['search_button'] }}</span></button>
            </div>
        </form>

        @if ($categories->count() > 1)
            <nav class="mb-8 flex flex-wrap gap-2" aria-label="{{ __('ui.nav.offers') }}">
                <a href="{{ route('offers', $params(['categorie' => null])) }}" @class(['rounded-full border px-4 py-2 text-sm font-medium transition', 'border-ink-900 bg-ink-900 text-white' => !$category, 'border-line bg-white text-ink-700 hover:border-ink-900' => $category])>{{ __('ui.nav.all_offers') }}</a>
                @foreach ($categories as $cat)
                    <a href="{{ route('offers', $params(['categorie' => $cat])) }}" @class(['rounded-full border px-4 py-2 text-sm font-medium transition', 'border-ink-900 bg-ink-900 text-white' => $category === $cat, 'border-line bg-white text-ink-700 hover:border-ink-900' => $category !== $cat])>{{ \App\Models\Offer::CATEGORIES[$cat][app()->getLocale()] ?? $cat }}</a>
                @endforeach
            </nav>
        @endif

        @if ($q !== '' || $category)
            <p class="mb-6 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-ink-500" aria-live="polite">
                <span><span class="font-semibold text-ink-900">{{ trans_choice('content.offers_page.results', $offers->count(), ['count' => $offers->count()]) }}</span>
                    @if ($q !== '') {{ __('content.offers_page.results_for', ['q' => $q]) }} @endif</span>
                @if ($q !== '')
                    <a href="{{ route('offers', $params(['q' => null])) }}" class="inline-flex items-center gap-1 font-medium text-accent hover:underline"><x-icon name="x" :size="14" /> {{ $page['clear'] }}</a>
                @endif
            </p>
        @endif

        @if ($offers->isEmpty())
            <div class="rounded-3xl border border-dashed border-ink-200 bg-white p-12 text-center">
                <x-icon name="{{ $q !== '' ? 'search' : 'sun' }}" :size="32" class="mx-auto text-accent" />
                <p class="mx-auto mt-4 max-w-md text-ink-600">{{ $q !== '' || $category ? $page['no_result'] : $page['empty'] }}</p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    @if ($q !== '' || $category)
                        <a href="{{ route('offers') }}" class="btn-ghost">{{ __('ui.nav.all_offers') }}</a>
                    @endif
                    <a href="{{ Site::whatsapp(__('ui.whatsapp.about', ['subject' => $q !== '' ? $q : __('ui.nav.offers')])) }}" target="_blank" rel="noopener" class="btn-whatsapp"><x-icon name="whatsapp" :size="16" /> WhatsApp</a>
                    <a href="{{ route('appointment', ['service' => 'circuits-touristiques-et-sejours']) }}" class="btn-primary">{{ __('ui.cta.appointment') }}</a>
                </div>
            </div>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($offers as $offer)
                    <x-offer-card :offer="$offer" />
                @endforeach
            </div>
        @endif

        <p class="mt-10 flex gap-2 text-sm text-ink-500"><x-icon name="info" :size="17" class="mt-0.5 shrink-0 text-accent" /> {{ $page['note'] }}</p>
    </div>
</section>

@endsection
