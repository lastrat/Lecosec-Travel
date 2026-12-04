@extends('admin.layout')

@section('title', 'Images du site')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl">Changez les photos en un clic</h2>
        <p class="mt-1 max-w-2xl text-sm text-ink-500">Cliquez sur <strong class="text-ink-800">Remplacer</strong>, choisissez une photo depuis votre ordinateur ou votre téléphone : elle est automatiquement redimensionnée et optimisée pour que le site reste rapide. Formats acceptés : JPG, PNG, WebP (8 Mo max). Privilégiez des photos horizontales, nettes, et dont vous avez les droits.</p>
    </div>

    <div class="space-y-10">
        @foreach ($images as $category => $items)
            <section>
                <h3 class="mb-4 flex items-center gap-2 font-sans text-sm font-semibold uppercase tracking-wider text-ink-500">{{ $category }} <span class="rounded-full bg-ink-100 px-2 text-xs font-medium normal-case tracking-normal text-ink-600">{{ count($items) }}</span></h3>
                <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                    @foreach ($items as $img)
                        <div class="adm-card overflow-hidden" x-data="{ open: false, mode: 'file', preview: null, name: '' }">
                            <div class="relative aspect-[16/10] bg-ink-100">
                                <img src="{{ $img['url'] }}" :src="preview || @js($img['url'])" alt=""" loading="lazy" class="h-full w-full object-cover">
                                @if ($img['modified'])
                                    <span class="adm-pill absolute left-3 top-3 bg-white/90 text-accent-dark shadow-sm backdrop-blur"><span class="h-1.5 w-1.5 rounded-full bg-accent"></span> Personnalisée</span>
                                @endif
                                <span x-show="preview" x-cloak class="adm-pill absolute right-3 top-3 bg-ink-900/85 text-white">Aperçu</span>
                            </div>
                            <div class="p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-sm font-medium text-ink-900">{{ $img['label'] }}</p>
                                    <button type="button" @click="open = !open" class="adm-btn-ghost shrink-0 px-2.5 py-1.5 text-xs" x-text="open ? 'Annuler' : 'Remplacer'">Remplacer</button>
                                </div>

                                <form x-show="open" x-cloak x-transition method="POST" action="{{ route('admin.media.update') }}" enctype="multipart/form-data" class="mt-4 space-y-3">
                                    @csrf
                                    <input type="hidden" name="key" value="{{ $img['key'] }}">
                                    <div class="inline-flex rounded-lg bg-ink-50 p-1 text-xs font-medium">
                                        <button type="button" @click="mode = 'file'" :class="mode === 'file' ? 'bg-white text-ink-900 shadow-sm' : 'text-ink-500'" class="rounded-md px-3 py-1">Depuis l’appareil</button>
                                        <button type="button" @click="mode = 'url'" :class="mode === 'url' ? 'bg-white text-ink-900 shadow-sm' : 'text-ink-500'" class="rounded-md px-3 py-1">Lien internet</button>
                                    </div>
                                    <label x-show="mode === 'file'" class="flex cursor-pointer flex-col items-center justify-center gap-1 rounded-xl border-2 border-dashed border-ink-200 px-4 py-5 text-center text-xs text-ink-500 transition hover:border-ink-400 hover:bg-ink-50/60">
                                        <x-icon name="upload" size="20" class="text-ink-400" />
                                        <span x-text="name || 'Cliquez pour choisir une photo'" class="max-w-full truncate font-medium text-ink-700"></span>
                                        <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="sr-only" :disabled="mode !== 'file'"
                                               @change="const f = $event.target.files[0]; if (f) { name = f.name; preview = URL.createObjectURL(f); }">
                                    </label>
                                    <input x-show="mode === 'url'" type="url" name="url" placeholder="https://…" class="adm-input" :disabled="mode !== 'url'" @input="preview = $event.target.value.startsWith('https://') ? $event.target.value : null">
                                    <button class="adm-btn-primary w-full"><x-icon name="check" size="16" /> Publier cette image</button>
                                </form>

                                @if ($img['modified'])
                                    <form method="POST" action="{{ route('admin.media.reset') }}" class="mt-3" onsubmit="return confirm('Revenir à l’image d’origine ?')">
                                        @csrf
                                        <input type="hidden" name="key" value="{{ $img['key'] }}">
                                        <button class="text-xs text-ink-400 hover:text-accent">↺ Revenir à l’image d’origine</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endforeach
    </div>
@endsection
