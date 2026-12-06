@extends('layouts.app')

@section('title', $about['meta_title'])
@section('description', $about['meta_description'])
@section('og_image', Site::image('about'))

@php $legal = config('travel.legal', []); @endphp

@section('content')

<x-page-hero :eyebrow="$about['eyebrow']" :title="$about['title']" :lead="$about['lead']" :image="Site::image('about')"
             :crumbs="[['label' => __('ui.nav.agency')]]">
    <a href="{{ route('appointment') }}" class="btn-accent !px-7 !py-4"><x-icon name="calendar" :size="16" /> {{ __('ui.cta.appointment') }}</a>
    <a href="{{ route('team') }}" class="btn-ghost !px-7 !py-4">{{ __('ui.cta.team') }} <x-icon name="arrow-right" :size="16" /></a>
</x-page-hero>

{{-- Chiffres --}}
<section class="border-b border-line bg-white">
    <div class="container grid divide-y divide-line sm:grid-cols-3 sm:divide-x sm:divide-y-0">
        @foreach ($about['stats'] as $stat)
            <div class="px-2 py-8 text-center sm:px-6">
                <p class="font-display text-3xl font-extrabold text-accent">{{ $stat['value'] }}</p>
                <p class="mt-1 text-sm text-ink-500">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Mission + histoire --}}
<section class="section">
    <div class="container grid gap-14 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <div class="rounded-3xl bg-ink-900 p-8 text-white md:p-10 lg:sticky lg:top-28">
                <p class="eyebrow mb-4 text-accent">{{ $about['mission_title'] }}</p>
                <p class="font-display text-2xl font-bold leading-snug text-white">{{ $about['mission'] }}</p>
                <p class="mt-8 font-display text-3xl font-extrabold text-accent">« {{ __('content.tagline') }} »</p>
            </div>
        </div>
        <div class="lg:col-span-7">
            <h2 class="text-display-md text-balance">{{ $about['story_title'] }}</h2>
            <div class="prose-content mt-8">
                @foreach ($about['story'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Valeurs --}}
<section class="section border-y border-line bg-white">
    <div class="container">
        <h2 class="text-display-md">{{ $about['values_title'] }}</h2>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($about['values'] as $value)
                <div class="rounded-3xl border border-line bg-paper p-7">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-ink-900 text-white"><x-icon :name="$value['icon']" :size="22" /></span>
                    <h3 class="mt-5 text-lg">{{ $value['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-ink-500">{{ $value['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Pourquoi nous --}}
<section class="section">
    <div class="container">
        <h2 class="text-display-md">{{ __('content.home.why_title') }}</h2>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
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
    <section id="temoignages" class="section scroll-mt-28 border-y border-line bg-white">
        <div class="container">
            <p class="eyebrow mb-4">{{ __('content.home.testimonials_eyebrow') }}</p>
            <h2 class="text-display-md">{{ __('content.home.testimonials_title') }}</h2>
            <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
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

{{-- L'agence en bref --}}
<section class="section">
    <div class="container grid gap-8 lg:grid-cols-2">
        <div class="rounded-3xl border border-line bg-white p-8">
            <h2 class="text-2xl">{{ $about['brief_title'] }}</h2>
            <dl class="mt-6 space-y-4 text-sm">
                <div class="flex gap-3"><dt class="w-28 shrink-0 text-ink-400">{{ __('ui.labels.address') }}</dt><dd class="text-ink-900">{{ config('travel.contact.address') }}</dd></div>
                <div class="flex gap-3"><dt class="w-28 shrink-0 text-ink-400">{{ __('ui.labels.hours') }}</dt><dd class="text-ink-900">{{ __('content.hours.text') }}</dd></div>
                <div class="flex gap-3"><dt class="w-28 shrink-0 text-ink-400">{{ __('ui.labels.phones') }}</dt><dd class="text-ink-900">{!! collect(Site::phones())->map(fn ($p) => '<a class="hover:text-accent" href="' . e(Site::tel($p)) . '">' . e($p) . '</a>')->implode('<br>') !!}</dd></div>
                <div class="flex gap-3"><dt class="w-28 shrink-0 text-ink-400">{{ __('ui.labels.email') }}</dt><dd><a href="mailto:{{ config('travel.contact.email') }}" class="text-ink-900 hover:text-accent">{{ config('travel.contact.email') }}</a></dd></div>
                @if (!empty($legal['rccm']))
                    <div class="flex gap-3"><dt class="w-28 shrink-0 text-ink-400">{{ __('ui.labels.rccm') }}</dt><dd class="text-ink-900">{{ $legal['rccm'] }}</dd></div>
                    <div class="flex gap-3"><dt class="w-28 shrink-0 text-ink-400">{{ __('ui.labels.niu') }}</dt><dd class="text-ink-900">{{ $legal['niu'] }}</dd></div>
                @endif
            </dl>
        </div>
        <div class="rounded-3xl border border-line bg-white p-8">
            <h2 class="text-2xl">{{ __('content.payment.title') }}</h2>
            <ul class="mt-6 grid grid-cols-2 gap-3">
                @foreach (__('content.payment.methods') as $method)
                    <li class="flex items-center gap-2.5 rounded-2xl bg-paper px-4 py-3 text-sm font-medium text-ink-900"><x-icon name="wallet" :size="17" class="text-accent" /> {{ $method }}</li>
                @endforeach
            </ul>
            <p class="mt-5 flex gap-2 text-xs leading-relaxed text-ink-500"><x-icon name="alert" :size="15" class="mt-px shrink-0 text-accent" /> {{ __('content.payment.warning') }}</p>
        </div>
    </div>
</section>

@endsection
