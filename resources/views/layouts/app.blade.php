@php
    $siteName = config('travel.name');
    // Les sections passées en ligne sont déjà échappées par Blade : on la décode pour ne l'échapper qu'une fois.
    $section = fn (string $name) => html_entity_decode(trim($__env->yieldContent($name)), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $pageTitle = $section('title');
    $fullTitle = $pageTitle ? $pageTitle . ' — ' . $siteName : $siteName . ' — ' . __('content.tagline');
    $description = $section('description') ?: __('content.description');
    $ogImage = $section('og_image');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $fullTitle }}</title>
    <meta name="description" content="{{ $description }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta name="theme-color" content="{{ \App\Support\Theme::colors()['primary'] }}">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $fullTitle }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:locale" content="{{ app()->getLocale() === 'fr' ? 'fr_FR' : 'en_US' }}">
    <meta property="og:image" content="{{ $ogImage ?: Site::image('logo') }}">

    <link rel="icon" type="image/svg+xml" href="{{ \App\Support\Theme::favicon() }}">
    {!! \App\Support\Theme::style() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://images.unsplash.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    {{-- Animations d'apparition : masquage seulement si JS tourne ; filet de sécurité si le script ne se charge pas. --}}
    <script>document.documentElement.classList.add('js-reveal');setTimeout(function(){if(!window.__revealReady)document.documentElement.classList.remove('js-reveal')},2500);</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen flex flex-col">
    <a href="#contenu" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-ink-900 focus:px-5 focus:py-3 focus:text-white">{{ __('ui.skip') }}</a>

    @include('partials.nav')

    <main id="contenu" class="flex-1">
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.whatsapp-float')
    @include('partials.chatbot')
    @include('partials.cookie-banner')

    @stack('scripts')
</body>
</html>
