@extends('admin.layout')

@section('title', 'Textes du site')

@section('actions')
    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="adm-btn-ghost"><x-icon name="eye" size="16" /> <span class="hidden sm:inline">Voir le site</span></a>
@endsection

@section('content')
    <div class="mb-6 grid gap-4 lg:grid-cols-[1fr_auto] lg:items-end">
        <div>
            <h2 class="text-2xl">Modifiez les textes, en français et en anglais</h2>
            <p class="mt-1 max-w-2xl text-sm text-ink-500">Choisissez une rubrique. Chaque texte s’affiche avec sa version française et anglaise côte à côte. Vos changements sont en ligne dès l’enregistrement, et vous pouvez toujours revenir au texte d’origine.</p>
        </div>
        @if ($lastUpdate)
            <p class="text-xs text-ink-400">Dernière modification : {{ \Illuminate\Support\Carbon::parse($lastUpdate)->locale('fr')->diffForHumans() }}</p>
        @endif
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach ($groups as $g)
            <a href="{{ route('admin.content.edit', $g['slug']) }}" class="adm-card group flex flex-col p-5 transition hover:-translate-y-0.5 hover:shadow-soft">
                <div class="flex items-start justify-between">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-ink-50 text-ink-700 transition group-hover:bg-ink-900 group-hover:text-white"><x-icon :name="$g['icon']" /></span>
                    @if ($g['modified'])
                        <span class="adm-pill bg-accent-soft text-accent-dark">{{ $g['modified'] }} personnalisé(s)</span>
                    @endif
                </div>
                <h3 class="mt-4 font-sans text-base font-semibold text-ink-900">{{ $g['title'] }}</h3>
                <p class="mt-1 flex-1 text-sm text-ink-500">{{ $g['description'] }}</p>
                <p class="mt-4 flex items-center justify-between text-xs text-ink-400">
                    <span>{{ $g['fields'] }} textes</span>
                    <span class="inline-flex items-center gap-1 font-medium text-ink-700 group-hover:text-accent">Modifier <x-icon name="arrow-right" size="14" class="transition group-hover:translate-x-0.5" /></span>
                </p>
            </a>
        @endforeach

        <a href="{{ route('admin.media') }}" class="group flex flex-col rounded-2xl border border-dashed border-ink-200 p-5 transition hover:border-ink-400">
            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-accent-soft text-accent"><x-icon name="image" /></span>
            <h3 class="mt-4 font-sans text-base font-semibold text-ink-900">Et les images ?</h3>
            <p class="mt-1 flex-1 text-sm text-ink-500">Les photos se changent dans la rubrique Images.</p>
            <span class="mt-4 inline-flex items-center gap-1 text-xs font-medium text-ink-700 group-hover:text-accent">Ouvrir <x-icon name="arrow-right" size="14" /></span>
        </a>
    </div>

    <div class="mt-8 flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-900">
        <x-icon name="info" size="18" class="mt-px shrink-0" />
        <p>Rappel : le site ne doit jamais promettre l’obtention d’un visa, annoncer des prix ou des délais non confirmés, ni publier un témoignage sans l’accord écrit du client.</p>
    </div>
@endsection
