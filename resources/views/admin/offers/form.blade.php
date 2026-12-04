@extends('admin.layout')

@php
    $isNew = !$offer->exists;
    $val = function (string $locale, string $field) use ($offer) {
        $old = old("content.$locale.$field");
        if ($old !== null) {
            return $old;
        }
        $value = $offer->content[$locale][$field] ?? null;

        return is_array($value) ? implode("\n", $value) : (string) $value;
    };
    $date = fn (string $f) => old($f, optional($offer->{$f})->format('Y-m-d'));
@endphp

@section('title', $isNew ? 'Nouvelle offre' : 'Modifier l’offre')

@section('actions')
    <a href="{{ route('admin.offers') }}" class="adm-btn-ghost"><x-icon name="arrow-left" size="16" /> <span class="hidden sm:inline">Toutes les offres</span></a>
    @unless ($isNew)
        @if ($offer->status() === 'online')
            <a href="{{ route('offers.show', $offer) }}" target="_blank" rel="noopener" class="adm-btn-ghost"><x-icon name="eye" size="16" /> <span class="hidden sm:inline">Voir sur le site</span></a>
        @endif
    @endunless
@endsection

@section('content')
<form method="POST" action="{{ $isNew ? route('admin.offers.store') : route('admin.offers.update', $offer->id) }}" enctype="multipart/form-data"
      x-data="{ lang: 'fr' }" class="grid gap-6 xl:grid-cols-3">
    @csrf
    @unless ($isNew) @method('PUT') @endunless

    {{-- Textes bilingues --}}
    <div class="adm-card p-6 xl:col-span-2">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-sans text-base font-semibold">Textes de l’offre</h2>
            <div class="inline-flex rounded-lg border border-ink-200 p-0.5 text-sm">
                <button type="button" @click="lang = 'fr'" :class="lang === 'fr' ? 'bg-ink-900 text-white' : 'text-ink-600'" class="rounded-md px-3 py-1.5 font-medium">Français</button>
                <button type="button" @click="lang = 'en'" :class="lang === 'en' ? 'bg-ink-900 text-white' : 'text-ink-600'" class="rounded-md px-3 py-1.5 font-medium">English</button>
            </div>
        </div>

        @foreach (['fr' => 'Français', 'en' => 'English'] as $locale => $langLabel)
            <div x-show="lang === '{{ $locale }}'" @if($locale === 'en') x-cloak @endif class="grid gap-5 sm:grid-cols-2">
                @if ($locale === 'en')
                    <p class="sm:col-span-2 rounded-lg bg-ink-50 p-3 text-xs text-ink-500">Champ anglais vide = le texte français est affiché aux visiteurs anglophones.</p>
                @endif
                @foreach (\App\Models\Offer::FIELDS as $field => [$label, $type])
                    @php $name = "content[$locale][$field]"; $errKey = "content.$locale.$field"; @endphp
                    <div class="{{ in_array($type, ['textarea', 'list'], true) || $field === 'title' ? 'sm:col-span-2' : '' }}">
                        <label class="adm-label" for="f-{{ $locale }}-{{ $field }}">{{ $label }} @if ($field === 'title' && $locale === 'fr')<span class="text-accent">*</span>@endif</label>
                        @if ($type === 'text')
                            <input id="f-{{ $locale }}-{{ $field }}" name="{{ $name }}" type="text" maxlength="255" value="{{ $val($locale, $field) }}" class="adm-input @error($errKey) border-red-400 @enderror">
                        @else
                            <textarea id="f-{{ $locale }}-{{ $field }}" name="{{ $name }}" rows="{{ $type === 'list' ? 4 : 3 }}" class="adm-input @error($errKey) border-red-400 @enderror">{{ $val($locale, $field) }}</textarea>
                            @if ($type === 'list')
                                <p class="mt-1 text-xs text-ink-400">Un élément par ligne.</p>
                            @endif
                        @endif
                        @error($errKey) <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>

    {{-- Réglages --}}
    <div class="space-y-6">
        <div class="adm-card space-y-4 p-6">
            <h2 class="font-sans text-base font-semibold">Publication</h2>
            <label class="flex items-center gap-3 rounded-lg border border-ink-100 p-3 text-sm">
                <input type="checkbox" name="published" value="1" @checked(old('published', $offer->published)) class="h-4 w-4 accent-ink-900">
                <span><span class="font-medium text-ink-900">Publiée</span><span class="block text-xs text-ink-500">Décochez pour masquer l’offre sans la supprimer.</span></span>
            </label>
            <div>
                <label class="adm-label" for="available_until">Visible jusqu’au</label>
                <input id="available_until" name="available_until" type="date" value="{{ $date('available_until') }}" class="adm-input">
                <p class="mt-1 text-xs text-ink-400">Vide = sans limite. Conseil : la date de départ.</p>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="adm-label" for="category">Type</label>
                    <select id="category" name="category" class="adm-input">
                        @foreach (\App\Models\Offer::CATEGORIES as $key => $labels)
                            <option value="{{ $key }}" @selected(old('category', $offer->category) === $key)>{{ $labels['fr'] }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="adm-label" for="sort">Ordre</label>
                    <input id="sort" name="sort" type="number" min="0" value="{{ old('sort', $offer->sort) }}" class="adm-input">
                </div>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="adm-label" for="starts_at">Départ</label>
                    <input id="starts_at" name="starts_at" type="date" value="{{ $date('starts_at') }}" class="adm-input">
                </div>
                <div>
                    <label class="adm-label" for="ends_at">Retour</label>
                    <input id="ends_at" name="ends_at" type="date" value="{{ $date('ends_at') }}" class="adm-input">
                </div>
            </div>
            <div>
                <label class="adm-label" for="price_from">Prix minimum en FCFA (tri)</label>
                <input id="price_from" name="price_from" type="number" min="0" value="{{ old('price_from', $offer->price_from) }}" class="adm-input">
            </div>
            <div>
                <label class="adm-label" for="slug">Adresse de la page</label>
                <div class="flex items-center rounded-lg border border-ink-200 bg-ink-50 text-sm">
                    <span class="pl-3 text-ink-400">/offres/</span>
                    <input id="slug" name="slug" type="text" value="{{ old('slug', $offer->slug) }}" placeholder="automatique" class="min-w-0 flex-1 rounded-r-lg border-0 bg-white px-2 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/10">
                </div>
            </div>
        </div>

        <div class="adm-card space-y-4 p-6">
            <h2 class="font-sans text-base font-semibold">Visuel (affiche)</h2>
            @if ($offer->imageUrl())
                <img src="{{ $offer->imageUrl() }}" alt="" class="w-full rounded-xl border border-ink-100">
                <label class="flex items-center gap-2 text-sm text-ink-600"><input type="checkbox" name="remove_image" value="1" class="h-4 w-4 accent-ink-900"> Retirer l’image</label>
            @endif
            <div>
                <label class="adm-label" for="image">Envoyer une image</label>
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-ink-600 file:mr-3 file:rounded-lg file:border-0 file:bg-ink-900 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white">
                <p class="mt-1 text-xs text-ink-400">JPG, PNG ou WebP, 8 Mo max. Convertie automatiquement en WebP.</p>
            </div>
            <div>
                <label class="adm-label" for="image_url">… ou coller un lien https://</label>
                <input id="image_url" name="image_url" type="url" value="{{ old('image_url') }}" class="adm-input" placeholder="https://">
            </div>
        </div>

        <div class="flex gap-3">
            <button class="adm-btn-primary flex-1 !py-2.5"><x-icon name="check" size="16" /> {{ $isNew ? 'Créer l’offre' : 'Enregistrer' }}</button>
        </div>
    </div>
</form>

@unless ($isNew)
    <div class="mt-6 flex flex-wrap justify-end gap-3">
        <form method="POST" action="{{ route('admin.offers.duplicate', $offer->id) }}">
            @csrf
            <button class="adm-btn-ghost"><x-icon name="copy" size="16" /> Dupliquer</button>
        </form>
        <form method="POST" action="{{ route('admin.offers.destroy', $offer->id) }}" onsubmit="return confirm('Supprimer définitivement cette offre ?')">
            @csrf @method('DELETE')
            <button class="adm-btn-danger"><x-icon name="trash" size="16" /> Supprimer</button>
        </form>
    </div>
@endunless
@endsection
