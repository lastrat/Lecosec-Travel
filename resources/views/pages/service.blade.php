@extends('layouts.app')

@section('title', $service['title'])
@section('description', $service['short'])
@section('og_image', Site::image('services.' . $key))

@php
    $category = Site::content('categories.' . $service['category']);
    $docs = Site::content('documents_block');
    $requestUrl = route('appointment', ['service' => $key]);
@endphp

@section('content')

{{-- En-tête --}}
<section class="relative isolate overflow-hidden bg-ink-950 text-white">
    <img src="{{ Site::image('services.' . $key) }}" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover opacity-35" fetchpriority="high" decoding="async">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-ink-950 via-ink-950/85 to-ink-950/40"></div>
    <div class="container pb-16 pt-10 md:pb-24 md:pt-14">
        <x-breadcrumbs :light="true" :items="[['label' => __('ui.nav.services'), 'url' => route('services')], ['label' => $category['nav'], 'url' => route('services') . '#' . $service['category']], ['label' => $service['nav']]]" class="mb-12" />
        <div class="max-w-3xl">
            <p class="mb-6 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/5 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.14em]">
                <x-icon :name="$service['icon']" :size="14" class="text-accent" /> {{ $category['title'] }}
            </p>
            <h1 class="text-display-lg text-balance text-white">{{ $service['title'] }}</h1>
            <p class="mt-6 text-lg leading-relaxed text-ink-100">{{ $service['lead'] }}</p>
            <div class="mt-9 flex flex-wrap gap-3">
                <a href="{{ $requestUrl }}" class="btn-accent !px-7 !py-4">{{ __('ui.cta.request_service') }} <x-icon name="arrow-right" :size="16" /></a>
                <a href="{{ Site::whatsapp($service['whatsapp']) }}" target="_blank" rel="noopener" class="btn-whatsapp !px-7 !py-4"><x-icon name="whatsapp" :size="17" /> WhatsApp</a>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container grid gap-12 lg:grid-cols-12">
        <div class="space-y-14 lg:col-span-8">
            {{-- Présentation --}}
            <div>
                <p class="text-xl leading-relaxed text-ink-800">{{ $service['body'] }}</p>
                @if (!empty($service['note']))
                    <p class="mt-5 flex gap-3 rounded-2xl bg-accent-soft p-5 text-[15px] leading-relaxed text-ink-900">
                        <x-icon name="info" :size="19" class="mt-0.5 shrink-0 text-accent" /> {{ $service['note'] }}
                    </p>
                @endif
            </div>

            {{-- Avantages --}}
            @if (!empty($service['benefits']))
                <div>
                    <h2 class="text-2xl">{{ __('ui.labels.benefits') }}</h2>
                    <ul class="mt-6 grid gap-4 sm:grid-cols-{{ min(3, count($service['benefits'])) }}">
                        @foreach ($service['benefits'] as $benefit)
                            <li class="rounded-2xl border border-line bg-white p-5">
                                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-ink-900 text-white"><x-icon name="check" :size="16" :stroke="2.5" /></span>
                                <p class="mt-4 text-[15px] leading-relaxed text-ink-700">{{ $benefit }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Étapes --}}
            @if (!empty($service['steps']))
                <div>
                    <h2 class="text-2xl">{{ __('ui.labels.steps') }}</h2>
                    <ol class="relative mt-8 space-y-6 border-l-2 border-line pl-8">
                        @foreach ($service['steps'] as $step)
                            <li class="relative">
                                <span class="absolute -left-[49px] flex h-8 w-8 items-center justify-center rounded-full bg-accent font-display text-sm font-bold text-white ring-4 ring-paper">{{ $loop->iteration }}</span>
                                <h3 class="font-sans text-base font-semibold text-ink-900">{{ $step['title'] }}</h3>
                                <p class="mt-1 text-[15px] text-ink-500">{{ $step['text'] }}</p>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif

            {{-- Tableau (preuves de fonds) --}}
            @if (!empty($service['table']))
                <div>
                    <h2 class="text-2xl">{{ $service['table']['title'] }}</h2>
                    <div class="mt-6 overflow-x-auto">
                        <table class="data-table">
                            <thead><tr>@foreach ($service['table']['head'] as $th)<th scope="col">{{ $th }}</th>@endforeach</tr></thead>
                            <tbody>
                                @foreach ($service['table']['rows'] as $row)
                                    <tr><td>{{ $row[0] }}</td><td class="font-semibold text-ink-900">{{ $row[1] }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <ul class="mt-4 space-y-1.5 text-sm text-ink-500">
                        @foreach ($service['table']['notes'] as $note)
                            <li class="flex gap-2"><span class="text-accent">•</span> {{ $note }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Documents --}}
            @if (!empty($service['documents']))
                <div>
                    <h2 class="text-2xl">{{ __('ui.labels.documents') }}</h2>
                    <ul class="mt-6 grid gap-3 sm:grid-cols-2">
                        @foreach ($service['documents'] as $doc)
                            <li class="flex gap-3 rounded-2xl border border-line bg-white p-4 text-[15px] text-ink-700">
                                <x-icon name="file-text" :size="18" class="mt-0.5 shrink-0 text-accent" /> {{ $doc }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Confidentialité des documents --}}
            <div class="rounded-3xl border border-line bg-white p-7 md:p-8">
                <h2 class="flex items-center gap-3 text-xl"><x-icon name="lock" :size="20" class="text-accent" /> {{ $docs['title'] }}</h2>
                <p class="mt-3 text-[15px] text-ink-600">{{ $docs['text'] }}</p>
                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    <p class="rounded-2xl bg-paper p-4 text-sm leading-relaxed text-ink-600">{{ $docs['physical'] }}</p>
                    <p class="rounded-2xl bg-paper p-4 text-sm leading-relaxed text-ink-600">{{ $docs['digital'] }}</p>
                </div>
            </div>

            <x-notice>{{ $service['disclaimer'] }}</x-notice>
        </div>

        {{-- Colonne d'action --}}
        <aside class="lg:col-span-4">
            <div class="space-y-5 lg:sticky lg:top-28">
                <div class="rounded-3xl bg-ink-900 p-7 text-white">
                    <p class="font-display text-xl font-bold text-white">{{ __('ui.cta.request_service') }}</p>
                    <p class="mt-2 text-sm text-ink-200">{{ __('content.appointment.lead') }}</p>
                    <div class="mt-6 grid gap-2.5">
                        <a href="{{ $requestUrl }}" class="btn-accent w-full"><x-icon name="calendar" :size="16" /> {{ __('ui.cta.appointment') }}</a>
                        <a href="{{ Site::whatsapp($service['whatsapp']) }}" target="_blank" rel="noopener" class="btn-whatsapp w-full"><x-icon name="whatsapp" :size="16" /> WhatsApp</a>
                        @foreach (Site::phones() as $phone)
                            <a href="{{ Site::tel($phone) }}" class="btn-outline-light w-full !py-2.5"><x-icon name="phone" :size="15" /> {{ $phone }}</a>
                        @endforeach
                    </div>
                    <p class="mt-5 flex items-center gap-2 text-xs text-ink-300"><x-icon name="clock" :size="14" /> {{ __('content.hours.text') }}</p>
                </div>

                @if ($service['category'] === 'immigration')
                    <a href="{{ route('eligibility') }}" class="group flex items-center gap-4 rounded-3xl border border-accent/30 bg-accent-soft p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-accent text-white"><x-icon name="target" :size="20" /></span>
                        <span class="font-semibold text-ink-900">{{ __('ui.cta.test') }}</span>
                        <x-icon name="arrow-right" :size="16" class="ml-auto text-ink-900 transition-transform group-hover:translate-x-0.5" />
                    </a>
                @endif

                @if ($articles->isNotEmpty())
                    <div class="rounded-3xl border border-line bg-white p-6">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-400">{{ __('ui.labels.related_articles') }}</p>
                        <ul class="mt-4 space-y-3">
                            @foreach ($articles as $a)
                                <li><a href="{{ route('blog.show', $a) }}" class="flex gap-2 text-sm font-medium text-ink-900 hover:text-accent"><x-icon name="book-open" :size="16" class="mt-0.5 shrink-0 text-accent" /> {{ $a->t('title') }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </aside>
    </div>
</section>

{{-- Offres (services voyage) --}}
@if ($offers->isNotEmpty())
    <section class="section border-t border-line bg-white">
        <div class="container">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-6">
                <h2 class="text-display-md">{{ __('content.home.offers_title') }}</h2>
                <a href="{{ route('offers') }}" class="link-arrow">{{ __('ui.nav.all_offers') }} <x-icon name="arrow-right" :size="15" /></a>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($offers as $offer)
                    <x-offer-card :offer="$offer" />
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- Autres services de la catégorie --}}
<section class="section {{ $offers->isNotEmpty() ? '' : 'border-t border-line bg-white' }}">
    <div class="container">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-6">
            <h2 class="text-display-md">{{ __('ui.labels.other_services') }}</h2>
            <a href="{{ route('services') }}" class="link-arrow">{{ __('ui.nav.all_services') }} <x-icon name="arrow-right" :size="15" /></a>
        </div>
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach (array_slice($others, 0, 6, true) as $slug => $other)
                <x-service-card :slug="$slug" :service="$other" />
            @endforeach
        </div>
    </div>
</section>

@endsection
