@extends('admin.layout')

@section('title', 'Conseils & actualités')

@section('actions')
    <a href="{{ route('blog') }}" target="_blank" rel="noopener" class="adm-btn-ghost"><x-icon name="eye" size="16" /> <span class="hidden sm:inline">Voir la page</span></a>
    <a href="{{ route('admin.posts.create') }}" class="adm-btn-primary"><x-icon name="plus" size="16" /> Nouvel article</a>
@endsection

@section('content')
    @php
        $tabs = ['' => ['Tous', $total], 'online' => ['En ligne', $counts['online'] ?? 0], 'scheduled' => ['Programmés', $counts['scheduled'] ?? 0], 'draft' => ['Brouillons', $counts['draft'] ?? 0]];
        $pills = ['online' => ['En ligne', 'bg-emerald-50 text-emerald-700'], 'scheduled' => ['Programmé', 'bg-sky-50 text-sky-700'], 'draft' => ['Brouillon', 'bg-ink-100 text-ink-600']];
    @endphp

    <div class="mb-5 rounded-2xl border border-ink-100 bg-white p-4 text-sm text-ink-600">
        <p class="flex gap-2"><x-icon name="info" size="17" class="mt-0.5 shrink-0 text-accent" />
            Les articles s’affichent du plus récent au plus ancien. Les 3 derniers apparaissent sur la page d’accueil. Une date future programme la publication.</p>
    </div>

    <div class="mb-5 flex flex-wrap items-end justify-between gap-3 border-b border-ink-100">
        <div class="flex gap-1 overflow-x-auto">
            @foreach ($tabs as $key => [$label, $count])
                @php $active = $filter === (string) $key; @endphp
                <a href="{{ route('admin.posts', array_filter(['statut' => $key, 'q' => $search])) }}"
                   class="-mb-px flex items-center gap-2 whitespace-nowrap border-b-2 px-4 py-2.5 text-sm transition {{ $active ? 'border-ink-900 font-medium text-ink-900' : 'border-transparent text-ink-500 hover:text-ink-900' }}">
                    {{ $label }} <span class="rounded-full px-1.5 text-xs {{ $active ? 'bg-ink-900 text-white' : 'bg-ink-100 text-ink-600' }}">{{ $count }}</span>
                </a>
            @endforeach
        </div>
        <form method="GET" class="mb-2 flex gap-2">
            @if ($filter) <input type="hidden" name="statut" value="{{ $filter }}"> @endif
            <input type="search" name="q" value="{{ $search }}" placeholder="Rechercher un titre…" class="adm-input !w-56 !py-1.5">
        </form>
    </div>

    @if ($posts->isEmpty())
        <div class="adm-card px-6 py-16 text-center text-sm text-ink-400">
            <x-icon name="book-open" size="30" class="mx-auto mb-3 text-ink-300" />
            Aucun article ici. <a href="{{ route('admin.posts.create') }}" class="font-medium text-accent hover:underline">Écrire un article</a>
        </div>
    @else
        <div class="adm-card divide-y divide-ink-100 overflow-hidden">
            @foreach ($posts as $post)
                @php [$pillLabel, $pillClass] = $pills[$post->status()]; @endphp
                <div class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center">
                    <a href="{{ route('admin.posts.edit', $post->id) }}" class="relative block aspect-[16/10] w-full shrink-0 overflow-hidden rounded-xl bg-ink-100 sm:w-36">
                        @if ($post->imageUrl())
                            <img src="{{ $post->imageUrl() }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover">
                        @else
                            <span class="absolute inset-0 flex items-center justify-center text-ink-300"><x-icon name="book-open" size="24" /></span>
                        @endif
                    </a>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-ink-400">
                            <span class="adm-pill {{ $pillClass }}">{{ $pillLabel }}</span>
                            @if ($post->t('category', 'fr')) <span>{{ $post->t('category', 'fr') }}</span> · @endif
                            <span>{{ $post->published_at->locale('fr')->isoFormat('D MMM YYYY') }}</span>
                            @if (empty($post->content['en']['title'])) · <span class="text-amber-600">pas de version anglaise</span> @endif
                            · <span class="inline-flex items-center gap-1 text-ink-500" title="Lectures sur 30 jours / depuis le début"><x-icon name="eye" size="12" /> {{ $stats[$post->id]['d30'] }} lecture(s) sur 30 j · {{ $stats[$post->id]['total'] }} au total</span>
                        </div>
                        <a href="{{ route('admin.posts.edit', $post->id) }}" class="mt-1 block font-semibold leading-snug text-ink-900 hover:text-accent">{{ $post->t('title', 'fr') }}</a>
                        <p class="mt-0.5 line-clamp-1 text-sm text-ink-500">{{ $post->t('excerpt', 'fr') }}</p>
                    </div>
                    <div class="flex shrink-0 gap-2">
                        <a href="{{ route('admin.posts.edit', $post->id) }}" class="adm-btn-ghost !py-1.5"><x-icon name="pencil" size="14" /> Modifier</a>
                        <form method="POST" action="{{ route('admin.posts.toggle', $post->id) }}">
                            @csrf
                            <button class="adm-btn-ghost !py-1.5" title="{{ $post->published ? 'Masquer du site' : 'Publier' }}"><x-icon :name="$post->published ? 'eye' : 'lock'" size="14" /></button>
                        </form>
                        <a href="{{ route('blog.show', $post) }}" target="_blank" rel="noopener" class="adm-btn-ghost !py-1.5" title="{{ $post->status() === 'online' ? 'Voir sur le site' : 'Aperçu' }}"><x-icon name="external-link" size="14" /></a>
                        <form method="POST" action="{{ route('admin.posts.destroy', $post->id) }}" onsubmit="return confirm('Supprimer définitivement cet article ?')">
                            @csrf @method('DELETE')
                            <button class="adm-btn-ghost !py-1.5 hover:!text-red-600" title="Supprimer"><x-icon name="trash" size="14" /></button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
