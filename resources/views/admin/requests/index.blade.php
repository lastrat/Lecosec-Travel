@extends('admin.layout')

@section('title', 'Demandes')

@section('actions')
    @if (Auth::guard('admin')->user()->allows('requests.export'))
        <a href="{{ route('admin.demandes.export', request()->query()) }}" class="adm-btn-primary"><x-icon name="download" size="16" /> <span class="hidden sm:inline">Exporter en Excel</span></a>
    @endif
@endsection

@section('content')
    @php
        $filters = request()->only(['status', 'service', 'from', 'to', 'q', 'qualite', 'provenance']);
        $hasFilters = collect($filters)->filter()->isNotEmpty();
        $tabs = ['' => ['Toutes', $counts->sum()]] + collect($statuses)->map(fn ($l, $k) => [$l, (int) ($counts[$k] ?? 0)])->all();
    @endphp

    @include('admin.requests.partials.tabs')

    {{-- Onglets statut --}}
    <div class="mb-5 flex gap-1 overflow-x-auto border-b border-ink-100">
        @foreach ($tabs as $key => [$label, $count])
            @php $active = (string) request('status') === (string) $key; @endphp
            <a href="{{ route('admin.demandes', array_merge($filters, ['status' => $key ?: null, 'page' => null])) }}"
               class="-mb-px flex items-center gap-2 whitespace-nowrap border-b-2 px-4 py-2.5 text-sm transition {{ $active ? 'border-ink-900 font-medium text-ink-900' : 'border-transparent text-ink-500 hover:text-ink-900' }}">
                {{ $label }} <span class="rounded-full px-1.5 text-xs {{ $active ? 'bg-ink-900 text-white' : 'bg-ink-100 text-ink-600' }}">{{ $count }}</span>
            </a>
        @endforeach
    </div>

    {{-- Filtres --}}
    <form method="GET" class="adm-card mb-5 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-4 2xl:grid-cols-[1.6fr_1fr_1fr_1fr_auto_auto_auto]">
        <input type="hidden" name="status" value="{{ request('status') }}">
        <div class="relative">
            <x-icon name="search" size="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Nom, e-mail, téléphone, message…" class="adm-input pl-9">
        </div>
        <select name="service" class="adm-input" onchange="this.form.submit()">
            <option value="">Tous les services</option>
            @foreach ($types as $key => $type)
                <option value="{{ $key }}" @selected(request('service') === $key)>{{ $type['title'] }}</option>
            @endforeach
        </select>
        <select name="qualite" class="adm-input" onchange="this.form.submit()">
            <option value="">Toutes qualités</option>
            @foreach ($qualities as $key => [$label])
                <option value="{{ $key }}" @selected(request('qualite') === $key)>{{ $label }}</option>
            @endforeach
            <option value="aucune" @selected(request('qualite') === 'aucune')>Non évaluée</option>
        </select>
        <select name="provenance" class="adm-input" onchange="this.form.submit()">
            <option value="">Toutes provenances</option>
            @foreach ($sources as $key => [$label])
                <option value="{{ $key }}" @selected(request('provenance') === $key)>{{ $label }}</option>
            @endforeach
            <option value="inconnue" @selected(request('provenance') === 'inconnue')>Non renseignée</option>
        </select>
        <input type="date" name="from" value="{{ request('from') }}" class="adm-input" title="Depuis le">
        <input type="date" name="to" value="{{ request('to') }}" class="adm-input" title="Jusqu’au">
        <div class="flex gap-2">
            <button class="adm-btn-primary flex-1"><x-icon name="filter" size="16" /> Filtrer</button>
            @if ($hasFilters)
                <a href="{{ route('admin.demandes') }}" class="adm-btn-ghost" title="Effacer les filtres"><x-icon name="x" size="16" /></a>
            @endif
        </div>
    </form>

    <div class="adm-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead class="border-b border-ink-100 bg-ink-50/60">
                    <tr>
                        <th class="adm-th">Contact</th>
                        <th class="adm-th">Service</th>
                        <th class="adm-th">Téléphone</th>
                        <th class="adm-th">Reçue</th>
                        <th class="adm-th">Qualité</th>
                        <th class="adm-th">Statut</th>
                        <th class="adm-th"><span class="sr-only">Ouvrir</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-50">
                    @forelse ($requests as $r)
                        <tr class="group cursor-pointer transition hover:bg-ink-50/60 {{ $r->status === 'new' ? 'bg-accent-soft/30' : '' }}" onclick="if (!event.target.closest('a')) window.location='{{ route('admin.demande.detail', $r->id) }}'">
                            <td class="adm-td">
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink-100 text-sm font-semibold text-ink-700">{{ mb_strtoupper(mb_substr($r->full_name, 0, 1)) }}</span>
                                    <div class="min-w-0">
                                        <p class="truncate font-medium text-ink-900 {{ $r->status === 'new' ? 'font-semibold' : '' }}">{{ $r->full_name }}</p>
                                        <p class="truncate text-xs text-ink-400">{{ $r->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="adm-td">
                                <p class="whitespace-nowrap">{{ $r->service_label }}</p>
                                @if (!empty($r->service_specific['context']))
                                    <p class="max-w-[16rem] truncate text-xs text-ink-400">{{ $r->service_specific['context'] }}</p>
                                @endif
                            </td>
                            <td class="adm-td whitespace-nowrap">
                                @if ($r->phone)
                                    <a href="https://wa.me/{{ Site::normalizePhone($r->phone, false) }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 text-ink-700 hover:text-whatsapp">
                                        <x-icon name="whatsapp" size="15" class="text-whatsapp" /> {{ $r->phone }}
                                    </a>
                                @else
                                    <span class="text-ink-300">—</span>
                                @endif
                            </td>
                            <td class="adm-td whitespace-nowrap">
                                <p>{{ $r->created_at->format('d/m/Y') }}</p>
                                <p class="text-xs text-ink-400">{{ $r->created_at->locale('fr')->diffForHumans() }}</p>
                            </td>
                            <td class="adm-td">
                                @if ($r->quality)
                                    <span class="adm-pill {{ $qualities[$r->quality][2] ?? '' }}">{{ $r->qualityLabel() }}</span>
                                @else
                                    <span class="text-xs text-ink-300">—</span>
                                @endif
                            </td>
                            <td class="adm-td">@include('admin.partials.status', ['status' => $r->status])</td>
                            <td class="adm-td text-right"><x-icon name="chevron-right" size="18" class="text-ink-300 transition group-hover:translate-x-0.5 group-hover:text-ink-700" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center text-sm text-ink-400">
                                <x-icon name="inbox" size="28" class="mx-auto mb-2 text-ink-300" />
                                {{ $hasFilters ? 'Aucune demande ne correspond à ces filtres.' : 'Aucune demande pour l’instant.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($requests->hasPages())
            <div class="border-t border-ink-100 px-4 py-3">{{ $requests->links('admin.partials.pagination') }}</div>
        @endif
    </div>
    <p class="mt-3 text-xs text-ink-400">{{ $requests->total() }} demande(s). L’export Excel reprend exactement les filtres affichés.</p>
@endsection
