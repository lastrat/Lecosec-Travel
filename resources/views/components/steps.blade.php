@props(['steps' => [], 'dark' => false])
{{-- Étapes numérotées sur une ligne (frise) --}}
<ol {{ $attributes->merge(['class' => 'grid gap-px overflow-hidden rounded-3xl border sm:grid-cols-2 lg:grid-cols-4 ' . ($dark ? 'border-white/10 bg-white/10' : 'border-line bg-line')]) }}>
    @foreach ($steps as $step)
        <li @class(['p-7 md:p-8', 'bg-ink-900' => $dark, 'bg-white' => !$dark])>
            <span @class(['font-display text-4xl', 'text-accent' => true])>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
            <h3 @class(['mt-6 font-sans text-base font-semibold', 'text-white' => $dark, 'text-ink-900' => !$dark])>{{ $step['title'] }}</h3>
            <p @class(['mt-2 text-sm leading-relaxed', 'text-ink-300' => $dark, 'text-ink-500' => !$dark])>{{ $step['text'] }}</p>
        </li>
    @endforeach
</ol>
