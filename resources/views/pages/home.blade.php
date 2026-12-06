@extends('layouts.app')

@section('title', __('content.home.meta_title'))
@section('description', __('content.home.meta_description'))
@section('og_image', Site::image('hero'))

@php
    $groups = Site::servicesByCategory();
    $social = array_filter(config('travel.social', []));
@endphp

@section('content')

{{-- Hero --}}
<section class="relative isolate overflow-hidden bg-ink-950 text-white">
    <img src="{{ Site::image('hero') }}" alt="" class="hero-bg absolute inset-0 -z-10 h-full w-full object-cover opacity-40" fetchpriority="high" decoding="async">
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-ink-950 via-ink-950/85 to-ink-950/30"></div>

    <div class="container grid gap-12 pb-20 pt-16 md:pb-28 md:pt-24 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-7">
            <p class="hero-in mb-7 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/5 px-4 py-1.5 text-xs font-semibold uppercase tracking-[0.14em] text-white backdrop-blur">
                <span class="h-1.5 w-1.5 rounded-full bg-accent"></span> {{ __('content.home.eyebrow') }}
            </p>
            <h1 class="hero-in text-display-xl text-balance text-white" style="--d: 120ms">
                {{ __('content.home.title') }}
                <span class="block text-accent">{{ __('content.home.title_accent') }}</span>
            </h1>
            <p class="hero-in mt-7 max-w-xl text-lg leading-relaxed text-ink-100 text-pretty" style="--d: 260ms">{{ __('content.home.lead') }}</p>
            <div class="hero-in mt-10 flex flex-wrap gap-3" style="--d: 400ms">
                <a href="{{ route('appointment') }}" class="btn-accent !px-7 !py-4"><x-icon name="calendar" :size="17" /> {{ __('ui.cta.appointment') }}</a>
                <a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener" class="btn-whatsapp !px-7 !py-4"><x-icon name="whatsapp" :size="17" /> WhatsApp</a>
                <a href="{{ route('offers') }}" class="btn-outline-light !px-7 !py-4">{{ __('ui.cta.offers') }} <x-icon name="arrow-right" :size="16" /></a>
            </div>
        </div>

        <div class="lg:col-span-5">
            <div class="hero-in rounded-3xl border border-white/15 bg-white/10 p-7 backdrop-blur-md md:p-8" style="--d: 520ms">
                <p class="font-display text-xl font-bold text-white">{{ __('content.home.one_address_title') }}</p>
                <ul class="mt-5 space-y-3.5">
                    @foreach (__('content.home.one_address') as $line)
                        <li class="flex gap-3 text-[15px] text-ink-50">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-accent text-white"><x-icon name="check" :size="12" :stroke="3" /></span>
                            {{ $line }}
                        </li>
                    @endforeach
                </ul>
                <div class="mt-7 flex flex-wrap gap-x-5 gap-y-2 border-t border-white/15 pt-5 text-sm text-ink-100">
                    <span class="flex items-center gap-2"><x-icon name="clock" :size="15" class="text-accent" /> {{ __('content.hours.short') }}</span>
                    @foreach (Site::phones() as $phone)
                        <a href="{{ Site::tel($phone) }}" class="flex items-center gap-2 hover:text-white"><x-icon name="phone" :size="15" class="text-accent" /> {{ $phone }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Destinations qui défilent --}}
    @php $ticker = __('content.home.ticker'); @endphp
    <div class="overflow-hidden border-t border-white/10 bg-ink-950/60 py-4" aria-hidden="true">
        <div class="flex w-max animate-ticker gap-10 whitespace-nowrap font-display text-lg font-bold text-white/70 motion-reduce:animate-none">
            @foreach (array_merge($ticker, $ticker) as $city)
                <span class="flex items-center gap-10">{{ $city }} <x-icon name="plane" :size="16" class="text-accent" /></span>
            @endforeach
        </div>
    </div>
</section>

{{-- Chiffres clés --}}
<section class="border-b border-line bg-white">
    <div class="container grid divide-y divide-line sm:grid-cols-3 sm:divide-x sm:divide-y-0" data-reveal-stagger="120">
        @foreach (__('content.home.stats') as $stat)
            <div class="px-2 py-8 text-center sm:px-6">
                <p class="font-display text-3xl font-extrabold text-ink-900 md:text-4xl" data-count>{{ $stat['value'] }}</p>
                <p class="mt-1 text-sm text-ink-500">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Services, par catégorie --}}
