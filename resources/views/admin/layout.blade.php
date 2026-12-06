@php
    $admin = Auth::guard('admin')->user();
    $newCount = $admin->allows('requests.view') ? \App\Models\ServiceRequest::where('status', 'new')->count() : 0;
    // « perm » : permission requise (voir App\Models\Admin) ; « users » = administrateurs uniquement.
    $menu = [
        ['Pilotage', [
            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'bar-chart', 'label' => 'Tableau de bord', 'perm' => 'dashboard'],
            ['route' => 'admin.demandes', 'match' => 'admin.demande*', 'icon' => 'inbox', 'label' => 'Demandes', 'badge' => $newCount, 'perm' => 'requests.view'],
            ['route' => 'admin.contacts', 'match' => 'admin.contacts*', 'icon' => 'users', 'label' => 'Contacts & export', 'perm' => 'contacts.view'],
        ]],
        ['Site public', [
            ['route' => 'admin.offers', 'match' => 'admin.offers*', 'icon' => 'sun', 'label' => 'Offres de voyage', 'perm' => 'offers'],
            ['route' => 'admin.posts', 'match' => 'admin.posts*', 'icon' => 'book-open', 'label' => 'Conseils & actualités', 'perm' => 'posts'],
            ['route' => 'admin.faqs', 'match' => 'admin.faqs*', 'icon' => 'message-circle', 'label' => 'Questions fréquentes', 'perm' => 'faqs'],
            ['route' => 'admin.testimonials', 'match' => 'admin.testimonials*', 'icon' => 'quote', 'label' => 'Témoignages', 'perm' => 'testimonials'],
            ['route' => 'admin.branding', 'match' => 'admin.branding*', 'icon' => 'palette', 'label' => 'Identité & couleurs', 'perm' => 'branding'],
            ['route' => 'admin.content', 'match' => 'admin.content*', 'icon' => 'file-text', 'label' => 'Textes du site', 'perm' => 'content'],
            ['route' => 'admin.media', 'match' => 'admin.media*', 'icon' => 'image', 'label' => 'Images', 'perm' => 'media'],
            ['route' => 'admin.settings', 'match' => 'admin.settings*', 'icon' => 'settings', 'label' => 'Coordonnées', 'perm' => 'settings'],
        ]],
        ['Équipe', [
            ['route' => 'admin.users', 'match' => 'admin.users*', 'icon' => 'shield-check', 'label' => 'Utilisateurs', 'perm' => 'users'],
            ['route' => 'admin.account', 'match' => 'admin.account*', 'icon' => 'user', 'label' => 'Mon compte', 'perm' => null],
        ]],
    ];
    $menu = array_values(array_filter(array_map(fn ($section) => [$section[0], array_values(array_filter(
        $section[1],
        fn ($item) => $item['perm'] === null || ($item['perm'] === 'users' ? $admin->isAdmin() : $admin->allows($item['perm']))
    ))], $menu), fn ($section) => $section[1] !== []));
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Administration') — {{ config('travel.name') }} admin</title>
    <link rel="icon" type="image/svg+xml" href="{{ \App\Support\Theme::favicon() }}">
    {!! \App\Support\Theme::style() !!}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ink-50/60" x-data="{ nav: false }">
<div class="flex min-h-screen">
    {{-- Sidebar --}}
    <div x-show="nav" x-transition.opacity x-cloak class="fixed inset-0 z-30 bg-ink-950/40 lg:hidden" @click="nav = false"></div>
    <aside class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-ink-950 text-ink-200 transition-transform duration-300 ease-expo-out lg:translate-x-0"
           :class="nav && '!translate-x-0'">
        <div class="flex h-16 items-center justify-between px-5">
            <a href="{{ route($admin->homeRoute()) }}"><x-logo light /></a>
            <button class="rounded-lg p-1.5 text-ink-300 hover:bg-white/10 lg:hidden" @click="nav = false" aria-label="Fermer le menu"><x-icon name="x" /></button>
        </div>

        <nav class="adm-scroll flex-1 space-y-7 overflow-y-auto px-3 py-5">
            @foreach ($menu as [$heading, $items])
                <div>
                    <p class="mb-2 px-3 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-500">{{ $heading }}</p>
                    <ul class="space-y-0.5">
                        @foreach ($items as $item)
                            @php $active = request()->routeIs($item['match']); @endphp
                            <li>
                                <a href="{{ route($item['route']) }}"
                                   class="group flex items-center gap-3 rounded-lg px-3 py-2 text-sm transition {{ $active ? 'bg-white/10 font-medium text-white' : 'text-ink-300 hover:bg-white/5 hover:text-white' }}">
                                    <x-icon :name="$item['icon']" size="18" class="{{ $active ? 'text-accent' : 'text-ink-400 group-hover:text-ink-200' }}" />
                                    <span class="flex-1">{{ $item['label'] }}</span>
                                    @if (!empty($item['badge']))
                                        <span class="rounded-full bg-accent px-2 py-0.5 text-[11px] font-semibold text-white">{{ $item['badge'] }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach

            <div>
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="flex items-center gap-3 rounded-lg border border-white/10 px-3 py-2 text-sm text-ink-300 transition hover:border-white/25 hover:text-white">
                    <x-icon name="external-link" size="18" class="text-ink-400" /> Voir le site
                </a>
            </div>
        </nav>

        <div class="border-t border-white/10 p-4">
            <div class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-accent text-sm font-semibold text-white">{{ mb_strtoupper(mb_substr($admin->name ?? 'A', 0, 1)) }}</span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-medium text-white">{{ $admin->name }}</p>
                    <p class="truncate text-xs text-ink-400">{{ $admin->roleLabel() }} · {{ $admin->email }}</p>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="rounded-lg p-2 text-ink-400 transition hover:bg-white/10 hover:text-white" title="Déconnexion" aria-label="Déconnexion"><x-icon name="log-out" size="18" /></button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Contenu --}}
    <div class="flex min-w-0 flex-1 flex-col lg:pl-64">
        <header class="sticky top-0 z-20 border-b border-ink-100 bg-white/85 backdrop-blur">
            <div class="flex h-16 items-center gap-4 px-5 sm:px-8">
                <button class="-ml-1 rounded-lg p-1.5 text-ink-600 hover:bg-ink-50 lg:hidden" @click="nav = true" aria-label="Ouvrir le menu"><x-icon name="menu" /></button>
                <div class="min-w-0 flex-1">
                    @hasSection('breadcrumb')
                        <p class="truncate text-xs text-ink-400">@yield('breadcrumb')</p>
                    @endif
                    <h1 class="truncate font-sans text-base font-semibold text-ink-900 sm:text-lg">@yield('title', 'Administration')</h1>
                </div>
                <div class="flex shrink-0 items-center gap-2">@yield('actions')</div>
            </div>
        </header>

        <main class="flex-1 px-5 py-6 sm:px-8 sm:py-8">
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 6000)" x-transition
                     class="mb-6 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                    <x-icon name="check-circle" size="18" class="text-emerald-600" />
                    <span class="flex-1">{{ session('success') }}</span>
                    <button @click="show = false" class="text-emerald-700/60 hover:text-emerald-900" aria-label="Fermer"><x-icon name="x" size="16" /></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                    <p class="flex items-center gap-2 font-medium"><x-icon name="alert" size="18" /> Merci de corriger les points suivants :</p>
                    <ul class="mt-1.5 list-disc space-y-0.5 pl-9">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
