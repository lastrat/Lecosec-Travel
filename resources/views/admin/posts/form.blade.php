@extends('admin.layout')

@php
    $isNew = !$post->exists;
    $val = fn (string $locale, string $field) => old("content.$locale.$field", $post->content[$locale][$field] ?? '');
    $status = $isNew ? null : $post->status();
@endphp

@section('title', $isNew ? 'Nouvel article' : 'Modifier l’article')

@section('actions')
    <a href="{{ route('admin.posts') }}" class="adm-btn-ghost"><x-icon name="arrow-left" size="16" /> <span class="hidden sm:inline">Tous les articles</span></a>
    @unless ($isNew)
        <a href="{{ route('blog.show', $post) }}" target="_blank" rel="noopener" class="adm-btn-ghost"><x-icon name="eye" size="16" />
            <span class="hidden sm:inline">{{ $status === 'online' ? 'Voir sur le site' : 'Aperçu' }}</span></a>
    @endunless
@endsection

@section('content')
<form method="POST" action="{{ $isNew ? route('admin.posts.store') : route('admin.posts.update', $post->id) }}" enctype="multipart/form-data"
      x-data="{ lang: 'fr' }" class="grid gap-6 xl:grid-cols-3">
    @csrf
    @unless ($isNew) @method('PUT') @endunless

    {{-- Textes bilingues --}}
    <div class="adm-card p-6 xl:col-span-2">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-sans text-base font-semibold">Texte de l’article</h2>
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
                @foreach (\App\Models\Post::FIELDS as $field => [$label, $type])
                    @php $id = "f-$locale-$field"; $name = "content[$locale][$field]"; $errKey = "content.$locale.$field"; @endphp
                    <div class="{{ in_array($field, ['category', 'source_label'], true) ? '' : 'sm:col-span-2' }}">
                        <label class="adm-label" for="{{ $id }}">{{ $label }}
                            @if ($locale === 'fr' && in_array($field, ['title', 'body'], true))<span class="text-accent">*</span>@endif
                        </label>

                        @if ($type === 'text')
                            <input id="{{ $id }}" name="{{ $name }}" type="text" maxlength="255" value="{{ $val($locale, $field) }}" class="adm-input @error($errKey) border-red-400 @enderror">
                        @elseif ($type === 'body')
                            {{-- Barre d'outils : insère la syntaxe simple à la position du curseur --}}
                            <div x-data="{
                                    wrap(before, after = '', placeholder = '') {
                                        const t = this.$refs.ta, s = t.selectionStart, e = t.selectionEnd;
                                        const sel = t.value.slice(s, e) || placeholder;
                                        t.setRangeText(before + sel + after, s, e, 'select');
                                        t.focus();
                                    },
                                    line(prefix, placeholder) {
                                        const t = this.$refs.ta, s = t.selectionStart;
                                        const start = t.value.lastIndexOf(String.fromCharCode(10), s - 1) + 1;
                                        let end = t.value.indexOf(String.fromCharCode(10), s); if (end === -1) end = t.value.length;
                                        const current = t.value.slice(start, end).replace(/^(#{2,3}|[-*•])\s+/, '');
                                        t.setRangeText(prefix + (current || placeholder), start, end, 'end');
                                        t.focus();
                                    }
                                 }">
                                <div class="flex flex-wrap gap-1 rounded-t-lg border border-b-0 border-ink-200 bg-ink-50 p-1.5">
                                    <button type="button" @click="line('## ', 'Intertitre')" class="rounded-md px-2.5 py-1 text-xs font-semibold text-ink-700 hover:bg-white">Intertitre</button>
                                    <button type="button" @click="line('### ', 'Sous-titre')" class="rounded-md px-2.5 py-1 text-xs font-medium text-ink-700 hover:bg-white">Sous-titre</button>
                                    <button type="button" @click="line('- ', 'Élément de liste')" class="rounded-md px-2.5 py-1 text-xs font-medium text-ink-700 hover:bg-white">• Liste</button>
                                    <button type="button" @click="wrap('**', '**', 'texte important')" class="rounded-md px-2.5 py-1 text-xs font-bold text-ink-700 hover:bg-white">Gras</button>
                                    <button type="button" @click="wrap('[', '](https://)', 'texte du lien')" class="rounded-md px-2.5 py-1 text-xs font-medium text-ink-700 underline hover:bg-white">Lien</button>
                                </div>
                                <textarea x-ref="ta" id="{{ $id }}" name="{{ $name }}" rows="22" class="adm-input !rounded-t-none font-mono !text-[13px] leading-relaxed @error($errKey) border-red-400 @enderror">{{ $val($locale, $field) }}</textarea>
                            </div>
                            <details class="mt-2 text-xs text-ink-500">
                                <summary class="cursor-pointer font-medium text-ink-600">Comment mettre en forme ?</summary>
                                <div class="mt-2 grid gap-1 rounded-lg bg-ink-50 p-3 font-mono">
                                    <span><b>## Mon intertitre</b> → grand titre de partie</span>
                                    <span><b>### Mon sous-titre</b> → petit titre</span>
                                    <span><b>- un élément</b> → liste à puces (une ligne par élément)</span>
                                    <span><b>**mot**</b> → texte en gras</span>
                                    <span><b>[texte](https://site.com)</b> → lien</span>
                                    <span>Une ligne vide → nouveau paragraphe</span>
                                </div>
                            </details>
                        @else
                            <textarea id="{{ $id }}" name="{{ $name }}" rows="3" class="adm-input @error($errKey) border-red-400 @enderror">{{ $val($locale, $field) }}</textarea>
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
                <input type="checkbox" name="published" value="1" @checked(old('published', $post->published)) class="h-4 w-4 accent-ink-900">
                <span><span class="font-medium text-ink-900">Publié</span><span class="block text-xs text-ink-500">Décochez pour garder l’article en brouillon.</span></span>
            </label>
            <div>
                <label class="adm-label" for="published_at">Date de publication <span class="text-accent">*</span></label>
                <input id="published_at" name="published_at" type="date" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d')) }}" class="adm-input @error('published_at') border-red-400 @enderror">
                <p class="mt-1 text-xs text-ink-400">Une date future programme l’article : il apparaîtra automatiquement ce jour-là.</p>
                @error('published_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="adm-label" for="service">Service lié</label>
                <select id="service" name="service" class="adm-input">
                    <option value="">— Aucun —</option>
                    @foreach ($services as $key => $label)
                        <option value="{{ $key }}" @selected(old('service', $post->service) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                <p class="mt-1 text-xs text-ink-400">L’article apparaît sur la page de ce service, avec un bouton « Prendre rendez-vous ».</p>
            </div>
            <div>
                <label class="adm-label" for="source_url">Lien de la source officielle</label>
                <input id="source_url" name="source_url" type="url" value="{{ old('source_url', $post->source_url) }}" class="adm-input @error('source_url') border-red-400 @enderror" placeholder="https://www.canada.ca/…">
                @error('source_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="adm-label" for="slug">Adresse de la page</label>
                <div class="flex items-center rounded-lg border border-ink-200 bg-ink-50 text-sm">
                    <span class="pl-3 text-ink-400">/conseils/</span>
                    <input id="slug" name="slug" type="text" value="{{ old('slug', $post->slug) }}" placeholder="automatique" class="min-w-0 flex-1 rounded-r-lg border-0 bg-white px-2 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-ink-900/10">
                </div>
                @error('slug') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                @unless ($isNew)
                    <p class="mt-1 text-xs text-ink-400">Changer l’adresse d’un article déjà partagé casse les anciens liens.</p>
                @endunless
            </div>
        </div>

        <div class="adm-card space-y-4 p-6">
            <h2 class="font-sans text-base font-semibold">Image de couverture</h2>
            @if ($post->imageUrl())
                <img src="{{ $post->imageUrl() }}" alt="" class="aspect-[16/10] w-full rounded-xl border border-ink-100 object-cover">
                <label class="flex items-center gap-2 text-sm text-ink-600"><input type="checkbox" name="remove_image" value="1" class="h-4 w-4 accent-ink-900"> Retirer l’image</label>
            @endif
            <div>
                <label class="adm-label" for="image">Envoyer une image</label>
                <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm text-ink-600 file:mr-3 file:rounded-lg file:border-0 file:bg-ink-900 file:px-3 file:py-2 file:text-sm file:font-medium file:text-white">
                <p class="mt-1 text-xs text-ink-400">JPG, PNG ou WebP, 8 Mo max. Format paysage conseillé. Convertie en WebP.</p>
                @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="adm-label" for="image_url">… ou coller un lien https://</label>
                <input id="image_url" name="image_url" type="url" value="{{ old('image_url') }}" class="adm-input" placeholder="https://">
                @error('image_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <button class="adm-btn-primary w-full !py-2.5"><x-icon name="check" size="16" /> {{ $isNew ? 'Créer l’article' : 'Enregistrer' }}</button>
    </div>
</form>

@unless ($isNew)
    <div class="mt-6 flex flex-wrap justify-end gap-3">
        <form method="POST" action="{{ route('admin.posts.duplicate', $post->id) }}">
            @csrf
            <button class="adm-btn-ghost"><x-icon name="copy" size="16" /> Dupliquer</button>
        </form>
        <form method="POST" action="{{ route('admin.posts.destroy', $post->id) }}" onsubmit="return confirm('Supprimer définitivement cet article ?')">
            @csrf @method('DELETE')
            <button class="adm-btn-danger"><x-icon name="trash" size="16" /> Supprimer</button>
        </form>
    </div>
@endunless
@endsection
