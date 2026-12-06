@extends('admin.layout')

@section('title', 'Tableau de bord')

@section('actions')
    @if (Auth::guard('admin')->user()->allows('contacts.export'))
        <a href="{{ route('admin.contacts.export', ['optin' => 1]) }}" class="adm-btn-ghost hidden sm:inline-flex"><x-icon name="download" size="16" /> Export marketing</a>
    @endif
    @if (Auth::guard('admin')->user()->allows('requests.view'))
        <a href="{{ route('admin.demandes', ['status' => 'new']) }}" class="adm-btn-primary"><x-icon name="inbox" size="16" /> <span class="hidden sm:inline">Nouvelles demandes</span> <span class="rounded-full bg-white/15 px-1.5 text-xs">{{ $stats['new'] }}</span></a>
    @endif
@endsection

@section('content')
    @php
        $admin = Auth::guard('admin')->user();
        // Les fiches nominatives (dernières demandes, rendez-vous) ne s'affichent qu'avec l'accès aux demandes.
        $canRequests = $admin->allows('requests.view');
        $kpis = [
            ['label' => 'Nouvelles demandes', 'value' => $stats['new'], 'hint' => 'à traiter', 'icon' => 'inbox', 'url' => route('admin.demandes', ['status' => 'new']), 'accent' => true],
            ['label' => 'Demandes (30 j)', 'value' => $stats['requests_30'], 'hint' => $stats['total'] . ' au total', 'icon' => 'trending-up', 'url' => route('admin.demandes')],
            ['label' => 'Contacts uniques', 'value' => $stats['contacts'], 'hint' => $stats['optin'] . ' acceptent le marketing', 'icon' => 'users', 'url' => route('admin.contacts')],
            ['label' => 'Visites (30 j)', 'value' => $stats['visits_30'], 'hint' => $stats['visitors_30'] . ' visiteurs · ' . $stats['visits_today'] . ' aujourd’hui', 'icon' => 'eye', 'url' => null],
        ];
        $maxVisits = max(1, max(array_column($days, 'visits')));
        $maxRequests = max(1, max(array_column($days, 'requests')));
        $maxService = max(1, $byService->max('count') ?? 1);
        $pipeline = max(1, $stats['total']);
    @endphp

    <div class="mb-8">
        <p class="text-sm text-ink-500">{{ ucfirst(now()->locale('fr')->isoFormat('dddd D MMMM YYYY')) }}</p>
        <h2 class="mt-1 text-3xl">{{ $greeting }}, {{ \Illuminate\Support\Str::of($admin->name)->before(' ') }}.</h2>
        <p class="mt-1 text-ink-500">
            @if ($stats['new'] > 0)
                Vous avez <a href="{{ route('admin.demandes', ['status' => 'new']) }}" class="font-medium text-accent underline-offset-4 hover:underline">{{ $stats['new'] }} {{ $stats['new'] > 1 ? 'nouvelles demandes' : 'nouvelle demande' }}</a> en attente de réponse.
            @else
                Aucune demande en attente. Tout est à jour.
            @endif
        </p>
    </div>

    {{-- KPI --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($kpis as $kpi)
            <div class="adm-card group relative overflow-hidden p-5 transition {{ $kpi['url'] ? 'hover:-translate-y-0.5 hover:shadow-soft' : '' }}">
                @if ($kpi['url'])<a href="{{ $kpi['url'] }}" class="absolute inset-0" aria-label="{{ $kpi['label'] }}"></a>@endif
                <div class="flex items-start justify-between">
                    <p class="text-sm text-ink-500">{{ $kpi['label'] }}</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl {{ !empty($kpi['accent']) ? 'bg-accent text-white' : 'bg-ink-50 text-ink-600' }}"><x-icon :name="$kpi['icon']" size="18" /></span>
                </div>
                <p class="mt-3 font-display text-4xl text-ink-900">{{ number_format($kpi['value'], 0, ',', ' ') }}</p>
                <p class="mt-1 text-xs text-ink-400">{{ $kpi['hint'] }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        {{-- Activité 30 jours --}}
        <div class="adm-card p-6 xl:col-span-2" x-data="{ serie: 'visits' }">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="font-sans text-base font-semibold">Activité des 30 derniers jours</h3>
                    <p class="text-xs text-ink-400">Survolez une barre pour voir le détail du jour.</p>
                </div>
                <div class="inline-flex rounded-lg bg-ink-50 p-1 text-xs font-medium">
                    <button @click="serie = 'visits'" :class="serie === 'visits' ? 'bg-white text-ink-900 shadow-sm' : 'text-ink-500'" class="rounded-md px-3 py-1.5 transition">Visites</button>
                    <button @click="serie = 'requests'" :class="serie === 'requests' ? 'bg-white text-ink-900 shadow-sm' : 'text-ink-500'" class="rounded-md px-3 py-1.5 transition">Demandes</button>
                </div>
            </div>
            <div class="mt-6 flex h-52 items-end gap-[3px]">
                @foreach ($days as $i => $day)
                    <div class="group relative flex h-full flex-1 items-end">
                        <div x-show="serie === 'visits'" class="w-full rounded-t bg-ink-200 transition-colors group-hover:bg-ink-900" style="height: {{ max(2, round($day['visits'] / $maxVisits * 100)) }}%"></div>
                        <div x-show="serie === 'requests'" x-cloak class="w-full rounded-t bg-accent/40 transition-colors group-hover:bg-accent" style="height: {{ max(2, round($day['requests'] / $maxRequests * 100)) }}%"></div>
                        <div class="pointer-events-none absolute bottom-full left-1/2 z-10 mb-2 hidden -translate-x-1/2 whitespace-nowrap rounded-lg bg-ink-900 px-2.5 py-1.5 text-[11px] text-white shadow-lg group-hover:block">
                            <span class="font-semibold">{{ $day['label'] }}</span><br>{{ $day['visits'] }} visite(s) · {{ $day['requests'] }} demande(s)
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex justify-between text-[11px] text-ink-400">
                <span>{{ $days[0]['label'] }}</span><span>{{ $days[14]['label'] }}</span><span>Aujourd’hui</span>
            </div>
        </div>

        {{-- Suivi des demandes --}}
        <div class="adm-card p-6">
            <h3 class="font-sans text-base font-semibold">Suivi des demandes</h3>
            <p class="text-xs text-ink-400">{{ $stats['total'] }} demande(s) au total</p>
            <div class="mt-5 flex h-3 overflow-hidden rounded-full bg-ink-50">
                <div class="bg-accent" style="width: {{ $stats['new'] / $pipeline * 100 }}%"></div>
                <div class="bg-amber-400" style="width: {{ $stats['in_progress'] / $pipeline * 100 }}%"></div>
                <div class="bg-emerald-500" style="width: {{ $stats['treated'] / $pipeline * 100 }}%"></div>
            </div>
            <ul class="mt-5 space-y-3 text-sm">
                @foreach ([['new', 'Nouvelles', 'bg-accent'], ['in_progress', 'En cours', 'bg-amber-400'], ['treated', 'Traitées', 'bg-emerald-500']] as [$key, $label, $dot])
                    <li>
                        <a href="{{ route('admin.demandes', ['status' => $key]) }}" class="flex items-center gap-3 rounded-lg px-2 py-1.5 -mx-2 hover:bg-ink-50">
                            <span class="h-2.5 w-2.5 rounded-full {{ $dot }}"></span>
                            <span class="flex-1 text-ink-600">{{ $label }}</span>
                            <span class="font-semibold text-ink-900">{{ $stats[$key] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="mt-6 rounded-xl bg-ink-50 p-4">
                <p class="text-xs font-medium uppercase tracking-wide text-ink-500">Base marketing</p>
                <p class="mt-1 text-sm text-ink-700"><span class="font-semibold text-ink-900">{{ $stats['optin'] }}</span> contact(s) sur {{ $stats['contacts'] }} ont accepté de recevoir nos offres.</p>
                <a href="{{ route('admin.contacts', ['optin' => 1]) }}" class="mt-2 inline-flex items-center gap-1 text-sm font-medium text-accent hover:underline">Voir la liste <x-icon name="arrow-right" size="14" /></a>
            </div>
        </div>
    </div>

    {{-- Prochains rendez-vous --}}
    @if ($canRequests)
    <div class="adm-card mt-6 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 px-6 py-4">
            <h3 class="flex items-center gap-2 font-sans text-base font-semibold"><x-icon name="calendar" size="18" class="text-accent" /> Prochains rendez-vous demandés</h3>
            <a href="{{ route('admin.demandes', ['service' => 'rendez-vous']) }}" class="text-sm font-medium text-ink-500 hover:text-ink-900">Tous les rendez-vous →</a>
        </div>
        @if ($appointments->isEmpty())
            <p class="px-6 py-8 text-center text-sm text-ink-400">Aucun rendez-vous à venir. Les demandes faites depuis la page « Prendre rendez-vous » apparaîtront ici, triées par date.</p>
        @else
            <div class="grid divide-y divide-ink-50 md:grid-cols-2 md:divide-y-0 xl:grid-cols-3">
                @foreach ($appointments as $r)
                    @php
                        $d = $r->service_specific ?? [];
                        $date = \Illuminate\Support\Carbon::parse($d['rdv_date']);
                        $mode = ['bureau' => 'Au bureau', 'telephone' => 'Téléphone', 'whatsapp' => 'WhatsApp'][$d['mode'] ?? ''] ?? '';
                    @endphp
                    <a href="{{ route('admin.demande.detail', $r->id) }}" class="flex min-w-0 items-center gap-3 px-4 py-4 transition hover:bg-ink-50/60 sm:gap-4 sm:px-6">
                        <span class="flex h-14 w-14 shrink-0 flex-col items-center justify-center rounded-xl {{ $date->isToday() || $date->isTomorrow() ? 'bg-accent text-white' : 'bg-ink-900 text-white' }}">
                            <span class="text-[10px] font-semibold uppercase leading-none">{{ $date->locale('fr')->isoFormat('MMM') }}</span>
                            <span class="font-display text-xl font-bold leading-tight">{{ $date->day }}</span>
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-ink-900">{{ $r->full_name }}</p>
                            <p class="truncate text-xs text-ink-500">{{ ucfirst($date->locale('fr')->isoFormat('dddd')) }} · {{ str_replace(':', 'h', $d['rdv_time'] ?? '') }} · {{ $mode }}</p>
                            <p class="truncate text-xs text-ink-400">{{ $d['context'] ?? '' }}</p>
                        </div>
                        @include('admin.partials.status', ['status' => $r->status])
                    </a>
                @endforeach
            </div>
        @endif
    </div>

    @endif

    {{-- Audience des articles --}}
    @include('admin.partials.article-stats')

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        {{-- Dernières demandes --}}
        @if ($canRequests)
        <div class="adm-card overflow-hidden xl:col-span-2">
            <div class="flex items-center justify-between border-b border-ink-100 px-6 py-4">
                <h3 class="font-sans text-base font-semibold">Dernières demandes</h3>
                <a href="{{ route('admin.demandes') }}" class="text-sm font-medium text-ink-500 hover:text-ink-900">Tout voir →</a>
            </div>
            @forelse ($recent as $r)
                <a href="{{ route('admin.demande.detail', $r->id) }}" class="flex min-w-0 items-center gap-3 border-b border-ink-50 px-4 py-3.5 transition last:border-0 hover:bg-ink-50/60 sm:gap-4 sm:px-6">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-ink-100 text-sm font-semibold text-ink-700">{{ mb_strtoupper(mb_substr($r->full_name, 0, 1)) }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-medium text-ink-900">{{ $r->full_name }}</p>
                        <p class="truncate text-xs text-ink-400">{{ $r->service_label }} · {{ $r->created_at->locale('fr')->diffForHumans() }}</p>
                    </div>
                    @include('admin.partials.status', ['status' => $r->status])
                </a>
            @empty
                <div class="px-6 py-12 text-center text-sm text-ink-400">
                    <x-icon name="inbox" size="28" class="mx-auto mb-2 text-ink-300" />
                    Aucune demande pour l’instant. Elles apparaîtront ici dès qu’un visiteur remplira un formulaire.
                </div>
            @endforelse
        </div>
        @endif

        <div class="space-y-6 {{ $canRequests ? '' : 'xl:col-span-3 grid gap-6 space-y-0 lg:grid-cols-2' }}">
            {{-- Par service --}}
            <div class="adm-card p-6">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="font-sans text-base font-semibold">Demandes par service</h3>
                    @if ($canRequests)<a href="{{ route('admin.demandes.stats') }}" class="text-sm font-medium text-ink-500 hover:text-ink-900">Statistiques →</a>@endif
                </div>
                <ul class="mt-4 space-y-3">
                    @forelse ($byService as $s)
                        <li>
                            <a href="{{ route('admin.demandes', ['service' => $s['type']]) }}" class="block">
                                <div class="flex justify-between text-sm"><span class="truncate text-ink-600">{{ $s['label'] }}</span><span class="font-medium text-ink-900">{{ $s['count'] }}</span></div>
                                <div class="mt-1 h-1.5 rounded-full bg-ink-50"><div class="h-full rounded-full bg-ink-800" style="width: {{ $s['count'] / $maxService * 100 }}%"></div></div>
                            </a>
                        </li>
                    @empty
                        <li class="text-sm text-ink-400">Pas encore de données.</li>
                    @endforelse
                </ul>
            </div>

            {{-- Pages les plus vues --}}
            <div class="adm-card p-6">
                <h3 class="font-sans text-base font-semibold">Pages les plus vues <span class="font-normal text-ink-400">· 30 j</span></h3>
                <ul class="mt-4 space-y-2.5 text-sm">
                    @forelse ($topPages as $p)
                        <li class="flex items-center justify-between gap-3">
                            <a href="{{ url($p->page) }}" target="_blank" rel="noopener" class="truncate text-ink-600 hover:text-ink-900">{{ $p->page === '/' ? 'Accueil' : $p->page }}</a>
                            <span class="shrink-0 font-medium text-ink-900">{{ $p->c }}</span>
                        </li>
                    @empty
                        <li class="text-ink-400">Pas encore de visites enregistrées.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    {{-- Raccourcis de gestion du site --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ([
            ['admin.offers', 'sun', 'Offres de voyage', $offersOnline . ' offre(s) en ligne. Ajouter, modifier, masquer.'],
            ['admin.posts', 'book-open', 'Conseils & actualités', $postsOnline . ' article(s) en ligne. Écrire, modifier, supprimer.'],
            ['admin.testimonials', 'quote', 'Témoignages', 'Ajouter, modifier ou masquer les avis de vos clients.'],
            ['admin.branding', 'palette', 'Nom & couleurs', 'Nom de l’entreprise et charte graphique du site.'],
            ['admin.content', 'file-text', 'Modifier les textes', 'Titres, descriptions, FAQ… en français et en anglais.'],
            ['admin.media', 'image', 'Changer les images', 'Logo, photo d’accueil, équipe, services.'],
            ['admin.settings', 'settings', 'Coordonnées', 'Numéro WhatsApp, e-mail, adresse, réseaux sociaux.'],
        ] as [$route, $icon, $title, $text])
            @continue(!$admin->allows(\Illuminate\Support\Str::after($route, 'admin.')))
            <a href="{{ route($route) }}" class="adm-card group flex gap-4 p-5 transition hover:-translate-y-0.5 hover:shadow-soft">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-accent-soft text-accent"><x-icon :name="$icon" /></span>
                <span>
                    <span class="flex items-center gap-1 text-sm font-semibold text-ink-900">{{ $title }} <x-icon name="arrow-right" size="14" class="transition group-hover:translate-x-0.5" /></span>
                    <span class="mt-0.5 block text-xs text-ink-500">{{ $text }}</span>
                </span>
            </a>
        @endforeach
    </div>
@endsection
