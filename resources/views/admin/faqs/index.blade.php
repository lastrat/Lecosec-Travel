@extends('admin.layout')

@section('title', 'Questions fréquentes')

@section('actions')
    <a href="{{ route('faq') }}" target="_blank" rel="noopener" class="adm-btn-ghost"><x-icon name="eye" size="16" /> <span class="hidden sm:inline">Voir la page</span></a>
    <a href="{{ route('admin.faqs.create') }}" class="adm-btn-primary"><x-icon name="plus" size="16" /> Nouvelle question</a>
@endsection

@section('content')
    <div class="mb-5 rounded-2xl border border-ink-100 bg-white p-4 text-sm text-ink-600">
        <p class="flex gap-2"><x-icon name="info" size="17" class="mt-0.5 shrink-0 text-accent" />
            <span>{{ $online }} question(s) en ligne sur {{ $total }}, dont {{ $home }} affichée(s) sur l’accueil (6 maximum).
            Les questions publiées servent aussi de réponses à l’assistant du site. Utilisez les flèches pour changer l’ordre.</span></p>
    </div>

    <form method="GET" class="mb-5 flex justify-end">
        <input type="search" name="q" value="{{ $search }}" placeholder="Rechercher une question…" class="adm-input !w-64 !py-1.5">
    </form>

    @if ($faqs->isEmpty())
        <div class="adm-card px-6 py-16 text-center text-sm text-ink-400">
            <x-icon name="message-circle" size="30" class="mx-auto mb-3 text-ink-300" />
            Aucune question ici. <a href="{{ route('admin.faqs.create') }}" class="font-medium text-accent hover:underline">Ajouter une question</a>
        </div>
    @else
        <div class="adm-card divide-y divide-ink-100 overflow-hidden">
            @foreach ($faqs as $faq)
                <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-start {{ $faq->published ? '' : 'bg-ink-50/60' }}">
                    @if ($search === '')
                        <div class="flex shrink-0 gap-1 sm:flex-col">
                            @foreach (['haut' => 'Monter', 'bas' => 'Descendre'] as $dir => $label)
                                <form method="POST" action="{{ route('admin.faqs.move', [$faq->id, $dir]) }}">
                                    @csrf
                                    <button class="flex h-7 w-7 items-center justify-center rounded-md border border-ink-200 text-ink-500 hover:border-ink-900 hover:text-ink-900 disabled:opacity-30"
                                            title="{{ $label }}" @disabled(($dir === 'haut' && $loop->parent->first) || ($dir === 'bas' && $loop->parent->last))>
                                        <x-icon name="{{ $dir === 'haut' ? 'chevron-up' : 'chevron-down' }}" size="14" />
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    @endif
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 text-xs">
                            @if ($faq->published)
                                <span class="adm-pill bg-emerald-50 text-emerald-700">En ligne</span>
                            @else
                                <span class="adm-pill bg-ink-100 text-ink-600">Masquée</span>
                            @endif
                            @if ($faq->on_home) <span class="adm-pill bg-sky-50 text-sky-700">Accueil</span> @endif
                            @if ($faq->action) <span class="text-ink-400">Bouton : {{ \App\Models\Faq::ACTIONS[$faq->action] ?? $faq->action }}</span> @endif
                            @if (empty($faq->content['en']['question'])) <span class="text-amber-600">pas de version anglaise</span> @endif
                        </div>
                        <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="mt-1.5 block font-semibold leading-snug text-ink-900 hover:text-accent">{{ $faq->t('question', 'fr') }}</a>
                        <p class="mt-1 line-clamp-2 text-sm text-ink-500">{{ $faq->t('answer', 'fr') }}</p>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <a href="{{ route('admin.faqs.edit', $faq->id) }}" class="adm-btn-ghost !py-1.5"><x-icon name="pencil" size="14" /> Modifier</a>
                        <form method="POST" action="{{ route('admin.faqs.toggle', $faq->id) }}">
                            @csrf
                            <button class="adm-btn-ghost !py-1.5" title="{{ $faq->published ? 'Masquer du site' : 'Publier' }}"><x-icon :name="$faq->published ? 'eye' : 'lock'" size="14" /></button>
                        </form>
                        <form method="POST" action="{{ route('admin.faqs.destroy', $faq->id) }}" onsubmit="return confirm('Supprimer définitivement cette question ?')">
                            @csrf @method('DELETE')
                            <button class="adm-btn-ghost !py-1.5 hover:!text-red-600" title="Supprimer"><x-icon name="trash" size="14" /></button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
