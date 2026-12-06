@extends('admin.layout')

@php
    $isNew = !$item->exists;
    $val = fn (string $locale, string $field) => old("content.$locale.$field", $item->content[$locale][$field] ?? '');
@endphp

@section('title', $isNew ? 'Nouveau témoignage' : 'Modifier le témoignage')

@section('actions')
    <a href="{{ route('admin.testimonials') }}" class="adm-btn-ghost"><x-icon name="arrow-left" size="16" /> <span class="hidden sm:inline">Tous les témoignages</span></a>
@endsection

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $isNew ? route('admin.testimonials.store') : route('admin.testimonials.update', $item->id) }}"
      x-data="{ lang: 'fr', published: @js((bool) old('published', $item->published)), consent: @js((bool) old('consent', $item->consent)), preview: null }" class="grid gap-6 xl:grid-cols-3">
    @csrf
    @unless ($isNew) @method('PUT') @endunless

    <div class="space-y-6 xl:col-span-2">
        <div class="adm-card p-6">
            <h2 class="font-sans text-base font-semibold">Client</h2>
            <div class="mt-5 flex flex-col gap-5 sm:flex-row sm:items-start">
                <div class="shrink-0">
                    <template x-if="preview"><img :src="preview" alt="" class="h-20 w-20 rounded-full object-cover"></template>
                    <template x-if="!preview">
                        @if ($item->photoUrl())
                            <img src="{{ $item->photoUrl() }}" alt="" class="h-20 w-20 rounded-full object-cover">
                        @else
                            <span class="flex h-20 w-20 items-center justify-center rounded-full bg-ink-900 font-display text-2xl font-bold text-white">{{ $item->name ? mb_strtoupper(mb_substr($item->name, 0, 1)) : '?' }}</span>
                        @endif
                    </template>
                </div>
                <div class="grid flex-1 gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="adm-label" for="name">Prénom ou nom affiché <span class="text-accent">*</span></label>
                        <input id="name" name="name" value="{{ old('name', $item->name) }}" required maxlength="120" class="adm-input @error('name') border-red-400 @enderror" placeholder="Ex. : Matessa, ou Paul K.">
                        <p class="mt-1 text-xs text-ink-400">Le prénom seul ou avec l’initiale du nom suffit, pour protéger la vie privée du client.</p>
                        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="adm-label" for="photo">Photo <span class="font-normal text-ink-400">(facultative)</span></label>
                        <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="adm-input !py-1.5 text-sm"
                               @change="const f = $event.target.files[0]; preview = f ? URL.createObjectURL(f) : null">
                        <p class="mt-1 text-xs text-ink-400">JPG, PNG ou WebP, 5 Mo maximum. Recadrée en rond. Sans photo, l’initiale est affichée.</p>
                        @error('photo') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        @if ($item->photo)
                            <label class="mt-2 inline-flex items-center gap-2 text-xs text-ink-500"><input type="checkbox" name="remove_photo" value="1" class="h-3.5 w-3.5 accent-ink-900"> Retirer la photo actuelle</label>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="adm-card p-6">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-sans text-base font-semibold">Témoignage</h2>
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
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label class="adm-label" for="s-{{ $locale }}">Service concerné</label>
                            <input id="s-{{ $locale }}" name="content[{{ $locale }}][service]" maxlength="120" value="{{ $val($locale, 'service') }}" class="adm-input"
                                   placeholder="{{ $locale === 'fr' ? 'Ex. : Permis d’études' : 'E.g. Study permit' }}">
                        </div>
                        <div>
                            <label class="adm-label" for="d-{{ $locale }}">Précision <span class="font-normal text-ink-400">(année, ville…)</span></label>
                            <input id="d-{{ $locale }}" name="content[{{ $locale }}][detail]" maxlength="80" value="{{ $val($locale, 'detail') }}" class="adm-input"
                                   placeholder="{{ $locale === 'fr' ? 'Ex. : 2025, ou Famille de 3' : 'E.g. 2025, or Family of 3' }}">
                        </div>
                    </div>
                    <div>
                        <label class="adm-label" for="t-{{ $locale }}">Texte du témoignage @if ($locale === 'fr')<span class="text-accent">*</span>@endif</label>
                        <textarea id="t-{{ $locale }}" name="content[{{ $locale }}][text]" rows="6" maxlength="1500"
                                  class="adm-input @error("content.$locale.text") border-red-400 @enderror">{{ $val($locale, 'text') }}</textarea>
                        <p class="mt-1 text-xs text-ink-400">Les mots du client, ou un résumé fidèle validé par lui. 2 à 4 phrases conviennent le mieux.</p>
                        @error("content.$locale.text") <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="space-y-6">
        <div class="adm-card space-y-4 p-6">
            <h2 class="font-sans text-base font-semibold">Publication</h2>
            <label class="flex items-start gap-3 rounded-lg border p-3 text-sm" :class="consent ? 'border-emerald-200 bg-emerald-50/50' : 'border-amber-200 bg-amber-50/60'">
                <input type="checkbox" name="consent" value="1" x-model="consent" @checked(old('consent', $item->consent)) class="mt-0.5 h-4 w-4 accent-ink-900">
                <span><span class="font-medium text-ink-900">Le client a donné son accord écrit</span><span class="block text-xs text-ink-500">Obligatoire pour publier (message, e-mail ou formulaire signé à conserver).</span></span>
            </label>
            @error('consent') <p class="text-xs text-red-600">{{ $message }}</p> @enderror
            <label class="flex items-center gap-3 rounded-lg border border-ink-100 p-3 text-sm">
                <input type="checkbox" name="published" value="1" x-model="published" @checked(old('published', $item->published)) class="h-4 w-4 accent-ink-900">
                <span><span class="font-medium text-ink-900">Publié</span><span class="block text-xs text-ink-500">Visible sur la page « L’agence ».</span></span>
            </label>
            <label class="flex items-center gap-3 rounded-lg border border-ink-100 p-3 text-sm">
                <input type="checkbox" name="on_home" value="1" @checked(old('on_home', $item->on_home)) class="h-4 w-4 accent-ink-900">
                <span><span class="font-medium text-ink-900">Afficher sur l’accueil</span><span class="block text-xs text-ink-500">Les 3 premiers de la liste sont affichés.</span></span>
            </label>
            <p x-show="published && !consent" x-cloak class="rounded-lg bg-amber-50 p-3 text-xs text-amber-800">Cochez l’accord du client pour pouvoir publier, ou décochez « Publié » pour enregistrer en brouillon.</p>
        </div>

        <button class="adm-btn-primary w-full !py-2.5"><x-icon name="check" size="16" /> {{ $isNew ? 'Ajouter le témoignage' : 'Enregistrer' }}</button>
    </div>
</form>

@unless ($isNew)
    <div class="mt-6 flex justify-end">
        <form method="POST" action="{{ route('admin.testimonials.destroy', $item->id) }}" onsubmit="return confirm('Supprimer définitivement ce témoignage ?')">
            @csrf @method('DELETE')
            <button class="adm-btn-danger"><x-icon name="trash" size="16" /> Supprimer</button>
        </form>
    </div>
@endunless
@endsection
