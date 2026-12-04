@extends('admin.layout')

@section('title', 'Identité & couleurs')

@section('actions')
    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="adm-btn-ghost"><x-icon name="eye" size="16" /> <span class="hidden sm:inline">Voir le site</span></a>
@endsection

@section('content')
    @php
        $fields = [
            'primary' => ['Couleur principale', 'Titres, textes, boutons principaux, menu, pied de page. Choisissez une couleur foncée.'],
            'accent' => ['Couleur d’accent', 'Touches de couleur : liens, mots mis en avant, boutons d’action.'],
            'background' => ['Couleur de fond', 'Fond des pages. Choisissez une couleur très claire.'],
        ];
    @endphp

    <form method="POST" action="{{ route('admin.branding.update') }}"
          x-data="branding(@js(['name' => old('name', $name), 'primary' => old('primary', $colors['primary']), 'accent' => old('accent', $colors['accent']), 'background' => old('background', $colors['background'])]))"
          class="grid gap-6 xl:grid-cols-[1fr_1.1fr]">
        @csrf

        <div class="space-y-6">
            {{-- Nom --}}
            <div class="adm-card p-6">
                <h2 class="font-sans text-base font-semibold">Nom de l’entreprise</h2>
                <p class="mt-1 text-xs text-ink-400">Affiché dans le logo, l’onglet du navigateur, le pied de page, et remplacé automatiquement dans tous les textes du site où figure « {{ $defaultName }} ».</p>
                <input name="name" x-model="name" maxlength="40" required class="adm-input mt-4 py-2.5 text-base" placeholder="{{ $defaultName }}">
                <p class="mt-2 text-xs text-ink-400">Astuce : avec un espace (ex. « Global Voyages »), le 2<sup>e</sup> mot s’affiche en couleur d’accent ; sinon, tout sauf la première lettre.</p>
            </div>

            {{-- Palettes --}}
            <div class="adm-card p-6">
                <h2 class="font-sans text-base font-semibold">Palettes prêtes à l’emploi</h2>
                <p class="mt-1 text-xs text-ink-400">Un clic pour essayer, puis ajustez si besoin. Rien n’est publié avant « Enregistrer ».</p>
                <div class="mt-4 grid gap-2 sm:grid-cols-2">
                    @foreach ($presets as $label => [$p, $a, $b])
                        <button type="button" @click="set(@js($p), @js($a), @js($b))"
                                :class="primary === @js($p) && accent === @js($a) && background === @js($b) ? 'border-ink-900 ring-1 ring-ink-900' : 'border-ink-100 hover:border-ink-300'"
                                class="flex items-center gap-3 rounded-xl border px-3 py-2.5 text-left text-sm transition">
                            <span class="flex shrink-0 overflow-hidden rounded-md border border-black/5">
                                <span class="h-7 w-5" style="background: {{ $p }}"></span>
                                <span class="h-7 w-5" style="background: {{ $a }}"></span>
                                <span class="h-7 w-5" style="background: {{ $b }}"></span>
                            </span>
                            <span class="text-ink-700">{{ $label }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Couleurs --}}
            <div class="adm-card p-6">
                <h2 class="font-sans text-base font-semibold">Couleurs sur mesure</h2>
                <p class="mt-1 text-xs text-ink-400">Toutes les nuances (survols, fonds clairs, bordures…) sont calculées automatiquement à partir de ces trois couleurs.</p>
                <div class="mt-5 space-y-5">
                    @foreach ($fields as $key => [$label, $hint])
                        <div class="flex items-start gap-4">
                            <label class="relative h-12 w-12 shrink-0 cursor-pointer overflow-hidden rounded-xl border border-ink-200 shadow-sm" :style="'background:' + {{ $key }}">
                                <input type="color" x-model="{{ $key }}" class="absolute inset-0 h-full w-full cursor-pointer opacity-0" aria-label="{{ $label }}">
                            </label>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-sm font-medium text-ink-800">{{ $label }}</p>
                                    <button type="button" x-show="{{ $key }} !== @js($defaults[$key])" @click="{{ $key }} = @js($defaults[$key])" class="text-[11px] text-ink-400 hover:text-accent">↺ origine</button>
                                </div>
                                <p class="text-xs text-ink-400">{{ $hint }}</p>
                                <input name="{{ $key }}" x-model.lazy="{{ $key }}" @change="{{ $key }} = normalize($event.target.value, @js($defaults[$key]))"
                                       class="adm-input mt-2 w-32 font-mono text-xs uppercase" maxlength="7" pattern="#[0-9a-fA-F]{6}">
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Lisibilité --}}
                <div class="mt-6 space-y-2" x-show="warnings.length" x-cloak>
                    <template x-for="w in warnings" :key="w">
                        <p class="flex items-start gap-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-900">
                            <x-icon name="alert" size="14" class="mt-px shrink-0" /> <span x-text="w"></span>
                        </p>
                    </template>
                </div>
                <p x-show="!warnings.length" class="mt-6 flex items-center gap-2 text-xs text-emerald-700">
                    <x-icon name="check-circle" size="14" /> Bonne lisibilité : les contrastes sont suffisants.
                </p>
            </div>
        </div>

        {{-- Aperçu --}}
        <div>
            <div class="sticky top-24 space-y-4">
                <p class="text-[10px] font-semibold uppercase tracking-[0.18em] text-ink-400">Aperçu en direct</p>
                <div class="overflow-hidden rounded-2xl border border-ink-100 shadow-soft-lg" :style="'background:' + background">
                    {{-- En-tête --}}
                    <div class="flex items-center justify-between px-6 py-4" :style="'border-bottom: 1px solid ' + shade(background, '#000000', .09)">
                        <span class="inline-flex items-center gap-2">
                            <span class="flex h-8 w-8 items-center justify-center rounded-full text-white" :style="'background:' + primary"><x-icon name="plane" size="15" /></span>
                            <span class="font-display text-xl leading-none" :style="'color:' + primary"><span x-text="logo()[0]"></span><span :style="'color:' + accent" x-text="logo()[1]"></span></span>
                        </span>
                        <span class="hidden gap-5 text-xs sm:flex" :style="'color:' + shade('#ffffff', primary, .8)"><span>Destinations</span><span>Services</span><span>Contact</span></span>
                    </div>
                    {{-- Bandeau --}}
                    <div class="px-6 py-10" :style="'background:' + primary">
                        <p class="text-[10px] font-semibold uppercase tracking-[0.16em]" :style="'color:' + accent">— Immigration · Voyage · TCF</p>
                        <p class="mt-3 max-w-sm font-display text-3xl leading-tight text-white">Votre projet au Canada, préparé avec méthode.</p>
                        <div class="mt-6 flex flex-wrap gap-2">
                            <span class="rounded-full px-5 py-2.5 text-xs font-medium text-white" :style="'background:' + accent">Demander un accompagnement</span>
                            <span class="rounded-full border border-white/30 px-5 py-2.5 text-xs font-medium text-white">Nos services</span>
                        </div>
                    </div>
                    {{-- Contenu --}}
                    <div class="grid gap-4 p-6 sm:grid-cols-2">
                        <template x-for="t in ['Visa touristique', 'Préparation TCF']" :key="t">
                            <div class="rounded-xl bg-white p-4" :style="'border: 1px solid ' + shade(background, '#000000', .09)">
                                <span class="flex h-8 w-8 items-center justify-center rounded-lg" :style="'background:' + shade('#ffffff', accent, .11) + ';color:' + accent"><x-icon name="check" size="15" /></span>
                                <p class="mt-3 font-display text-lg" :style="'color:' + primary" x-text="t"></p>
                                <p class="mt-1 text-xs" :style="'color:' + shade('#ffffff', primary, .8)">Un accompagnement clair, étape par étape.</p>
                                <p class="mt-3 text-xs font-medium" :style="'color:' + accent">En savoir plus →</p>
                            </div>
                        </template>
                    </div>
                    <div class="px-6 py-4 text-[11px] text-white/60" :style="'background:' + primary">© {{ date('Y') }} <span x-text="name"></span></div>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button class="adm-btn-primary px-5 py-2.5"><x-icon name="check" size="16" /> Enregistrer et publier</button>
                    <p class="text-xs text-ink-400">Le site et cette administration adoptent immédiatement la nouvelle charte.</p>
                </div>
            </div>
        </div>
    </form>

    <form method="POST" action="{{ route('admin.branding.reset') }}" class="mt-10 text-center" onsubmit="return confirm('Rétablir le nom et les couleurs d’origine ?')">
        @csrf
        <button class="text-xs text-ink-400 underline-offset-4 hover:text-red-600 hover:underline">Rétablir le nom « {{ $defaultName }} » et les couleurs d’origine</button>
    </form>
