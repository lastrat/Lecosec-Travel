@extends('layouts.app')

@section('title', $legal['meta_title'])
@section('description', $legal['title'] . ' — ' . config('travel.name'))

@section('content')

<x-page-hero :eyebrow="__('ui.labels.legal')" :title="$legal['title']" :lead="$legal['updated']" :crumbs="[['label' => $legal['title']]]" />

<section class="section">
    <div class="container grid gap-12 lg:grid-cols-12">
        <nav class="hidden lg:col-span-3 lg:block" aria-label="{{ __('ui.labels.legal') }}">
            <ul class="sticky top-28 space-y-2 text-sm">
                @foreach (['terms' => __('ui.labels.terms'), 'privacy' => __('ui.labels.privacy'), 'cgv' => __('ui.labels.cgv_long')] as $route => $label)
                    <li><a href="{{ route($route) }}" @class(['hover:text-ink-900', 'font-semibold text-accent' => request()->routeIs($route), 'text-ink-500' => !request()->routeIs($route)])>{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>
        <div class="max-w-prose prose-content lg:col-span-8 lg:col-start-5">
            @foreach ($legal['sections'] as $section)
                <h2 @class(['!mt-0' => $loop->first])>{{ $section['title'] }}</h2>
                <p>{{ $section['text'] }}</p>
            @endforeach
            @if ($page === 'terms' || $page === 'privacy')
                <p class="!text-sm !text-ink-400">{{ __('ui.labels.general_info') }}</p>
            @endif
        </div>
    </div>
</section>

@endsection
