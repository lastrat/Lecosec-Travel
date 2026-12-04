@extends('layouts.app')

@section('title', $page['meta_title'])
@section('description', $page['meta_description'])

@php $rp = Site::content('services.' . $featured); @endphp

@section('content')

<x-page-hero :eyebrow="$page['eyebrow']" :title="$page['title']" :lead="$page['lead']"
             :crumbs="[['label' => __('ui.nav.services')]]">
    <a href="{{ route('appointment') }}" class="btn-accent !px-7 !py-4"><x-icon name="calendar" :size="16" /> {{ __('ui.cta.appointment') }}</a>
    <a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener" class="btn-ghost !px-7 !py-4"><x-icon name="whatsapp" :size="17" class="text-whatsapp" /> {{ __('ui.cta.advisor') }}</a>
</x-page-hero>

{{-- À la une : Canada --}}
<section class="section pb-0">
    <div class="container">
        <div class="grid overflow-hidden rounded-[32px] bg-ink-900 text-white lg:grid-cols-12">
            <div class="p-8 md:p-12 lg:col-span-7">
                <p class="inline-flex items-center gap-2 rounded-full bg-accent px-3 py-1 text-xs font-semibold uppercase tracking-wider text-white"><x-icon name="star" :size="13" /> {{ $page['featured_eyebrow'] }}</p>
                <h2 class="mt-6 text-display-md text-white">{{ $page['canada_title'] }}</h2>
                <p class="mt-4 max-w-2xl text-ink-100">{{ $page['canada_lead'] }}</p>
                <ol class="mt-8 grid gap-3 sm:grid-cols-2">
                    @foreach ($page['canada_steps'] as $step)
                        <li class="flex gap-3 rounded-2xl bg-white/5 p-4">
                            <span class="font-display text-xl font-extrabold text-accent">{{ $loop->iteration }}</span>
                            <span><span class="block font-semibold text-white">{{ $step['title'] }}</span><span class="mt-0.5 block text-sm text-ink-200">{{ $step['text'] }}</span></span>
                        </li>
                    @endforeach
                </ol>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('service.show', $featured) }}" class="btn-accent !px-6 !py-3.5">{{ $rp['nav'] }} <x-icon name="arrow-right" :size="16" /></a>
                    <a href="{{ route('eligibility') }}" class="btn-outline-light !px-6 !py-3.5"><x-icon name="target" :size="16" /> {{ __('ui.cta.test') }}</a>
                </div>
            </div>
            <div class="relative min-h-[320px] lg:col-span-5">
                <img src="{{ Site::image('canada_flyer') }}" alt="" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover object-top">
            </div>
        </div>
    </div>
</section>

@foreach ($groups as $catKey => $group)
    <section id="{{ $catKey }}" class="section scroll-mt-28 {{ $loop->last ? '' : 'pb-0' }}">
        <div class="container">
            <div class="mb-10 max-w-3xl">
                <p class="eyebrow mb-4">{{ $group['nav'] }}</p>
                <h2 class="text-display-md">{{ $group['title'] }}</h2>
                <p class="mt-3 text-ink-500">{{ $group['lead'] }}</p>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($group['items'] as $slug => $service)
                    <x-service-card :slug="$slug" :service="$service" :image="true" />
                @endforeach
                @if ($catKey === 'voyage')
                    <a href="{{ route('offers') }}" class="group flex flex-col justify-between rounded-3xl bg-accent p-7 text-white transition hover:bg-accentHover">
                        <x-icon name="sun" :size="28" />
                        <div class="mt-10">
                            <p class="font-display text-2xl font-bold">{{ __('content.offers_page.title') }}</p>
                            <p class="mt-2 text-sm text-white/90">{{ __('content.offers_page.lead') }}</p>
                            <span class="mt-5 inline-flex items-center gap-1.5 text-sm font-semibold">{{ __('ui.nav.all_offers') }} <x-icon name="arrow-right" :size="15" /></span>
                        </div>
                    </a>
                @endif
            </div>
        </div>
    </section>
@endforeach

{{-- Vous hésitez ? --}}
<section class="pb-20 md:pb-28">
    <div class="container">
        <div class="flex flex-col gap-6 rounded-[32px] border border-line bg-white p-8 md:flex-row md:items-center md:justify-between md:p-12">
            <div class="max-w-2xl">
                <h2 class="text-display-md">{{ $page['hesitate_title'] }}</h2>
                <p class="mt-3 text-ink-500">{{ $page['hesitate_lead'] }}</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('appointment', ['service' => 'conseils-et-accompagnement']) }}" class="btn-primary !px-6 !py-3.5"><x-icon name="calendar" :size="16" /> {{ __('ui.cta.appointment') }}</a>
                <a href="{{ route('faq') }}" class="btn-ghost !px-6 !py-3.5">{{ __('ui.nav.faq') }}</a>
            </div>
        </div>
    </div>
</section>

@endsection
