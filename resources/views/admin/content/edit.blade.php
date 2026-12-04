@extends('admin.layout')

@section('title', $group['title'])
@section('breadcrumb')
    <a href="{{ route('admin.content') }}" class="hover:text-ink-900">Textes du site</a> / {{ $group['title'] }}
@endsection

@section('actions')
    <select class="adm-input hidden w-auto md:block" onchange="window.location = this.value" aria-label="Changer de rubrique">
        @foreach ($groups as $slug => $g)
            <option value="{{ route('admin.content.edit', $slug) }}" @selected($slug === $group['slug'])>{{ $g[0] }}</option>
        @endforeach
    </select>
@endsection

@section('content')
    @php $total = collect($sections)->sum(fn ($s) => count($s['fields'])); @endphp

    <div x-data="{
            q: '',
            dirty: 0,
            has(el) {
                if (!this.q) return true;
                const t = this.q.toLowerCase();
                return el.dataset.search ? el.dataset.search.includes(t) : [...el.querySelectorAll('[data-search]')].some(f => f.dataset.search.includes(t));
            },
            touch(el) { el.dataset.dirty = 1; this.dirty = this.$root.querySelectorAll('[data-dirty]').length; },
         }"
         @beforeunload.window="if (dirty) { $event.preventDefault(); $event.returnValue = ''; }">

        <div class="mb-5 grid gap-3 md:grid-cols-[1fr_auto] md:items-center">
            <div class="relative">
                <x-icon name="search" size="16" class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-400" />
                <input type="search" x-model.debounce.200ms="q" placeholder="Rechercher un texte dans cette rubrique (ex. « visa », « bienvenue »)…" class="adm-input py-2.5 pl-9">
            </div>
            <p class="text-xs text-ink-400">{{ $total }} textes · <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-accent"></span> personnalisé</span></p>
        </div>

        <div class="mb-6 flex items-start gap-3 rounded-xl border border-ink-100 bg-white px-4 py-3 text-sm text-ink-600">
            <x-icon name="info" size="18" class="mt-px shrink-0 text-ink-400" />
            <p>Modifiez directement le texte puis cliquez sur <strong class="text-ink-900">Enregistrer</strong>. Un champ <strong class="text-ink-900">vidé</strong> reprend automatiquement le texte d’origine. Les mots qui commencent par « : » (ex. <code class="rounded bg-ink-50 px-1">:name</code>) sont remplacés automatiquement : gardez-les tels quels.</p>
        </div>

        <form method="POST" action="{{ route('admin.content.update', $group['slug']) }}" id="content-form">
            @csrf
            <div class="grid gap-6 lg:grid-cols-[14rem_1fr]">
                {{-- Sommaire --}}
                <nav class="hidden lg:block">
                    <div class="sticky top-24 max-h-[calc(100vh-8rem)] overflow-y-auto pr-2">
                        <p class="mb-2 text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-400">Sommaire</p>
                        <ul class="space-y-0.5 text-sm">
                            @foreach ($sections as $i => $section)
                                <li x-show="has($refs.s{{ $i }})">
                                    <a href="#bloc-{{ $i }}" class="flex items-center justify-between gap-2 rounded-lg px-2.5 py-1.5 text-ink-600 hover:bg-white hover:text-ink-900">
                                        <span class="truncate">{{ $section['heading'] }}</span>
                                        @if (collect($section['fields'])->contains(fn ($f) => in_array(true, $f['modified'])))
                                            <span class="h-1.5 w-1.5 shrink-0 rounded-full bg-accent"></span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </nav>

                <div class="min-w-0 space-y-6">
                    @foreach ($sections as $i => $section)
                        <section id="bloc-{{ $i }}" x-ref="s{{ $i }}" x-show="has($el)" class="adm-card scroll-mt-24 overflow-hidden">
                            <div class="border-b border-ink-100 bg-ink-50/50 px-5 py-3">
                                <h3 class="font-sans text-sm font-semibold text-ink-900">{{ $section['heading'] }}</h3>
                            </div>
                            <div class="divide-y divide-ink-50">
                                @foreach ($section['fields'] as $field)
                                    @php
                                        $search = mb_strtolower($field['label'] . ' ' . $field['value']['fr'] . ' ' . $field['value']['en']);
                                        $isLong = $field['long'];
                                    @endphp
                                    <div class="px-5 py-4" data-search="{{ $search }}" x-show="has($el)">
                                        <p class="mb-2 text-sm font-medium text-ink-800">{{ $field['label'] }}</p>
                                        <div class="grid gap-3 md:grid-cols-2">
                                            @foreach (['fr' => 'Français', 'en' => 'English'] as $loc => $locName)
                                                @php
                                                    $val = $field['value'][$loc];
                                                    $rows = $isLong ? min(12, max(3, (int) ceil(mb_strlen($val) / 60) + substr_count($val, "\n"))) : 1;
                                                @endphp
                                                <div x-data="{ mod: @js($field['modified'][$loc]) }">
                                                    <div class="mb-1 flex items-center justify-between">
                                                        <span class="flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-ink-400">
                                                            {{ strtoupper($loc) }}
                                                            <span x-show="mod" @unless ($field['modified'][$loc]) style="display: none" @endunless class="adm-pill bg-accent-soft px-1.5 py-0 text-[10px] normal-case tracking-normal text-accent-dark">personnalisé</span>
                                                        </span>
                                                        <button type="button" x-show="mod" @unless ($field['modified'][$loc]) style="display: none" @endunless class="text-[11px] text-ink-400 hover:text-accent"
                                                                @click="const t = $el.closest('[x-data]').querySelector('textarea, input'); t.value = t.dataset.default; mod = false; touch(t)">
                                                            ↺ Texte d’origine
                                                        </button>
                                                    </div>
                                                    @if ($isLong)
                                                        <textarea name="texts[{{ $field['key'] }}][{{ $loc }}]" rows="{{ $rows }}" lang="{{ $loc }}"
                                                                  data-default="{{ $field['default'][$loc] }}" @input="touch($el)"
                                                                  class="adm-input resize-y leading-relaxed {{ $field['modified'][$loc] ? 'border-accent/40 bg-accent-soft/20' : '' }}" :class="{ 'border-accent/40 bg-accent-soft/20': mod }">{{ $val }}</textarea>
                                                    @else
                                                        <input type="text" name="texts[{{ $field['key'] }}][{{ $loc }}]" value="{{ $val }}" lang="{{ $loc }}"
                                                               data-default="{{ $field['default'][$loc] }}" @input="touch($el)"
                                                               class="adm-input {{ $field['modified'][$loc] ? 'border-accent/40 bg-accent-soft/20' : '' }}" :class="{ 'border-accent/40 bg-accent-soft/20': mod }">
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endforeach

                    <p x-show="q && ![...$root.querySelectorAll('section')].some(s => has(s))" x-cloak class="adm-card px-6 py-12 text-center text-sm text-ink-400">Aucun texte ne contient « <span x-text="q"></span> » dans cette rubrique.</p>
                </div>
            </div>

            {{-- Barre d'enregistrement --}}
            <div class="sticky bottom-4 z-10 mt-8">
                <div class="mx-auto flex max-w-3xl items-center gap-4 rounded-2xl bg-ink-950 px-5 py-3 text-white shadow-soft-lg">
                    <p class="flex-1 text-sm">
                        <span x-show="!dirty" class="text-ink-300">Aucune modification en cours.</span>
                        <span x-show="dirty" x-cloak><span class="font-semibold" x-text="dirty"></span> champ(s) modifié(s), pensez à enregistrer.</span>
                    </p>
                    <button type="submit" @click="dirty = 0" class="adm-btn bg-accent px-5 text-white hover:bg-accentHover"><x-icon name="check" size="16" /> Enregistrer</button>
                </div>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.content.reset', $group['slug']) }}" class="mt-10 text-center"
              onsubmit="return confirm('Remettre TOUS les textes de « {{ $group['title'] }} » à leur version d’origine ?')">
            @csrf
            <button class="text-xs text-ink-400 underline-offset-4 hover:text-red-600 hover:underline">Rétablir toute la rubrique « {{ $group['title'] }} » d’origine</button>
        </form>
    </div>
@endsection
