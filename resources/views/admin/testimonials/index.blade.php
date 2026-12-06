@extends('admin.layout')

@section('title', 'Témoignages')

@section('actions')
    <a href="{{ route('about') }}#temoignages" target="_blank" rel="noopener" class="adm-btn-ghost"><x-icon name="eye" size="16" /> <span class="hidden sm:inline">Voir sur le site</span></a>
    <a href="{{ route('admin.testimonials.create') }}" class="adm-btn-primary"><x-icon name="plus" size="16" /> <span class="hidden sm:inline">Nouveau témoignage</span><span class="sm:hidden">Nouveau</span></a>
@endsection

@section('content')
    <div class="mb-5 rounded-2xl border border-ink-100 bg-white p-4 text-sm text-ink-600">
        <p class="flex gap-2"><x-icon name="info" size="17" class="mt-0.5 shrink-0 text-accent" />
            <span>{{ $online }} témoignage(s) en ligne sur {{ $items->count() }}, dont {{ $home }} sur l’accueil (les 3 premiers de la liste sont mis en avant).
            Tous les témoignages publiés apparaissent sur la page « L’agence ». Ne publiez un témoignage qu’avec l’accord écrit du client, sans promettre de résultat.</span></p>
    </div>

    @if ($items->isEmpty())
        <div class="adm-card px-6 py-16 text-center text-sm text-ink-400">
            <x-icon name="quote" size="30" class="mx-auto mb-3 text-ink-300" />
            Aucun témoignage pour le moment. <a href="{{ route('admin.testimonials.create') }}" class="font-medium text-accent hover:underline">Ajouter un témoignage</a>
        </div>
    @else
        <div class="adm-card divide-y divide-ink-100 overflow-hidden">
            @foreach ($items as $item)
                @php $live = $item->published && $item->consent; @endphp
                <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-start {{ $live ? '' : 'bg-ink-50/60' }}">
                    <div class="flex items-start gap-3 sm:contents">
                        <div class="flex shrink-0 gap-1 sm:flex-col">
                            @foreach (['haut' => 'Monter', 'bas' => 'Descendre'] as $dir => $label)
                                <form method="POST" action="{{ route('admin.testimonials.move', [$item->id, $dir]) }}">
                                    @csrf
                                    <button class="flex h-7 w-7 items-center justify-center rounded-md border border-ink-200 text-ink-500 hover:border-ink-900 hover:text-ink-900 disabled:opacity-30"
                                            title="{{ $label }}" @disabled(($dir === 'haut' && $loop->parent->first) || ($dir === 'bas' && $loop->parent->last))>
                                        <x-icon name="{{ $dir === 'haut' ? 'chevron-up' : 'chevron-down' }}" size="14" />
                                    </button>
                                </form>
                            @endforeach
                        </div>
                        @if ($item->photoUrl())
                            <img src="{{ $item->photoUrl() }}" alt="" class="h-12 w-12 shrink-0 rounded-full object-cover">
                        @else
                            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-ink-900 font-display font-bold text-white">{{ mb_strtoupper(mb_substr($item->name, 0, 1)) }}</span>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            @if ($live)
                                <span class="adm-pill bg-emerald-50 text-emerald-700">En ligne</span>
                            @else
                                <span class="adm-pill bg-ink-100 text-ink-600">Masqué</span>
                            @endif
                            @if ($live && $item->on_home) <span class="adm-pill bg-sky-50 text-sky-700">Accueil</span> @endif
                            @unless ($item->consent) <span class="adm-pill bg-amber-50 text-amber-800">Accord du client à confirmer</span> @endunless
                            @if (empty($item->content['en']['text'])) <span class="text-amber-600">pas de version anglaise</span> @endif
                        </div>
                        <a href="{{ route('admin.testimonials.edit', $item->id) }}" class="mt-1.5 block font-semibold leading-snug text-ink-900 hover:text-accent">
                            {{ $item->name }} <span class="font-normal text-ink-400">· {{ collect([$item->t('service', 'fr'), $item->t('detail', 'fr')])->filter()->implode(' · ') }}</span>
                        </a>
                        <p class="mt-1 line-clamp-2 text-sm text-ink-500">« {{ $item->t('text', 'fr') }} »</p>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <a href="{{ route('admin.testimonials.edit', $item->id) }}" class="adm-btn-ghost !py-1.5"><x-icon name="pencil" size="14" /> Modifier</a>
                        <form method="POST" action="{{ route('admin.testimonials.toggle', $item->id) }}">
                            @csrf
                            <button class="adm-btn-ghost !py-1.5" title="{{ $item->published ? 'Masquer du site' : 'Publier' }}"><x-icon :name="$item->published ? 'eye' : 'lock'" size="14" /></button>
                        </form>
                        <form method="POST" action="{{ route('admin.testimonials.destroy', $item->id) }}" onsubmit="return confirm('Supprimer définitivement ce témoignage ?')">
                            @csrf @method('DELETE')
                            <button class="adm-btn-ghost !py-1.5 hover:!text-red-600" title="Supprimer"><x-icon name="trash" size="14" /></button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
