<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title') — {{ config('travel.name') }} admin</title>
    <link rel="icon" type="image/svg+xml" href="{{ \App\Support\Theme::favicon() }}">
    {!! \App\Support\Theme::style() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper">
<div class="grid min-h-screen lg:grid-cols-[1.1fr_1fr]">
    <div class="relative hidden h-screen overflow-hidden bg-ink-950 lg:sticky lg:top-0 lg:block">
        <img src="{{ Site::image('hero') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-40">
        <div class="absolute inset-0 bg-gradient-to-t from-ink-950 via-ink-950/60 to-ink-950/20"></div>
        <div class="relative flex h-full flex-col gap-8 p-12">
            <div class="self-start"><x-logo light /></div>
            <div class="flex min-h-0 flex-1 items-center justify-center">
                <x-admin-globe />
            </div>
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-accent">Espace d’administration</p>
                <p class="mt-3 max-w-md font-display text-4xl leading-tight text-white">Suivez vos demandes, vos contacts et le contenu du site, au même endroit.</p>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-center px-5 py-12">
        <div class="w-full max-w-sm">
            <div class="mb-10 lg:hidden"><x-logo /></div>
            <h1 class="text-3xl">@yield('heading')</h1>
            <p class="mt-2 text-sm text-ink-500">@yield('subheading')</p>

            @foreach (['success' => 'border-emerald-200 bg-emerald-50 text-emerald-900', 'info' => 'border-ink-200 bg-white text-ink-700', 'error' => 'border-red-200 bg-red-50 text-red-800'] as $key => $class)
                @if (session($key))
                    <div class="mt-6 rounded-xl border px-4 py-3 text-sm {{ $class }}">{{ session($key) }}</div>
                @endif
            @endforeach
            @if ($errors->any())
                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <div class="mt-8">@yield('content')</div>

            <p class="mt-10 text-center text-xs text-ink-400"><a href="{{ route('home') }}" class="hover:text-ink-900">← Retour au site</a></p>
        </div>
    </div>
</div>
</body>
</html>
