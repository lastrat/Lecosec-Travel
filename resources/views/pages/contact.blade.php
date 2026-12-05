@extends('layouts.app')

@section('title', $page['meta_title'])
@section('description', $page['meta_description'])

@php
    $contact = config('travel.contact');
    $social = array_filter(config('travel.social', []));
    // Lien (et non carte intégrée) : aucun cookie tiers n'est déposé.
    $mapUrl = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('LECOSEC TRAVEL’S ' . $contact['address']);
@endphp

@push('head')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org', '@type' => 'TravelAgency',
    'name' => config('travel.name'), 'url' => url('/'), 'logo' => Site::image('logo'),
    'email' => $contact['email'], 'telephone' => Site::phones(),
    'address' => ['@type' => 'PostalAddress', 'streetAddress' => 'Bonamoussadi', 'addressLocality' => 'Douala', 'addressCountry' => 'CM'],
    'openingHours' => 'Mo-Sa 08:00-17:00',
    'sameAs' => array_values($social),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')

<x-page-hero :eyebrow="$page['eyebrow']" :title="$page['title']" :lead="$page['lead']" :image="Site::image('office')" :crumbs="[['label' => __('ui.nav.contact')]]" />

<section class="section">
    <div class="container grid gap-12 lg:grid-cols-12">
        <aside class="space-y-4 lg:col-span-4">
            <a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener" class="group flex items-center gap-4 rounded-3xl bg-whatsapp p-6 text-white transition hover:brightness-110">
                <x-icon name="whatsapp" :size="28" />
                <span class="flex-1">
                    <span class="block text-lg font-semibold">WhatsApp</span>
                    <span class="block text-sm text-white/85">{{ __('ui.cta.advisor') }}</span>
                </span>
                <x-icon name="arrow-up-right" :size="20" />
            </a>
            <a href="{{ route('appointment') }}" class="group flex items-center gap-4 rounded-3xl bg-accent p-6 text-white transition hover:bg-accentHover">
                <x-icon name="calendar" :size="26" />
                <span class="flex-1 text-lg font-semibold">{{ __('ui.cta.appointment') }}</span>
                <x-icon name="arrow-right" :size="20" />
            </a>

            <dl class="card divide-y divide-line">
                <div class="flex gap-4 p-6">
                    <x-icon name="phone" :size="20" class="mt-0.5 shrink-0 text-accent" />
                    <div><dt class="text-sm text-ink-500">{{ __('ui.labels.phones') }}</dt>
                        <dd class="space-y-0.5">@foreach (Site::phones() as $phone)<a href="{{ Site::tel($phone) }}" class="block font-medium text-ink-900 hover:text-accent">{{ $phone }}</a>@endforeach</dd></div>
                </div>
                @if ($contact['email'])
                    <div class="flex gap-4 p-6">
                        <x-icon name="mail" :size="20" class="mt-0.5 shrink-0 text-accent" />
                        <div><dt class="text-sm text-ink-500">{{ __('ui.labels.email') }}</dt><dd><a href="mailto:{{ $contact['email'] }}" class="font-medium text-ink-900 hover:text-accent">{{ $contact['email'] }}</a></dd></div>
                    </div>
                @endif
                @if ($contact['address'])
                    <div class="flex gap-4 p-6">
                        <x-icon name="map-pin" :size="20" class="mt-0.5 shrink-0 text-accent" />
                        <div><dt class="text-sm text-ink-500">{{ __('ui.labels.address') }}</dt>
                            <dd class="font-medium text-ink-900">{{ $contact['address'] }}</dd>
                            <dd><a href="{{ $mapUrl }}" target="_blank" rel="noopener" class="mt-1 inline-flex items-center gap-1 text-sm text-accent hover:underline">{{ $page['map_title'] }} <x-icon name="external-link" :size="13" /></a></dd></div>
                    </div>
                @endif
                <div class="flex gap-4 p-6">
                    <x-icon name="clock" :size="20" class="mt-0.5 shrink-0 text-accent" />
                    <div><dt class="text-sm text-ink-500">{{ __('ui.labels.hours') }}</dt><dd class="font-medium text-ink-900">{{ __('content.hours.text') }}</dd></div>
                </div>
                <div class="flex gap-4 p-6">
                    <x-icon name="wallet" :size="20" class="mt-0.5 shrink-0 text-accent" />
                    <div><dt class="text-sm text-ink-500">{{ __('content.payment.title') }}</dt><dd class="font-medium text-ink-900">{{ implode(' · ', __('content.payment.methods')) }}</dd></div>
                </div>
                @if ($social)
                    <div class="flex flex-wrap gap-2 p-6">
                        @foreach ($social as $network => $url)
                            <a href="{{ $url }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 rounded-full border border-line px-3.5 py-2 text-sm font-medium text-ink-700 hover:border-ink-900 hover:text-ink-900">
                                <x-icon :name="$network" :size="15" /> {{ $network === 'tiktok' ? 'TikTok' : ucfirst($network) }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </dl>

            <a href="{{ route('faq') }}" class="flex items-center justify-between gap-4 rounded-3xl border border-line bg-white p-6 hover:border-ink-900">
                <span><span class="block text-sm text-ink-500">{{ $page['faq_title'] }}</span><span class="block font-semibold text-ink-900">{{ $page['faq_cta'] }}</span></span>
                <x-icon name="arrow-right" :size="18" />
            </a>
        </aside>

        <div class="lg:col-span-8">
            <div class="card p-6 shadow-soft sm:p-10">
                <x-request-form :type="$type" :selectable="true" :title="$page['form_title']" :lead="$page['form_lead']" />
            </div>
        </div>
    </div>
</section>

@endsection
