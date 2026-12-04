{{-- Audience des articles : $articles (liste triée), $articleTotals --}}
@php
    $evolution = function (int $now, int $before): array {
        if ($before === 0) {
            return $now > 0 ? ['nouveau', 'text-emerald-600'] : ['—', 'text-ink-400'];
        }
        $pct = (int) round(($now - $before) / $before * 100);

        return [($pct > 0 ? '+' : '') . $pct . ' %', $pct > 0 ? 'text-emerald-600' : ($pct < 0 ? 'text-red-600' : 'text-ink-500')];
    };
    [$evoLabel, $evoClass] = $evolution($articleTotals['d30'], $articleTotals['prev30']);
    $best = $articles->first();
    $maxDay = max(1, max($articleTotals['series']));
    $pills = ['scheduled' => ['Programmé', 'bg-sky-50 text-sky-700'], 'draft' => ['Masqué', 'bg-ink-100 text-ink-600']];
@endphp

<div class="adm-card mt-6 overflow-hidden" x-data="{ all: false }">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 px-6 py-4">
        <h3 class="flex items-center gap-2 font-sans text-base font-semibold"><x-icon name="book-open" size="18" class="text-accent" /> Audience des Conseils & actualités</h3>
        <a href="{{ route('admin.posts') }}" class="text-sm font-medium text-ink-500 hover:text-ink-900">Gérer les articles →</a>
    </div>

    <div class="grid gap-6 border-b border-ink-100 p-6 lg:grid-cols-3">
        <div class="grid grid-cols-3 gap-4 lg:col-span-1 lg:grid-cols-1 lg:gap-3">
            <div>
                <p class="text-xs text-ink-500">Lectures · 30 jours</p>
                <p class="mt-0.5 flex items-baseline gap-2"><span class="font-display text-2xl font-bold text-ink-900">{{ number_format($articleTotals['d30'], 0, ',', ' ') }}</span>
                    <span class="text-xs font-medium {{ $evoClass }}" title="Par rapport aux 30 jours précédents">{{ $evoLabel }}</span></p>
            </div>
            <div>
                <p class="text-xs text-ink-500">Lectures · 7 jours</p>
                <p class="mt-0.5 font-display text-2xl font-bold text-ink-900">{{ number_format($articleTotals['d7'], 0, ',', ' ') }}</p>
            </div>
            <div>
                <p class="text-xs text-ink-500">Depuis le début</p>
                <p class="mt-0.5 font-display text-2xl font-bold text-ink-900">{{ number_format($articleTotals['total'], 0, ',', ' ') }}</p>
            </div>
        </div>
        <div class="lg:col-span-2">
            <div class="flex items-center justify-between text-xs text-ink-500">
                <span>Lectures par jour, tous articles (30 jours)</span>
                @if ($best && $best['d30'] > 0)
                    <span class="truncate pl-3">Le plus lu : <a href="{{ route('admin.posts.edit', $best['post']->id) }}" class="font-medium text-ink-900 hover:text-accent">{{ \Illuminate\Support\Str::limit($best['post']->t('title', 'fr'), 48) }}</a></span>
                @endif
            </div>
            <div class="mt-3 flex h-28 items-end gap-[3px]">
                @foreach ($articleTotals['series'] as $i => $count)
                    @php $day = now()->subDays(\App\Support\PostStats::PERIOD - 1 - $i); @endphp
                    <div class="group relative flex h-full flex-1 items-end">
                        <div class="w-full rounded-t bg-accent/80 transition group-hover:bg-accent" style="height: {{ max($count ? 4 : 1, $count / $maxDay * 100) }}%"></div>
                        <div class="pointer-events-none absolute bottom-full left-1/2 z-10 mb-1 hidden -translate-x-1/2 whitespace-nowrap rounded-md bg-ink-900 px-2 py-1 text-[11px] text-white group-hover:block">
                            {{ $day->locale('fr')->isoFormat('D MMM') }} : {{ $count }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @if ($articles->isEmpty())
        <p class="px-6 py-8 text-center text-sm text-ink-400">Aucun article en ligne pour le moment.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-sm">
                <thead>
                    <tr class="border-b border-ink-100 text-left text-xs text-ink-500">
                        <th class="px-6 py-3 font-medium">Article</th>
                        <th class="px-3 py-3 text-right font-medium">7 j</th>
                        <th class="px-3 py-3 text-right font-medium">30 j</th>
                        <th class="px-3 py-3 text-right font-medium" title="Nombre de visiteurs différents sur 30 jours">Visiteurs 30 j</th>
                        <th class="px-3 py-3 text-right font-medium">Total</th>
                        <th class="px-3 py-3 font-medium">Tendance 30 j</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-50">
                    @foreach ($articles as $i => $a)
                        @php
                            $post = $a['post'];
                            $maxSpark = max(1, max($a['series']));
                            [$e, $eClass] = $evolution($a['d30'], $a['prev30']);
                        @endphp
                        <tr class="hover:bg-ink-50/60" @if ($i >= 8) x-show="all" x-cloak @endif>
                            <td class="max-w-0 px-6 py-3">
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="block truncate font-medium text-ink-900 hover:text-accent">{{ $post->t('title', 'fr') }}</a>
                                <p class="mt-0.5 flex items-center gap-2 truncate text-xs text-ink-400">
                                    @isset($pills[$post->status()]) <span class="adm-pill {{ $pills[$post->status()][1] }}">{{ $pills[$post->status()][0] }}</span> @endisset
                                    {{ $post->t('category', 'fr') }} · {{ $post->published_at->locale('fr')->isoFormat('D MMM YYYY') }}
                                </p>
                            </td>
                            <td class="px-3 py-3 text-right tabular-nums text-ink-600">{{ $a['d7'] }}</td>
                            <td class="px-3 py-3 text-right tabular-nums">
                                <span class="font-semibold text-ink-900">{{ $a['d30'] }}</span>
                                <span class="block text-[11px] {{ $eClass }}">{{ $e }}</span>
                            </td>
                            <td class="px-3 py-3 text-right tabular-nums text-ink-600">{{ $a['unique30'] }}</td>
                            <td class="px-3 py-3 text-right tabular-nums text-ink-600">{{ $a['total'] }}</td>
                            <td class="px-3 py-3">
                                <div class="flex h-8 w-36 items-end gap-px" title="Lectures par jour sur 30 jours">
                                    @foreach ($a['series'] as $c)
                                        <span class="flex-1 rounded-t-sm {{ $c ? 'bg-ink-800' : 'bg-ink-100' }}" style="height: {{ $c ? max(12, $c / $maxSpark * 100) : 6 }}%"></span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-3 text-right">
                                <a href="{{ route('blog.show', $post) }}" target="_blank" rel="noopener" class="inline-flex text-ink-400 hover:text-ink-900" title="Voir l’article"><x-icon name="external-link" size="15" /></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @if ($articles->count() > 8)
            <button type="button" @click="all = !all" class="w-full border-t border-ink-100 px-6 py-3 text-sm font-medium text-ink-500 hover:bg-ink-50 hover:text-ink-900"
                    x-text="all ? 'Afficher moins' : 'Afficher les {{ $articles->count() }} articles'"></button>
        @endif
    @endif
    <p class="border-t border-ink-100 px-6 py-3 text-xs text-ink-400">Une lecture = un affichage de l’article par un visiteur. Les robots d’indexation et les administrateurs connectés ne sont pas comptés.</p>
</div>
