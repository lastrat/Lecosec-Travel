@extends('layouts.app')

@section('title', __('ui.labels.not_found_title'))

@section('content')
<section class="section">
    <div class="container max-w-3xl text-center">
        <p class="font-display text-7xl text-accent">404</p>
        <h1 class="mt-6 text-display-md">{{ __('ui.labels.not_found_title') }}</h1>
        <p class="mt-4 text-ink-500">{{ __('ui.labels.not_found_text') }}</p>
        <div class="mt-10 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="btn-primary">{{ __('ui.home') }}</a>
            <a href="{{ route('services') }}" class="btn-ghost">{{ __('ui.nav.services') }}</a>
            <a href="{{ route('offers') }}" class="btn-ghost">{{ __('ui.nav.offers') }}</a>
        </div>
    </div>
</section>
@endsection
