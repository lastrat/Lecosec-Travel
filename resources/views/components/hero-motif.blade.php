{{-- Visuel par défaut des en-têtes de page : trajet Douala → Canada & monde, aux couleurs de la charte. --}}
<div aria-hidden="true" class="relative ml-auto aspect-[5/4] w-full max-w-[500px] overflow-hidden rounded-[28px] bg-ink-900 text-white shadow-soft-lg">
    {{-- Trame de points --}}
    <div class="absolute inset-0 opacity-[0.14]" style="background-image: radial-gradient(currentColor 1px, transparent 1px); background-size: 22px 22px;"></div>
    {{-- Halo couleur d'accent --}}
    <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-accent/40 blur-3xl"></div>
    <div class="absolute -bottom-24 -left-10 h-56 w-56 rounded-full bg-white/10 blur-3xl"></div>

    {{-- Trajectoire --}}
    <svg viewBox="0 0 500 400" class="absolute inset-0 h-full w-full" fill="none">
        <path d="M110 250 C 170 120, 320 70, 420 130" stroke="currentColor" stroke-opacity=".55" stroke-width="2" stroke-dasharray="2 10" stroke-linecap="round"/>
        <circle cx="110" cy="250" r="7" class="fill-accent"/>
        <circle cx="110" cy="250" r="16" class="stroke-accent" stroke-opacity=".5" stroke-width="2"/>
        <circle cx="420" cy="130" r="6" fill="currentColor"/>
    </svg>
    <span class="absolute left-[57%] top-[27%] flex h-11 w-11 -translate-x-1/2 -translate-y-1/2 rotate-[12deg] items-center justify-center rounded-full bg-white text-ink-900 shadow-soft">
        <x-icon name="plane" :size="20" />
    </span>

    <div class="absolute bottom-7 left-7 rounded-2xl bg-white/10 px-4 py-3 backdrop-blur">
        <p class="text-[11px] uppercase tracking-[0.18em] text-white/60">{{ __('ui.hero.from_label') }}</p>
        <p class="font-display text-lg font-bold">{{ __('ui.hero.from') }}</p>
    </div>
    <div class="absolute right-7 top-7 text-right">
        <p class="text-[11px] uppercase tracking-[0.18em] text-white/60">{{ __('ui.hero.to_label') }}</p>
        <p class="font-display text-lg font-bold">{{ __('ui.hero.to') }}</p>
    </div>
</div>
