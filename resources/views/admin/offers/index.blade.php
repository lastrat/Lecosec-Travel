@extends('admin.layout')

@section('title', 'Offres de voyage')

@section('actions')
    <a href="{{ route('offers') }}" target="_blank" rel="noopener" class="adm-btn-ghost"><x-icon name="eye" size="16" /> <span class="hidden sm:inline">Voir la page</span></a>
    <a href="{{ route('admin.offers.create') }}" class="adm-btn-primary"><x-icon name="plus" size="16" /> Nouvelle offre</a>
@endsection

@section('content')
    @php
        $tabs = ['' => ['Toutes', $total], 'online' => ['En ligne', $counts['online'] ?? 0], 'expired' => ['Expirées', $counts['expired'] ?? 0], 'draft' => ['Masquées', $counts['draft'] ?? 0]];
        $pills = ['online' => ['En ligne', 'bg-emerald-50 text-emerald-700'], 'expired' => ['Expirée', 'bg-amber-50 text-amber-700'], 'draft' => ['Masquée', 'bg-ink-100 text-ink-600']];
    @endphp

    <div class="mb-5 rounded-2xl border border-ink-100 bg-white p-4 text-sm text-ink-600">
        <p class="flex gap-2"><x-icon name="info" size="17" class="mt-0.5 shrink-0 text-accent" />
            Une offre disparaît automatiquement du site après sa date « Visible jusqu’au ». Les prix sont affichés « à partir de » : vérifiez-les avant de publier.</p>
    </div>

    <div class="mb-5 flex gap-1 overflow-x-auto border-b border-ink-100">
        @foreach ($tabs as $key => [$label, $count])
            @php $active = $filter === (string) $key; @endphp
            <a href="{{ route('admin.offers', $key ? ['statut' => $key] : []) }}"
               class="-mb-px flex items-center gap-2 whitespace-nowrap border-b-2 px-4 py-2.5 text-sm transition {{ $active ? 'border-ink-900 font-medium text-ink-900' : 'border-transparent text-ink-500 hover:text-ink-900' }}">
                {{ $label }} <span class="rounded-full px-1.5 text-xs {{ $active ? 'bg-ink-900 text-white' : 'bg-ink-100 text-ink-600' }}">{{ $count }}</span>
            </a>
        @endforeach
    </div>

    @if ($offers->isEmpty())
        <div class="adm-card px-6 py-16 text-center text-sm text-ink-400">
            <x-icon name="sun" size="30" class="mx-auto mb-3 text-ink-300" />
            Aucune offre ici. <a href="{{ route('admin.offers.create') }}" class="font-medium text-accent hover:underline">Créer une offre</a>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
            @foreach ($offers as $offer)
                @php [$pillLabel, $pillClass] = $pills[$offer->status()]; @endphp
                <div class="adm-card flex flex-col overflow-hidden">
                    <a href="{{ route('admin.offers.edit', $offer->id) }}" class="relative block aspect-[4/3] overflow-hidden bg-ink-100">
                        @if ($offer->imageUrl())
                            <img src="{{ $offer->imageUrl() }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover object-top">
                        @endif
                        <span class="adm-pill absolute left-3 top-3 {{ $pillClass }}">{{ $pillLabel }}</span>
                    </a>
                    <div class="flex flex-1 flex-col p-4">
                        <p class="text-xs text-ink-400">{{ \App\Models\Offer::CATEGORIES[$offer->category]['fr'] ?? $offer->category }} · ordre {{ $offer->sort }}</p>
                        <a href="{{ route('admin.offers.edit', $offer->id) }}" class="mt-1 font-semibold leading-snug text-ink-900 hover:text-accent">{{ $offer->t('title', 'fr') }}</a>
                        <p class="mt-1 text-sm font-medium text-accent">{{ $offer->t('price', 'fr') }}</p>
                        <p class="mt-1 text-xs text-ink-500">
                            @if ($offer->available_until)
                                Visible jusqu’au {{ $offer->available_until->locale('fr')->isoFormat('D MMM YYYY') }}
                            @else
                                Sans date de fin
                            @endif
                        </p>
                        <div class="mt-auto flex flex-wrap gap-2 pt-4">
                            <a href="{{ route('admin.offers.edit', $offer->id) }}" class="adm-btn-ghost flex-1 !py-1.5"><x-icon name="pencil" size="14" /> Modifier</a>
                            <form method="POST" action="{{ route('admin.offers.toggle', $offer->id) }}">
                                @csrf
                                <button class="adm-btn-ghost !py-1.5" title="{{ $offer->published ? 'Masquer du site' : 'Publier' }}"><x-icon :name="$offer->published ? 'eye' : 'lock'" size="14" /></button>
                            </form>
                            @if ($offer->status() === 'online')
                                <a href="{{ route('offers.show', $offer) }}" target="_blank" rel="noopener" class="adm-btn-ghost !py-1.5" title="Voir sur le site"><x-icon name="external-link" size="14" /></a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
