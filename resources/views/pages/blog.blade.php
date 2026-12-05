@extends('layouts.app')

@section('title', $page['meta_title'])
@section('description', $page['meta_description'])

@section('content')

<x-page-hero :eyebrow="$page['eyebrow']" :title="$page['title']" :lead="$page['lead']"
             :crumbs="[['label' => __('ui.nav.blog')]]">
    @if ($articles->isNotEmpty())
        <x-slot:aside>
            <x-hero-mosaic :images="$articles->filter(fn ($p) => $p->imageUrl())->take(3)->map(fn ($p) => ['src' => $p->imageUrl(), 'alt' => $p->t('title')])->values()->all()">
                <p class="flex items-center gap-2 font-semibold text-ink-900"><x-icon name="book-open" :size="18" class="text-accent" /> {{ trans_choice('ui.hero.articles', $articles->count(), ['count' => $articles->count()]) }}</p>
                <p class="mt-0.5 text-sm text-ink-500">{{ __('ui.hero.articles_sub') }}</p>
            </x-hero-mosaic>
        </x-slot:aside>
    @endif
</x-page-hero>

@php
    $categories = $articles->map(fn ($p) => $p->t('category'))->filter()->unique()->values();
@endphp

<section class="section" x-data="{ cat: '' }">
    <div class="container">
        <div class="mb-10 flex flex-wrap gap-2" role="group" aria-label="{{ __('ui.nav.blog') }}">
            <button type="button" @click="cat = ''" :class="cat === '' ? 'bg-ink-900 text-white border-ink-900' : 'bg-white text-ink-700 border-line hover:border-ink-900'" class="rounded-full border px-4 py-2 text-sm font-medium transition">{{ __('ui.nav.overview') }}</button>
            @foreach ($categories as $cat)
                <button type="button" @click="cat = @js($cat)" :class="cat === @js($cat) ? 'bg-ink-900 text-white border-ink-900' : 'bg-white text-ink-700 border-line hover:border-ink-900'" class="rounded-full border px-4 py-2 text-sm font-medium transition">{{ $cat }}</button>
            @endforeach
        </div>

        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($articles as $post)
                <div x-show="cat === '' || cat === @js($post->t('category'))">
                    @include('pages.partials.article-card', ['post' => $post])
                </div>
            @empty
                <p class="text-ink-500 md:col-span-3">{{ $page['empty'] ?? '' }}</p>
            @endforelse
        </div>

        <p class="mt-10 text-xs text-ink-400">{{ $page['checked'] }}</p>
    </div>
</section>

@endsection