@endsection

@push('scripts')
<script>
    function branding(initial) {
        const ch = (h) => [1, 3, 5].map((i) => parseInt(h.slice(i, i + 2), 16));
        const lum = (h) => {
            const [r, g, b] = ch(h).map((v) => { v /= 255; return v <= 0.03928 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4; });
            return 0.2126 * r + 0.7152 * g + 0.0722 * b;
        };
        const contrast = (a, b) => { const [x, y] = [lum(a), lum(b)].sort((m, n) => n - m); return (x + 0.05) / (y + 0.05); };

        return {
            ...initial,
            set(p, a, b) { this.primary = p; this.accent = a; this.background = b; },
            normalize(v, fallback) {
                v = (v || '').trim();
                if (!v.startsWith('#')) v = '#' + v;
                return /^#[0-9a-fA-F]{6}$/.test(v) ? v.toLowerCase() : fallback;
            },
            shade(a, b, amount) {
                const [x, y] = [ch(a), ch(b)];
                return '#' + x.map((v, i) => Math.round(v + (y[i] - v) * amount).toString(16).padStart(2, '0')).join('');
            },
            logo() {
                const n = (this.name || '').trim() || 'LECOSEC TRAVEL’S';
                const i = n.indexOf(' ');
                return i > 0 ? [n.slice(0, i), n.slice(i)] : [n.slice(0, 1), n.slice(1)];
            },
            get warnings() {
                const w = [];
                if (contrast(this.primary, this.background) < 7) w.push('La couleur principale est peu contrastée avec le fond : les textes seront difficiles à lire. Choisissez une couleur principale plus foncée.');
                if (contrast(this.primary, '#ffffff') < 4.5) w.push('Le texte blanc sur la couleur principale (menu, bandeaux, pied de page) manque de contraste.');
                if (contrast(this.accent, '#ffffff') < 3) w.push('La couleur d’accent est trop claire pour des boutons à texte blanc. Choisissez une teinte plus soutenue.');
                if (lum(this.background) < 0.75) w.push('Le fond est assez sombre : le site est conçu pour un fond très clair.');
                return w;
            },
        };
    }
</script>
@endpush
