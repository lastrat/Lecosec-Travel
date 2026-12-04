@extends('layouts.app')

@php
    $title = $post->t('title');
    $serviceKey = $post->service;
    $service = $serviceKey ? Site::content('services.' . $serviceKey) : null;
    $service = is_array($service) ? $service : null;
    $date = $post->published_at->locale(app()->getLocale())->isoFormat('LL');
    $image = $post->imageUrl();
@endphp

@section('title', $title)
@section('description', $post->t('excerpt') ?? '')
@if ($image)
    @section('og_image', $image)
@endif

@push('head')
<script type="application/ld+json">{!! json_encode(array_filter([
    '@context' => 'https://schema.org', '@type' => 'Article',
    'headline' => $title, 'description' => $post->t('excerpt'),
    'datePublished' => $post->published_at->toDateString(), 'dateModified' => optional($post->updated_at)->toAtomString(),
    'image' => $image,
    'publisher' => ['@type' => 'Organization', 'name' => config('travel.name')],
]), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')

<article>
    <header class="container max-w-4xl pb-10 pt-10 md:pt-14">
        @if ($post->status() !== 'online')
            <p class="mb-6 rounded-xl bg-amber-50 px-4 py-3 text-sm font-medium text-amber-800">Aperçu administrateur : cet article n’est pas visible par les visiteurs ({{ $post->status() === 'draft' ? 'masqué' : 'programmé' }}).</p>
        @endif
        <x-breadcrumbs :items="[['label' => __('ui.nav.blog'), 'url' => route('blog')], ['label' => $title]]" class="mb-10" />
        @if ($post->t('category'))
            <p class="text-xs font-semibold uppercase tracking-[0.16em] text-accent">{{ $post->t('category') }}</p>
        @endif
        <h1 class="mt-4 text-display-lg text-balance">{{ $title }}</h1>
        <p class="mt-6 text-sm text-ink-400">{{ __('ui.labels.published') }} <time datetime="{{ $post->published_at->toDateString() }}">{{ $date }}</time></p>
    </header>

    @if ($image)
        <div class="container max-w-6xl">
            <div class="relative aspect-[21/9] overflow-hidden rounded-[28px] bg-ink-100">
                <img src="{{ $image }}" alt="" fetchpriority="high" decoding="async" class="absolute inset-0 h-full w-full object-cover">
            </div>
        </div>
    @endif

    <div class="container grid gap-12 py-14 md:py-20 lg:grid-cols-12">
        <div class="prose-content lg:col-span-8">
            @if ($post->t('intro'))
                <p class="!text-xl !leading-relaxed !text-ink-800">{{ $post->t('intro') }}</p>
            @endif

            {{-- Blocs déjà échappés par App\Models\Post::blocks() (seuls gras et liens https sont autorisés) --}}
            @foreach ($post->blocks() as $block)
                @if ($block['type'] === 'ul')
                    <ul>
                        @foreach ($block['html'] as $item)
                            <li>{!! $item !!}</li>
                        @endforeach
                    </ul>
                @else
                    <{{ $block['type'] }}>{!! $block['html'] !!}</{{ $block['type'] }}>
                @endif
            @endforeach

            <x-notice class="mt-10">
                @if ($post->t('note')) {{ $post->t('note') }} @endif
                {{ $page['checked'] }}
                @if ($post->source_url)
                    <a href="{{ $post->source_url }}" target="_blank" rel="noopener" class="mt-2 flex items-center gap-1.5 font-medium text-ink-900 underline underline-offset-2 hover:text-accent">
                        {{ $page['source'] }} : {{ $post->t('source_label') ?: parse_url($post->source_url, PHP_URL_HOST) }} <x-icon name="external-link" :size="13" />
                    </a>
                @endif
            </x-notice>

            <a href="{{ route('blog') }}" class="link-arrow mt-10"><x-icon name="arrow-left" :size="15" /> {{ __('ui.cta.back_to_blog') }}</a>
        </div>

        <aside class="lg:col-span-4">
            <div class="space-y-5 lg:sticky lg:top-28">
                <div class="rounded-3xl bg-ink-900 p-7 text-white">
                    <p class="font-display text-xl font-bold text-white">{{ $page['cta_title'] }}</p>
                    <p class="mt-2 text-sm text-ink-200">{{ $page['cta_text'] }}</p>
                    <div class="mt-6 grid gap-2.5">
                        <a href="{{ route('appointment', $service ? ['service' => $serviceKey] : []) }}" class="btn-accent w-full"><x-icon name="calendar" :size="16" /> {{ __('ui.cta.appointment') }}</a>
                        <a href="{{ Site::whatsapp(__('ui.whatsapp.about', ['subject' => $title])) }}" target="_blank" rel="noopener" class="btn-whatsapp w-full"><x-icon name="whatsapp" :size="16" /> WhatsApp</a>
                    </div>
                </div>
                @if ($service)
                    <a href="{{ route('service.show', $serviceKey) }}" class="group flex items-center gap-4 rounded-3xl border border-line bg-white p-5 hover:border-ink-900">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-ink-50 text-ink-900 group-hover:bg-accent group-hover:text-white"><x-icon :name="$service['icon']" :size="20" /></span>
                        <span>
                            <span class="block text-xs font-medium uppercase tracking-wider text-ink-400">{{ __('ui.labels.related_service') }}</span>
                            <span class="block font-semibold text-ink-900">{{ $service['nav'] }}</span>
                        </span>
                    </a>
                @endif
                @if ($serviceKey === 'residence-permanente-entree-express')
                    <a href="{{ route('eligibility') }}" class="group flex items-center gap-4 rounded-3xl border border-accent/30 bg-accent-soft p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-accent text-white"><x-icon name="target" :size="20" /></span>
                        <span class="font-semibold text-ink-900">{{ __('ui.cta.test') }}</span>
                    </a>
                @endif
            </div>
        </aside>
    </div>
</article>

@if ($others->isNotEmpty())
<section class="section border-t border-line bg-white">
    <div class="container">
        <h2 class="mb-10 text-display-md">{{ __('ui.labels.related_articles') }}</h2>
        <div class="grid gap-6 md:grid-cols-3">
            @foreach ($others as $other)
                @include('pages.partials.article-card', ['post' => $other])
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
