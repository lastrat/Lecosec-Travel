@props(['light' => false, 'size' => 'md'])
@php
    // Logo image (modifiable dans l'administration > Images). Sans image : nom de l'entreprise en texte,
    // 1er mot en couleur principale et le reste en couleur d'accent.
    $logo = Site::image('logo');
    $name = trim((string) config('travel.name', 'LECOSEC TRAVEL’S')) ?: 'LECOSEC TRAVEL’S';
    $height = $size === 'lg' ? 'h-16' : 'h-11 md:h-12';
    if (str_contains($name, ' ')) {
        [$first, $rest] = [\Illuminate\Support\Str::before($name, ' '), ' ' . \Illuminate\Support\Str::after($name, ' ')];
    } else {
        [$first, $rest] = [mb_substr($name, 0, 1), mb_substr($name, 1)];
    }
@endphp
@if ($logo)
    {{-- Sur fond sombre, le logo est posé sur une pastille blanche pour rester lisible --}}
    <span @class(['inline-flex items-center', 'rounded-2xl bg-white px-3 py-2' => $light])>
        <img src="{{ $logo }}" alt="{{ $name }}" class="{{ $height }} w-auto" width="600" height="249" decoding="async">
    </span>
@else
    <span class="whitespace-nowrap font-display text-[1.35rem] font-extrabold leading-none tracking-tight {{ $light ? 'text-white' : 'text-ink-900' }}">{{ $first }}<span class="text-accent">{{ $rest }}</span></span>
@endif
