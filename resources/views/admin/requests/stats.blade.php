@extends('admin.layout')

@section('title', 'Statistiques des demandes')
@section('breadcrumb')
    <a href="{{ route('admin.demandes') }}" class="hover:text-ink-900">Demandes</a> / Statistiques
@endsection

@section('content')
    @php
        // Paramètres de la liste filtrée correspondant à la période affichée (liens des graphiques).
        $base = ['from' => $start->toDateString(), 'to' => $end->toDateString(), 'service' => $service];
        $evolution = $kpis['previous'] !== null && $kpis['previous'] > 0 ? round(($kpis['total'] - $kpis['previous']) / $kpis['previous'] * 100) : null;
        $pct = fn ($part, $whole) => $whole > 0 ? round($part / $whole * 100) : 0;
        $timelineMax = max(1, collect($timeline['items'])->max('count'));
        $weekdayMax = max(1, collect($byWeekday)->max('count'));
        $unitLabel = ['day' => 'par jour', 'week' => 'par semaine', 'month' => 'par mois'][$timeline['unit']];
    @endphp

    @include('admin.requests.partials.tabs')

    {{-- Filtres : période + service --}}
    <form method="GET" class="mb-6 flex flex-wrap items-center gap-3">
        <div class="inline-flex flex-wrap rounded-xl border border-ink-100 bg-white p-1 text-sm">
            @foreach ($periods as $key => $label)
                <a href="{{ route('admin.demandes.stats', array_filter(['periode' => $key, 'service' => $service])) }}"
                   class="rounded-lg px-3 py-1.5 transition {{ $period === (string) $key ? 'bg-ink-900 font-medium text-white' : 'text-ink-500 hover:text-ink-900' }}">{{ $label }}</a>
            @endforeach
        </div>
        <input type="hidden" name="periode" value="{{ $period }}">
        <select name="service" class="adm-input !w-auto !py-2" onchange="this.form.submit()">
            <option value="">Tous les services</option>
            @foreach ($types as $key => $type)
                <option value="{{ $key }}" @selected($service === $key)>{{ $type['title'] }}</option>
            @endforeach
        </select>
        <p class="text-sm text-ink-400">Du {{ $start->locale('fr')->isoFormat('D MMM YYYY') }} au {{ $end->locale('fr')->isoFormat('D MMM YYYY') }}</p>
    </form>

    {{-- Chiffres clés --}}
    <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <div class="adm-card p-5">
            <p class="text-sm text-ink-500">Demandes</p>
            <p class="mt-1 font-display text-3xl font-bold text-ink-900">{{ $kpis['total'] }}</p>
            <p class="mt-1 text-xs text-ink-400">
                @if ($evolution !== null)
                    <span class="{{ $evolution >= 0 ? 'text-emerald-700' : 'text-red-600' }} font-medium">{{ $evolution >= 0 ? '+' : '' }}{{ $evolution }} %</span> vs période précédente ({{ $kpis['previous'] }})
                @elseif ($kpis['previous'] === 0)
                    Aucune sur la période précédente
                @else
                    Depuis la première demande
                @endif
            </p>
        </div>
        <div class="adm-card p-5">
            <p class="text-sm text-ink-500">Traitées</p>
            <p class="mt-1 font-display text-3xl font-bold text-ink-900">{{ $pct($kpis['treated'], $kpis['total']) }} %</p>
            <p class="mt-1 text-xs text-ink-400">{{ $kpis['treated'] }} sur {{ $kpis['total'] }}</p>
        </div>
        <div class="adm-card p-5">
            <p class="text-sm text-ink-500">Demandes chaudes</p>
            <p class="mt-1 font-display text-3xl font-bold text-ink-900">{{ $kpis['hot'] }}</p>
            <p class="mt-1 text-xs text-ink-400">{{ $pct($kpis['hot'], $kpis['rated']) }} % des {{ $kpis['rated'] }} demandes évaluées</p>
        </div>
        <a href="{{ route('admin.demandes', array_filter($base + ['qualite' => 'aucune'])) }}" class="adm-card block p-5 transition hover:shadow-soft {{ $kpis['unrated'] > 0 ? 'ring-1 ring-amber-200' : '' }}">
            <p class="text-sm text-ink-500">À qualifier</p>
            <p class="mt-1 font-display text-3xl font-bold {{ $kpis['unrated'] > 0 ? 'text-amber-700' : 'text-ink-900' }}">{{ $kpis['unrated'] }}</p>
            <p class="mt-1 text-xs text-ink-400">{{ $kpis['unrated'] > 0 ? 'Voir les demandes non évaluées →' : 'Toutes les demandes sont évaluées' }}</p>
        </a>
        <div class="adm-card p-5">
            <p class="text-sm text-ink-500">Taux de conversion</p>
            <p class="mt-1 font-display text-3xl font-bold text-ink-900">{{ $kpis['conversion'] !== null ? str_replace('.', ',', $kpis['conversion']) . ' %' : '—' }}</p>
            <p class="mt-1 text-xs text-ink-400">{{ $kpis['conversion'] !== null ? 'demandes / ' . $kpis['visitors'] . ' visiteurs' : ($service ? 'Non calculé pour un seul service' : 'Pas assez de visites mesurées') }}</p>
        </div>
    </div>

    {{-- Évolution --}}
    <div class="adm-card mb-6 p-6">
        <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="font-sans text-base font-semibold">Évolution des demandes <span class="font-normal text-ink-400">{{ $unitLabel }}</span></h2>
            <p class="text-xs text-ink-400">Survolez une barre pour le détail.</p>
        </div>
        @if ($kpis['total'] === 0)
            <p class="py-10 text-center text-sm text-ink-400">Aucune demande sur cette période.</p>
        @else
            <div class="mt-6 flex h-48 items-end gap-[2px] border-b border-ink-100" role="img" aria-label="Demandes {{ $unitLabel }}">
                @foreach ($timeline['items'] as $item)
                    <div class="group relative flex h-full flex-1 items-end">
                        <div class="w-full rounded-t-[4px] {{ $item['count'] ? 'bg-ink-800 group-hover:bg-accent' : 'bg-ink-100' }} transition-colors" style="height: {{ $item['count'] ? max(3, $item['count'] / $timelineMax * 100) : 1 }}%"></div>
                        <div class="pointer-events-none absolute bottom-full left-1/2 z-10 mb-2 hidden -translate-x-1/2 whitespace-nowrap rounded-lg bg-ink-900 px-2.5 py-1.5 text-xs text-white shadow-soft group-hover:block">
                            <span class="text-white/70">{{ $item['label'] }}</span> · <span class="font-semibold">{{ $item['count'] }}</span> demande{{ $item['count'] > 1 ? 's' : '' }}
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex justify-between text-xs text-ink-400">
                <span>{{ $timeline['items'][0]['label'] }}</span>
                @if (count($timeline['items']) > 2)<span>{{ $timeline['items'][intdiv(count($timeline['items']), 2)]['label'] }}</span>@endif
                <span>{{ end($timeline['items'])['label'] }}</span>
            </div>
        @endif
    </div>

    <div class="mb-6 grid gap-6 xl:grid-cols-2">
        {{-- Par service --}}
        <div class="adm-card p-6">
            <h2 class="font-sans text-base font-semibold">Par service demandé</h2>
            <p class="mb-5 text-xs text-ink-400">Cliquez sur une ligne pour voir les demandes.</p>
            @include('admin.requests.partials.hbars', ['rows' => $byService, 'base' => $base])
        </div>

        {{-- Par qualité --}}
        <div class="adm-card p-6">
            <h2 class="font-sans text-base font-semibold">Par qualité</h2>
            <p class="mb-5 text-xs text-ink-400">Évaluée par l’équipe depuis la fiche de chaque demande.</p>
            @include('admin.requests.partials.hbars', ['rows' => $byQuality, 'base' => $base, 'color' => 'bg-accent'])
        </div>
    </div>

    {{-- Provenance × qualité --}}
    <div class="adm-card mb-6 overflow-hidden">
        <div class="border-b border-ink-100 px-6 py-4">
            <h2 class="font-sans text-base font-semibold">D’où viennent les demandes ?</h2>
            <p class="text-xs text-ink-400">Canal par lequel la personne est arrivée sur le site avant d’envoyer sa demande, et qualité des demandes de chaque canal.</p>
        </div>
        @if ($bySource->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-ink-400">Aucune demande sur cette période.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="border-b border-ink-100 bg-ink-50/60">
                        <tr>
                            <th class="adm-th">Provenance</th>
                            <th class="adm-th w-56">Demandes</th>
                            @foreach (\App\Models\ServiceRequest::QUALITIES as $q)
                                <th class="adm-th text-center"><span class="adm-pill {{ $q[2] }}">{{ $q[0] }}</span></th>
                            @endforeach
                            <th class="adm-th text-center">Non évaluées</th>
                            <th class="adm-th text-center" title="Part de demandes chaudes parmi les demandes évaluées">% chaudes</th>
                            <th class="adm-th text-center">Traitées</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-50">
                        @php $sourceMax = max(1, $bySource->max('count')); @endphp
                        @foreach ($bySource as $row)
                            <tr class="hover:bg-ink-50/60">
                                <td class="adm-td">
                                    <a href="{{ route('admin.demandes', array_filter($base + $row['url'])) }}" class="flex items-center gap-2 font-medium text-ink-900 hover:text-accent">
                                        <x-icon :name="$row['icon']" size="16" class="shrink-0 text-ink-400" /> {{ $row['label'] }}
                                    </a>
                                </td>
                                <td class="adm-td">
                                    <div class="flex items-center gap-3">
                                        <div class="h-2 flex-1 rounded-full bg-ink-100"><div class="h-2 rounded-full bg-ink-800" style="width: {{ max(2, $row['count'] / $sourceMax * 100) }}%"></div></div>
                                        <span class="w-16 shrink-0 text-right tabular-nums"><span class="font-semibold">{{ $row['count'] }}</span> <span class="text-xs text-ink-400">{{ round($row['share']) }} %</span></span>
                                    </div>
                                </td>
                                @foreach ($row['quality'] as $count)
                                    <td class="adm-td text-center tabular-nums {{ $count ? 'text-ink-900' : 'text-ink-300' }}">{{ $count }}</td>
                                @endforeach
                                <td class="adm-td text-center tabular-nums {{ $row['unrated'] ? 'text-amber-700' : 'text-ink-300' }}">{{ $row['unrated'] }}</td>
                                <td class="adm-td text-center font-semibold tabular-nums">{{ $row['hotRate'] !== null ? $row['hotRate'] . ' %' : '—' }}</td>
                                <td class="adm-td text-center tabular-nums">{{ $row['treated'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p class="border-t border-ink-100 px-6 py-3 text-xs text-ink-400">
                « Non renseignée » : demandes reçues avant la mise en place du suivi.
                « Accès direct » regroupe aussi les liens ouverts depuis WhatsApp ou une application qui ne transmet pas sa provenance.
                Pour suivre une publicité ou une publication, ajoutez <code class="rounded bg-ink-100 px-1">?utm_source=facebook&amp;utm_campaign=noel</code> à la fin du lien partagé.
            </p>
        @endif
    </div>

    <div class="mb-6 grid gap-6 xl:grid-cols-3">
        {{-- Page du formulaire --}}
        <div class="adm-card p-6 xl:col-span-2">
            <h2 class="font-sans text-base font-semibold">Page où la demande a été envoyée</h2>
            <p class="mb-5 text-xs text-ink-400">Les 8 pages qui génèrent le plus de demandes.</p>
            @include('admin.requests.partials.hbars', ['rows' => $byPage, 'empty' => 'Pas encore de données : la page d’origine est enregistrée pour les nouvelles demandes.'])
        </div>

        {{-- Statut --}}
        <div class="adm-card p-6">
            <h2 class="mb-5 font-sans text-base font-semibold">Avancement</h2>
            @include('admin.requests.partials.hbars', ['rows' => $byStatus, 'base' => $base])
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-3">
        {{-- Jour de la semaine --}}
        <div class="adm-card p-6">
            <h2 class="font-sans text-base font-semibold">Jour de la semaine</h2>
            <p class="mb-5 text-xs text-ink-400">Quand les demandes arrivent.</p>
            <div class="flex h-32 items-end gap-2 border-b border-ink-100">
                @foreach ($byWeekday as $day)
                    <div class="group relative flex h-full flex-1 items-end" title="{{ ucfirst($day['name']) }} : {{ $day['count'] }} demande(s)">
                        <div class="w-full rounded-t-[4px] {{ $day['count'] ? 'bg-ink-800 group-hover:bg-accent' : 'bg-ink-100' }} transition-colors" style="height: {{ $day['count'] ? max(4, $day['count'] / $weekdayMax * 100) : 2 }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex gap-2 text-center text-xs text-ink-400">
                @foreach ($byWeekday as $day)<span class="flex-1">{{ $day['label'] }}<span class="block font-medium text-ink-700">{{ $day['count'] }}</span></span>@endforeach
            </div>
        </div>

        {{-- Sites référents + campagnes --}}
        <div class="adm-card p-6">
            <h2 class="font-sans text-base font-semibold">Sites référents</h2>
            <p class="mb-5 text-xs text-ink-400">Site visité juste avant le nôtre.</p>
            @include('admin.requests.partials.hbars', ['rows' => $byReferrer, 'empty' => 'Aucun site référent sur cette période.'])
            @if ($byCampaign->isNotEmpty())
                <h3 class="mb-4 mt-7 text-sm font-semibold text-ink-900">Campagnes (liens suivis)</h3>
                @include('admin.requests.partials.hbars', ['rows' => $byCampaign])
            @endif
        </div>

        {{-- Langue --}}
        <div class="adm-card p-6">
            <h2 class="font-sans text-base font-semibold">Langue du visiteur</h2>
            <p class="mb-5 text-xs text-ink-400">Langue du site au moment de la demande.</p>
            @include('admin.requests.partials.hbars', ['rows' => $byLocale])
            <div class="mt-7 rounded-xl bg-ink-50 p-4 text-sm">
                <p class="font-medium text-ink-900">{{ $pct($kpis['optin'], $kpis['total']) }} % acceptent le marketing</p>
                <p class="mt-0.5 text-xs text-ink-500">{{ $kpis['optin'] }} demande(s) avec accord pour recevoir les offres.</p>
            </div>
        </div>
    </div>
@endsection
