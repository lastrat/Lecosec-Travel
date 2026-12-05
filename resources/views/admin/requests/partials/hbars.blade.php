{{--
    Barres horizontales (une seule teinte : la longueur porte la valeur).
    $rows : [label, count, share, url?, sub?, icon?, pill?] ; $base : paramètres de la liste filtrée.
--}}
@php $max = max(1, collect($rows)->max('count')); @endphp
@if (collect($rows)->sum('count') === 0)
    <p class="py-6 text-center text-sm text-ink-400">{{ $empty ?? 'Aucune donnée sur cette période.' }}</p>
@else
    <ul class="space-y-3">
        @foreach ($rows as $row)
            @php
                $href = isset($row['url']) ? route('admin.demandes', array_filter(($base ?? []) + $row['url'], fn ($v) => $v !== null)) : null;
            @endphp
            <li>
                <{!! $href ? 'a href="' . e($href) . '"' : 'div' !!} class="group block {{ $href ? 'rounded-lg -mx-2 px-2 py-1 hover:bg-ink-50' : '' }}"
                    title="{{ $row['label'] }} : {{ $row['count'] }} demande(s), {{ round($row['share']) }} %">
                    <div class="flex items-baseline justify-between gap-3 text-sm">
                        <span class="flex min-w-0 items-center gap-2">
                            @if (!empty($row['icon']))<x-icon :name="$row['icon']" size="15" class="shrink-0 text-ink-400" />@endif
                            @if (!empty($row['pill']))
                                <span class="adm-pill {{ $row['pill'] }}">{{ $row['label'] }}</span>
                            @else
                                <span class="truncate text-ink-800">{{ $row['label'] }}</span>
                            @endif
                            @if (!empty($row['sub']) && $row['sub'] !== $row['label'])<span class="hidden truncate text-xs text-ink-400 sm:inline">{{ $row['sub'] }}</span>@endif
                        </span>
                        <span class="shrink-0 tabular-nums text-ink-900"><span class="font-semibold">{{ $row['count'] }}</span> <span class="text-xs text-ink-400">· {{ round($row['share']) }} %</span></span>
                    </div>
                    <div class="mt-1.5 h-2 rounded-full bg-ink-100">
                        <div class="h-2 rounded-full {{ $color ?? 'bg-ink-800' }} transition-all group-hover:brightness-110" style="width: {{ $row['count'] > 0 ? max(2, $row['count'] / $max * 100) : 0 }}%"></div>
                    </div>
                </{!! $href ? 'a' : 'div' !!}>
            </li>
        @endforeach
    </ul>
@endif
