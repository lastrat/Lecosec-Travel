{{-- Avertissement (aucune garantie, pas de conseil juridique…) --}}
<aside {{ $attributes->merge(['class' => 'flex gap-4 rounded-2xl border border-line bg-white p-5 md:p-6']) }}>
    <x-icon name="info" :size="20" class="mt-0.5 shrink-0 text-accent" />
    <div class="text-sm leading-relaxed text-ink-600">
        <p class="mb-1 font-semibold text-ink-900">{{ __('ui.labels.important') }}</p>
        {{ $slot }}
    </div>
</aside>
