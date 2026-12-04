@extends('admin.layout')

@php
    $isNew = !$faq->exists;
    $val = fn (string $locale, string $field) => old("content.$locale.$field", $faq->content[$locale][$field] ?? '');
@endphp

@section('title', $isNew ? 'Nouvelle question' : 'Modifier la question')

@section('actions')
    <a href="{{ route('admin.faqs') }}" class="adm-btn-ghost"><x-icon name="arrow-left" size="16" /> <span class="hidden sm:inline">Toutes les questions</span></a>
@endsection

@section('content')
<form method="POST" action="{{ $isNew ? route('admin.faqs.store') : route('admin.faqs.update', $faq->id) }}"
      x-data="{ lang: 'fr' }" class="grid gap-6 xl:grid-cols-3">
    @csrf
    @unless ($isNew) @method('PUT') @endunless

    <div class="adm-card p-6 xl:col-span-2">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-sans text-base font-semibold">Question et réponse</h2>
            <div class="inline-flex rounded-lg border border-ink-200 p-0.5 text-sm">
                <button type="button" @click="lang = 'fr'" :class="lang === 'fr' ? 'bg-ink-900 text-white' : 'text-ink-600'" class="rounded-md px-3 py-1.5 font-medium">Français</button>
                <button type="button" @click="lang = 'en'" :class="lang === 'en' ? 'bg-ink-900 text-white' : 'text-ink-600'" class="rounded-md px-3 py-1.5 font-medium">English</button>
            </div>
        </div>

        @foreach (['fr', 'en'] as $locale)
            <div x-show="lang === '{{ $locale }}'" @if($locale === 'en') x-cloak @endif class="space-y-5">
                @if ($locale === 'en')
                    <p class="rounded-lg bg-ink-50 p-3 text-xs text-ink-500">Champ anglais vide = le texte français est affiché aux visiteurs anglophones.</p>
                @endif
                <div>
                    <label class="adm-label" for="q-{{ $locale }}">Question @if ($locale === 'fr')<span class="text-accent">*</span>@endif</label>
                    <input id="q-{{ $locale }}" name="content[{{ $locale }}][question]" type="text" maxlength="255" value="{{ $val($locale, 'question') }}"
                           class="adm-input @error("content.$locale.question") border-red-400 @enderror" placeholder="{{ $locale === 'fr' ? 'Ex. : Combien de temps faut-il pour obtenir un visa ?' : 'E.g. How long does a visa take?' }}">
                    @error("content.$locale.question") <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="adm-label" for="a-{{ $locale }}">Réponse @if ($locale === 'fr')<span class="text-accent">*</span>@endif</label>
                    <textarea id="a-{{ $locale }}" name="content[{{ $locale }}][answer]" rows="8"
                              class="adm-input @error("content.$locale.answer") border-red-400 @enderror">{{ $val($locale, 'answer') }}</textarea>
                    <p class="mt-1 text-xs text-ink-400">Texte simple ; les retours à la ligne sont conservés. Restez factuel : pas de délai ni de résultat garanti.</p>
                    @error("content.$locale.answer") <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="adm-label" for="k-{{ $locale }}">Mots-clés pour l’assistant <span class="font-normal text-ink-400">(facultatif)</span></label>
                    <input id="k-{{ $locale }}" name="content[{{ $locale }}][keywords]" type="text" maxlength="500" value="{{ $val($locale, 'keywords') }}" class="adm-input"
                           placeholder="{{ $locale === 'fr' ? 'visa, délai, combien de temps' : 'visa, delay, how long' }}">
                    <p class="mt-1 text-xs text-ink-400">Séparés par des virgules. Aident l’assistant à reconnaître la question quand un visiteur la formule autrement.</p>
                </div>
            </div>
        @endforeach
    </div>

    <div class="space-y-6">
        <div class="adm-card space-y-4 p-6">
            <h2 class="font-sans text-base font-semibold">Affichage</h2>
            <label class="flex items-center gap-3 rounded-lg border border-ink-100 p-3 text-sm">
                <input type="checkbox" name="published" value="1" @checked(old('published', $faq->published)) class="h-4 w-4 accent-ink-900">
                <span><span class="font-medium text-ink-900">Publiée</span><span class="block text-xs text-ink-500">Visible sur la page FAQ et utilisée par l’assistant.</span></span>
            </label>
            <label class="flex items-center gap-3 rounded-lg border border-ink-100 p-3 text-sm">
                <input type="checkbox" name="on_home" value="1" @checked(old('on_home', $faq->on_home)) class="h-4 w-4 accent-ink-900">
                <span><span class="font-medium text-ink-900">Afficher sur l’accueil</span><span class="block text-xs text-ink-500">6 questions maximum, dans l’ordre de la liste.</span></span>
            </label>
            <div>
                <label class="adm-label" for="action">Bouton proposé par l’assistant</label>
                <select id="action" name="action" class="adm-input">
                    <option value="">— Aucun —</option>
                    @foreach (\App\Models\Faq::ACTIONS as $key => $label)
                        <option value="{{ $key }}" @selected(old('action', $faq->action) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-ink-400">Affiché sous la réponse dans l’assistant (le bouton WhatsApp est toujours proposé).</p>
            </div>
        </div>

        <button class="adm-btn-primary w-full !py-2.5"><x-icon name="check" size="16" /> {{ $isNew ? 'Ajouter la question' : 'Enregistrer' }}</button>
    </div>
</form>

@unless ($isNew)
    <div class="mt-6 flex justify-end">
        <form method="POST" action="{{ route('admin.faqs.destroy', $faq->id) }}" onsubmit="return confirm('Supprimer définitivement cette question ?')">
            @csrf @method('DELETE')
            <button class="adm-btn-danger"><x-icon name="trash" size="16" /> Supprimer</button>
        </form>
    </div>
@endunless
@endsection
