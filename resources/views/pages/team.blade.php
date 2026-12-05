@extends('layouts.app')

@section('title', $page['meta_title'])
@section('description', $page['meta_description'])

@section('content')

<x-page-hero :eyebrow="$page['eyebrow']" :title="$page['title']" :lead="$page['lead']"
             :crumbs="[['label' => __('ui.nav.agency'), 'url' => route('about')], ['label' => __('ui.nav.team')]]">
    <x-slot:aside>
        <x-hero-mosaic variant="grid" position="object-top"
                       :images="collect($page['members'])->map(fn ($m, $key) => ['src' => Site::image('team.' . $key), 'alt' => $m['name']])->values()->all()">
            <p class="flex items-center gap-2 font-semibold text-ink-900"><x-icon name="users" :size="18" class="text-accent" /> {{ __('ui.hero.team', ['count' => count($page['members'])]) }}</p>
            <p class="mt-0.5 text-sm text-ink-500">{{ __('ui.hero.team_place') }}</p>
        </x-hero-mosaic>
    </x-slot:aside>
</x-page-hero>

<section class="section">
    <div class="container grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($page['members'] as $key => $member)
            <article class="overflow-hidden rounded-3xl border border-line bg-white">
                <div class="relative aspect-square bg-ink-100">
                    @if (Site::image('team.' . $key))
                        <img src="{{ Site::image('team.' . $key) }}" alt="{{ $member['name'] }}" loading="lazy" decoding="async" class="absolute inset-0 h-full w-full object-cover object-top">
                    @endif
                </div>
                <div class="p-6">
                    <h2 class="text-lg">{{ $member['name'] }}</h2>
                    <p class="mt-1 text-sm font-semibold text-accent">{{ $member['role'] }}</p>
                    <p class="mt-3 text-sm leading-relaxed text-ink-500">{{ $member['bio'] }}</p>
                </div>
            </article>
        @endforeach
    </div>
</section>

<section class="pb-20 md:pb-28">
    <div class="container">
        <div class="grid gap-8 rounded-[32px] bg-ink-900 p-8 text-white md:p-12 lg:grid-cols-2 lg:items-center">
            <div>
                <h2 class="text-display-md text-white">{{ $page['where_title'] }}</h2>
                <ul class="mt-6 space-y-3 text-ink-100">
                    <li class="flex gap-3"><x-icon name="map-pin" :size="18" class="mt-0.5 shrink-0 text-accent" /> {{ config('travel.contact.address') }}</li>
                    <li class="flex gap-3"><x-icon name="clock" :size="18" class="mt-0.5 shrink-0 text-accent" /> {{ __('content.hours.text') }}</li>
                    @foreach (Site::phones() as $phone)
                        <li class="flex gap-3"><x-icon name="phone" :size="18" class="mt-0.5 shrink-0 text-accent" /> <a href="{{ Site::tel($phone) }}" class="hover:text-white">{{ $phone }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="flex flex-wrap gap-3 lg:justify-end">
                <a href="{{ route('appointment') }}" class="btn-accent !px-7 !py-4"><x-icon name="calendar" :size="16" /> {{ __('ui.cta.appointment') }}</a>
                <a href="{{ Site::whatsapp() }}" target="_blank" rel="noopener" class="btn-whatsapp !px-7 !py-4"><x-icon name="whatsapp" :size="17" /> WhatsApp</a>
            </div>
        </div>
    </div>
</section>

@endsection