<section class="section">
    <div class="container">
        <div class="mx-auto max-w-3xl text-center" data-reveal>
            <p class="eyebrow mb-4 justify-center">{{ __('content.home.services_eyebrow') }}</p>
            <h2 class="text-display-md text-balance">{{ __('content.home.services_title') }}</h2>
            <p class="mt-4 text-ink-500">{{ __('content.home.services_lead') }}</p>
        </div>

        @foreach ($groups as $catKey => $group)
            <div class="mt-16">
                <div class="mb-6 flex flex-wrap items-end justify-between gap-4" data-reveal>
                    <div>
                        <h3 class="text-2xl">{{ $group['title'] }}</h3>
                        <p class="mt-1 text-sm text-ink-500">{{ $group['lead'] }}</p>
                    </div>
                    <a href="{{ route('services') }}#{{ $catKey }}" class="link-arrow">{{ __('ui.nav.all_services') }} <x-icon name="arrow-right" :size="15" /></a>
                </div>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger>
                    @foreach ($group['items'] as $slug => $service)
                        <x-service-card :slug="$slug" :service="$service" />
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- Canada : résidence permanente --}}
<section class="bg-ink-900 text-white">
    <div class="container grid gap-12 py-20 md:py-24 lg:grid-cols-12 lg:items-center">
        <div class="lg:col-span-7">
            <p class="eyebrow mb-5 text-accent" data-reveal>{{ __('content.home.canada_eyebrow') }}</p>
            <h2 class="text-display-lg text-balance text-white" data-reveal style="--reveal-delay: 80ms">{{ __('content.home.canada_title') }}</h2>
            <p class="mt-6 max-w-2xl text-lg leading-relaxed text-ink-100" data-reveal style="--reveal-delay: 160ms">{{ __('content.home.canada_lead') }}</p>
            <ol class="mt-10 grid gap-4 sm:grid-cols-2" data-reveal-stagger="100">
                @foreach (__('content.services_page.canada_steps') as $step)
                    <li class="flex gap-4 rounded-2xl border border-white/10 bg-white/5 p-5">
                        <span class="font-display text-2xl font-extrabold text-accent">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <p class="font-semibold text-white">{{ $step['title'] }}</p>
                            <p class="mt-1 text-sm text-ink-200">{{ $step['text'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
            <div class="mt-10 flex flex-wrap gap-3" data-reveal>
                <a href="{{ route('appointment', ['service' => 'analyse-et-evaluation-du-profil']) }}" class="btn-accent !px-7 !py-4">{{ __('content.home.canada_cta') }} <x-icon name="arrow-right" :size="16" /></a>
                <a href="{{ route('service.show', 'residence-permanente-entree-express') }}" class="btn-outline-light !px-7 !py-4">{{ __('content.home.canada_cta_2') }}</a>
            </div>
        </div>
        <div class="lg:col-span-5">
            <img src="{{ Site::image('canada_flyer') }}" alt="{{ __('content.home.canada_title') }}" loading="lazy" decoding="async" class="mx-auto w-full max-w-md rounded-3xl shadow-soft-lg" data-reveal="right">
        </div>
    </div>
</section>

{{-- Test d'admissibilité + FAQ --}}
<section class="section">
    <div class="container">
        <div class="grid overflow-hidden rounded-[32px] border border-line bg-white lg:grid-cols-2" data-reveal>
            <div class="p-8 md:p-12">
                <p class="eyebrow mb-4">{{ __('content.home.test_eyebrow') }}</p>
                <h2 class="text-display-md text-balance">{{ __('content.home.test_title') }}</h2>
                <p class="mt-4 text-ink-500">{{ __('content.home.test_lead') }}</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('eligibility') }}" class="btn-accent !px-6 !py-3.5"><x-icon name="target" :size="17" /> {{ __('ui.cta.test') }}</a>
                    <a href="{{ route('faq') }}" class="btn-ghost !px-6 !py-3.5">{{ __('ui.cta.faq') }}</a>
                </div>
            </div>
            <div class="border-t border-line bg-paper p-8 md:p-12 lg:border-l lg:border-t-0">
                <div class="divide-y divide-line">
                    @foreach ($faq as $item)
                        <details class="group py-4 first:pt-0">
                            <summary class="flex cursor-pointer list-none items-start justify-between gap-4 font-medium text-ink-900">
                                {{ $item['question'] }}
                                <x-icon name="plus" :size="18" class="mt-0.5 shrink-0 text-ink-400 transition-transform group-open:rotate-45" />
                            </summary>
                            <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-ink-600">{{ $item['answer'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Offres du moment --}}
@if ($offers->isNotEmpty())
    <section class="section border-t border-line bg-white">
        <div class="container">
            <div class="mb-10 flex flex-wrap items-end justify-between gap-6" data-reveal>
                <div class="max-w-2xl">
                    <p class="eyebrow mb-4">{{ __('content.home.offers_eyebrow') }}</p>
                    <h2 class="text-display-md">{{ __('content.home.offers_title') }}</h2>
                    <p class="mt-3 text-ink-500">{{ __('content.home.offers_lead') }}</p>
                </div>
                <a href="{{ route('offers') }}" class="btn-primary">{{ __('ui.nav.all_offers') }} <x-icon name="arrow-right" :size="16" /></a>
            </div>
            <div class="-mx-5 flex snap-x snap-mandatory gap-5 overflow-x-auto px-5 pb-4 sm:mx-0 sm:grid sm:grid-cols-2 sm:overflow-visible sm:px-0 lg:grid-cols-3" data-reveal-stagger>
                @foreach ($offers as $offer)
                    <x-offer-card :offer="$offer" class="w-[78%] shrink-0 snap-start sm:w-auto" />
                @endforeach
            </div>
            <p class="mt-6 text-xs text-ink-400">{{ __('content.offers_page.note') }}</p>
        </div>
    </section>
@endif

{{-- Pourquoi nous choisir --}}
<section class="section">
    <div class="container">
        <div class="mx-auto max-w-3xl text-center" data-reveal>
            <p class="eyebrow mb-4 justify-center">{{ __('content.home.why_eyebrow') }}</p>
            <h2 class="text-display-md text-balance">{{ __('content.home.why_title') }}</h2>
        </div>
        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4" data-reveal-stagger data-reveal-stagger-type="zoom">
            @foreach ($why as $item)
                <div class="rounded-3xl border border-line bg-white p-7">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-accent-soft text-accent"><x-icon :name="$item['icon']" :size="22" /></span>
                    <h3 class="mt-5 text-lg">{{ $item['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-500">{{ $item['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Témoignages --}}
@if ($testimonials)
    <section class="section border-y border-line bg-white">
        <div class="container">
            <div class="mb-12 flex flex-wrap items-end justify-between gap-6" data-reveal>
                <div>
                    <p class="eyebrow mb-4">{{ __('content.home.testimonials_eyebrow') }}</p>
                    <h2 class="text-display-md">{{ __('content.home.testimonials_title') }}</h2>
                </div>
                <a href="{{ route('about') }}#temoignages" class="link-arrow">{{ __('ui.cta.agency') }} <x-icon name="arrow-right" :size="15" /></a>
            </div>
            <div class="grid gap-5 md:grid-cols-3" data-reveal-stagger="140">
                @foreach ($testimonials as $t)
                    <figure class="flex flex-col rounded-3xl border border-line bg-paper p-7">
                        <x-icon name="quote" :size="28" class="text-accent" />
                        <blockquote class="mt-4 flex-1 text-[15px] leading-relaxed text-ink-700">{{ $t['text'] }}</blockquote>
                        <figcaption class="mt-6 flex items-center gap-3 border-t border-line pt-5">
                            @if (!empty($t['photo']))
                                <img src="{{ $t['photo'] }}" alt="" class="h-11 w-11 shrink-0 rounded-full object-cover" loading="lazy" width="44" height="44">
                            @else
                                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-ink-900 font-display font-bold text-white">{{ mb_strtoupper(mb_substr($t['name'], 0, 1)) }}</span>
                            @endif
                            <span>
                                <span class="block font-semibold text-ink-900">{{ $t['name'] }}</span>
                                <span class="block text-xs text-ink-500">{{ collect([$t['service'], $t['year']])->filter()->implode(' · ') }}</span>
                            </span>
                        </figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- Derniers conseils --}}
@if ($articles->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-6" data-reveal>
            <div>
                <p class="eyebrow mb-4">{{ __('content.home.articles_eyebrow') }}</p>
                <h2 class="text-display-md">{{ __('content.home.articles_title') }}</h2>
            </div>
            <a href="{{ route('blog') }}" class="link-arrow">{{ __('ui.cta.all_articles') }} <x-icon name="arrow-right" :size="15" /></a>
        </div>
        <div class="grid gap-6 md:grid-cols-3" data-reveal-stagger="140">
            @foreach ($articles as $post)
                @include('pages.partials.article-card', ['post' => $post])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Réseaux sociaux --}}
@if ($social)
    <section class="pb-20 md:pb-28">
        <div class="container">
            <div data-reveal="zoom" class="flex flex-col gap-8 rounded-[32px] bg-accent p-8 text-white md:flex-row md:items-center md:justify-between md:p-12">
                <div class="max-w-xl">
                    <h2 class="text-display-md text-white">{{ __('content.home.social_title') }}</h2>
                    <p class="mt-3 text-white/90">{{ __('content.home.social_lead') }}</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    @foreach ($social as $network => $url)
                        <a href="{{ $url }}" target="_blank" rel="noopener" class="btn bg-white !px-5 !py-3 font-semibold text-ink-900 hover:bg-ink-50">
                            <x-icon :name="$network" :size="18" /> {{ $network === 'tiktok' ? 'TikTok' : ucfirst($network) }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif

@endsection
