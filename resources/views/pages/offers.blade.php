@extends('layouts.app')

@section('title', $page['meta_title'])
@section('description', $page['meta_description'])

@section('content')

<x-page-hero :eyebrow="$page['eyebrow']" :title="$page['title']" :lead="$page['lead']"
             :crumbs="[['label' => __('ui.nav.offers')]]">
    <a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener" class="btn-whatsapp !px-7 !py-4"><x-icon name="whatsapp" :size="17" /> WhatsApp</a>
    <a href="{{ route('service.show', 'circuits-touristiques-et-sejours') }}" class="btn-ghost !px-7 !py-4">{{ __('content.services.circuits-touristiques-et-sejours.nav') }} <x-icon name="arrow-right" :size="16" /></a>
</x-page-hero>

<section class="section">
    <div class="container">
        @if ($categories->count() > 1)
            <nav class="mb-10 flex flex-wrap gap-2" aria-label="{{ __('ui.nav.offers') }}">
                <a href="{{ route('offers') }}" @class(['rounded-full border px-4 py-2 text-sm font-medium transition', 'border-ink-900 bg-ink-900 text-white' => !$category, 'border-line bg-white text-ink-700 hover:border-ink-900' => $category])>{{ __('ui.nav.all_offers') }}</a>
                @foreach ($categories as $cat)
                    <a href="{{ route('offers', ['categorie' => $cat]) }}" @class(['rounded-full border px-4 py-2 text-sm font-medium transition', 'border-ink-900 bg-ink-900 text-white' => $category === $cat, 'border-line bg-white text-ink-700 hover:border-ink-900' => $category !== $cat])>{{ \App\Models\Offer::CATEGORIES[$cat][app()->getLocale()] ?? $cat }}</a>
                @endforeach
            </nav>
        @endif

        @if ($offers->isEmpty())
            <div class="rounded-3xl border border-dashed border-ink-200 bg-white p-12 text-center">
                <x-icon name="sun" :size="32" class="mx-auto text-accent" />
                <p class="mx-auto mt-4 max-w-md text-ink-600">{{ $page['empty'] }}</p>
                <a href="{{ route('appointment', ['service' => 'circuits-touristiques-et-sejours']) }}" class="btn-primary mt-6">{{ __('ui.cta.appointment') }}</a>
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
