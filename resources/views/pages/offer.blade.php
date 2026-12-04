@extends('layouts.app')

@section('title', $offer->t('title'))
@section('description', $offer->t('summary'))
@section('og_image', $offer->imageUrl() ?: Site::image('travel'))

@php
    $facts = array_filter([
        ['icon' => 'map-pin', 'label' => __('content.offers_page.departure'), 'value' => $offer->t('departure')],
        ['icon' => 'clock', 'label' => __('content.offers_page.duration'), 'value' => $offer->t('duration')],
        ['icon' => 'calendar', 'label' => __('content.offers_page.valid'), 'value' => $offer->t('dates')],
    ], fn ($f) => !empty($f['value']));
    $lists = [
        'included' => ['icon' => 'check-circle', 'title' => __('content.offers_page.included')],
        'highlights' => ['icon' => 'star', 'title' => __('content.offers_page.highlights')],
        'documents' => ['icon' => 'file-text', 'title' => __('content.offers_page.documents')],
        'notes' => ['icon' => 'info', 'title' => __('content.offers_page.conditions')],
    ];
    $wa = __('content.offers_page.whatsapp', ['offer' => $offer->t('title')]);
    $expired = $offer->isExpired();
@endphp

@section('content')

<section class="border-b border-line">
    <div class="container pb-14 pt-10 md:pb-20 md:pt-14">
        <x-breadcrumbs :items="[['label' => __('ui.nav.offers'), 'url' => route('offers')], ['label' => $offer->t('title')]]" class="mb-10" />

        <div class="grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <div class="overflow-hidden rounded-[28px] border border-line bg-white">
                    <img src="{{ $offer->imageUrl() ?: Site::image('travel') }}" alt="{{ $offer->t('title') }}" fetchpriority="high" decoding="async" class="w-full">
                </div>
            </div>

            <div class="lg:col-span-7">
                <p class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-accent-soft px-3 py-1 text-xs font-semibold text-accent">{{ $offer->categoryLabel() }}</span>
                    @if ($offer->t('destination'))
                        <span class="flex items-center gap-1.5 text-sm text-ink-500"><x-icon name="map-pin" :size="14" /> {{ $offer->t('destination') }}</span>
                    @endif
                </p>
                <h1 class="mt-5 text-display-lg text-balance">{{ $offer->t('title') }}</h1>
                @if ($offer->t('summary'))
                    <p class="lead mt-5">{{ $offer->t('summary') }}</p>
                @endif

                @if ($expired)
                    <p class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm font-medium text-amber-900">{{ $page['expired'] }}</p>
                @endif

                @if ($offer->t('price'))
                    <div class="mt-8 rounded-3xl bg-ink-900 p-6 text-white">
                        <p class="text-xs font-semibold uppercase tracking-wider text-ink-300">{{ $page['from'] }}</p>
                        <p class="mt-1 font-display text-3xl font-extrabold text-white">{{ $offer->t('price') }}</p>
                        @if ($offer->t('price_note'))
                            <p class="mt-1 text-sm text-ink-200">{{ $offer->t('price_note') }}</p>
                        @endif
                    </div>
                @endif

                @if ($facts)
                    <dl class="mt-6 grid gap-3 sm:grid-cols-3">
                        @foreach ($facts as $fact)
                            <div class="rounded-2xl border border-line bg-white p-4">
                                <dt class="flex items-center gap-1.5 text-xs font-medium uppercase tracking-wider text-ink-400"><x-icon :name="$fact['icon']" :size="13" /> {{ $fact['label'] }}</dt>
                                <dd class="mt-1.5 text-sm font-semibold text-ink-900">{{ $fact['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif

                @unless ($expired)
                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="#demande" class="btn-accent !px-7 !py-4">{{ $page['book'] }} <x-icon name="arrow-right" :size="16" /></a>
                        <a href="{{ Site::whatsapp($wa) }}" target="_blank" rel="noopener" class="btn-whatsapp !px-7 !py-4"><x-icon name="whatsapp" :size="17" /> {{ $page['book_whatsapp'] }}</a>
                    </div>
                @endunless

                <p class="mt-6 text-xs text-ink-400">{{ $page['note'] }}</p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container grid gap-12 lg:grid-cols-12">
        <div class="grid content-start gap-6 sm:grid-cols-2 lg:col-span-7">
            @foreach ($lists as $field => $meta)
                @php $items = $offer->t($field); @endphp
                @if ($items)
                    <div class="rounded-3xl border border-line bg-white p-6">
                        <h2 class="flex items-center gap-2.5 text-lg"><x-icon :name="$meta['icon']" :size="19" class="text-accent" /> {{ $meta['title'] }}</h2>
                        <ul class="mt-4 space-y-2.5">
                            @foreach ($items as $item)
                                <li class="flex gap-2.5 text-[15px] leading-relaxed text-ink-700"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-accent"></span> {{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @endforeach
            <x-notice class="sm:col-span-2">{{ __('ui.form.trip_notice') }} {{ __('content.payment.warning') }}</x-notice>
        </div>

        <div class="lg:col-span-5">
            @unless ($expired)
                <div class="rounded-3xl border border-line bg-white p-6 md:p-8 lg:sticky lg:top-28">
                    <x-request-form type="offre" :context="$offer->t('title', 'fr')" :destination="$offer->t('destination')"
                                    :title="$page['request_title']" :lead="$page['request_lead']" />
                </div>
            @endunless
        </div>
    </div>
</section>

@if ($others->isNotEmpty())
    <section class="section border-t border-line bg-white">
        <div class="container">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-6">
                <h2 class="text-display-md">{{ $page['others'] }}</h2>
                <a href="{{ route('offers') }}" class="link-arrow">{{ $page['all'] }} <x-icon name="arrow-right" :size="15" /></a>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($others as $other)
                    <x-offer-card :offer="$other" />
                @endforeach
            </div>
        </div>
    </section>
@endif

@endsection
