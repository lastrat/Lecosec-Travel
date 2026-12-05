@extends('admin.layout')

@section('title', 'Contacts & export')

@section('content')
    @php
        $filters = request()->only(['optin', 'service', 'from', 'to', 'q']);
        $hasFilters = collect($filters)->filter()->isNotEmpty();
        $optin = request()->boolean('optin');
    @endphp

    {{-- Bandeau export --}}
    <div class="mb-6 overflow-hidden rounded-2xl bg-ink-950 text-white">
        <div class="grid gap-6 p-6 md:grid-cols-[1fr_auto] md:items-center md:p-8">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.16em] text-accent">Carnet d’adresses</p>
                <h2 class="mt-2 text-2xl text-white md:text-3xl">{{ $totals['all'] }} contact(s), dont {{ $totals['optin'] }} ouverts au marketing</h2>
                <p class="mt-2 max-w-2xl text-sm text-ink-300">Une ligne par personne, même si elle nous a écrit plusieurs fois. Le fichier Excel contient nom, e-mail, téléphone au format international, lien WhatsApp direct, services demandés et dates.</p>
            </div>
            @if (Auth::guard('admin')->user()->allows('contacts.export'))
            <div class="flex flex-col gap-2 sm:flex-row md:flex-col">
                <a href="{{ route('admin.contacts.export', array_merge($filters, ['optin' => 1])) }}" class="adm-btn bg-accent px-5 py-3 text-white hover:bg-accentHover">
                    <x-icon name="megaphone" size="16" /> Export marketing (.xlsx)
                </a>
                <a href="{{ route('admin.contacts.export', $filters) }}" class="adm-btn border border-white/20 px-5 py-3 text-white hover:bg-white/10">
                    <x-icon name="download" size="16" /> {{ $hasFilters ? 'Exporter cette sélection' : 'Exporter tous les contacts' }}
                </a>
            </div>
            @endif
        </div>
        <div class="flex items-start gap-2 border-t border-white/10 bg-white/5 px-6 py-3 text-xs text-ink-300 md:px-8">
            <x-icon name="shield-check" size="16" class="mt-px shrink-0 text-accent" />
            <p>Pour vos campagnes (SMS, WhatsApp, e-mailing), utilisez l’<strong class="font-medium text-white">export marketing</strong> : il ne contient que les personnes qui ont coché « J’accepte de recevoir les offres ». Les autres ne doivent être recontactées que pour leur demande.</p>
        </div>
    </div>

    {{-- Filtres --}}
    <form method="GET" class="adm-card mb-5 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_auto_auto_auto_auto]">
        <div class="relative">
            <x-icon name="search" size="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Nom, e-mail ou téléphone…" class="adm-input pl-9">
        </div>
        <select name="service" class="adm-input" onchange="this.form.submit()">
            <option value="">Tous les services</option>
            @foreach ($types as $key => $type)
                <option value="{{ $key }}" @selected(request('service') === $key)>{{ $type['title'] }}</option>
            @endforeach
        </select>
        <input type="date" name="from" value="{{ request('from') }}" class="adm-input" title="Contact depuis le">
        <input type="date" name="to" value="{{ request('to') }}" class="adm-input" title="Jusqu’au">
        <label class="flex cursor-pointer items-center gap-2 whitespace-nowrap rounded-lg border border-ink-200 px-3 py-2 text-sm text-ink-700 has-[:checked]:border-emerald-300 has-[:checked]:bg-emerald-50">
            <input type="checkbox" name="optin" value="1" @checked($optin) onchange="this.form.submit()" class="rounded border-ink-300 text-emerald-600 focus:ring-emerald-500">
            Marketing OK
        </label>
        <div class="flex gap-2">
            <button class="adm-btn-primary flex-1"><x-icon name="filter" size="16" /> Filtrer</button>
            @if ($hasFilters)
                <a href="{{ route('admin.contacts') }}" class="adm-btn-ghost" title="Effacer les filtres"><x-icon name="x" size="16" /></a>
            @endif
        </div>
    </form>

    <div class="adm-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="border-b border-ink-100 bg-ink-50/60">
                    <tr>
                        <th class="adm-th">Contact</th>
                        <th class="adm-th">Téléphone</th>
                        <th class="adm-th">Services demandés</th>
                        <th class="adm-th text-center">Demandes</th>
                        <th class="adm-th">Dernier contact</th>
                        <th class="adm-th">Marketing</th>
                        <th class="adm-th"><span class="sr-only">Actions</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-50">
                    @forelse ($contacts as $c)
                        <tr class="transition hover:bg-ink-50/50">
                            <td class="adm-td">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink-100 text-sm font-semibold text-ink-700">{{ mb_strtoupper(mb_substr($c->full_name ?? '?', 0, 1)) }}</span>
                                    <div class="min-w-0">
                                        <p class="truncate font-medium text-ink-900">{{ $c->full_name }}</p>
                                        <a href="mailto:{{ $c->email }}" class="truncate text-xs text-ink-400 hover:text-accent">{{ $c->email }}</a>
                                    </div>
                                </div>
                            </td>
                            <td class="adm-td whitespace-nowrap">
                                @if ($c->phone)
                                    <p class="text-ink-900">{{ Site::normalizePhone($c->phone) }}</p>
                                    <a href="https://wa.me/{{ $c->whatsapp }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1 text-xs text-whatsapp hover:underline"><x-icon name="whatsapp" size="12" /> WhatsApp</a>
                                @else
                                    <span class="text-ink-300">—</span>
                                @endif
                            </td>
                            <td class="adm-td">
                                <div class="flex max-w-xs flex-wrap gap-1">
                                    @foreach (array_filter(explode(',', (string) $c->services)) as $s)
                                        <span class="adm-pill bg-ink-50 text-ink-600">{{ $types[$s]['title'] ?? $s }}</span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="adm-td text-center">
                                <a href="{{ route('admin.demandes', ['q' => $c->email]) }}" class="inline-flex h-7 min-w-[1.75rem] items-center justify-center rounded-full bg-ink-100 px-2 text-xs font-semibold text-ink-800 hover:bg-ink-900 hover:text-white" title="Voir ses demandes">{{ $c->total }}</a>
                            </td>
                            <td class="adm-td whitespace-nowrap">
                                <p>{{ \Illuminate\Support\Carbon::parse($c->last_at)->format('d/m/Y') }}</p>
                                <p class="text-xs text-ink-400">depuis le {{ \Illuminate\Support\Carbon::parse($c->first_at)->format('d/m/Y') }}</p>
                            </td>
                            <td class="adm-td">
                                @if ($c->consent)
                                    <span class="adm-pill bg-emerald-50 text-emerald-800"><x-icon name="check" size="12" /> Oui</span>
                                @else
                                    <span class="adm-pill bg-ink-100 text-ink-500">Non</span>
                                @endif
                            </td>
                            <td class="adm-td text-right">
                                @if (Auth::guard('admin')->user()->allows('contacts.delete'))
                                <form method="POST" action="{{ route('admin.contacts.destroy') }}" onsubmit="return confirm('Supprimer ce contact et ses {{ $c->total }} demande(s) ? Action définitive (droit à l’effacement).')">
                                    @csrf
                                    @method('DELETE')
                                    <input type="hidden" name="email" value="{{ $c->email }}">
                                    <button class="rounded-lg p-2 text-ink-300 transition hover:bg-red-50 hover:text-red-600" title="Supprimer ce contact"><x-icon name="trash" size="16" /></button>
                                </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center text-sm text-ink-400">
                                <x-icon name="users" size="28" class="mx-auto mb-2 text-ink-300" />
                                {{ $hasFilters ? 'Aucun contact ne correspond à ces filtres.' : 'Aucun contact pour l’instant.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($contacts->hasPages())
            <div class="border-t border-ink-100 px-4 py-3">{{ $contacts->links('admin.partials.pagination') }}</div>
        @endif
    </div>
@endsection
