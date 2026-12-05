<?php

namespace App\Support;

use App\Http\Controllers\Admin\RequestController;
use App\Models\ServiceRequest;
use App\Models\VisitorLog;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/**
 * Statistiques des demandes pour l'administration (calculées à la volée : volumes modestes).
 */
class RequestStats
{
    public const PERIODS = ['7' => '7 jours', '30' => '30 jours', '90' => '3 mois', '365' => '12 mois', 'tout' => 'Depuis le début'];

    public static function build(string $period, ?string $service): array
    {
        $period = array_key_exists($period, self::PERIODS) ? $period : '30';
        $types = Site::requestTypeLabels();
        $service = $service !== null && isset($types[$service]) ? $service : null;

        $first = ServiceRequest::min('created_at');
        $end = now()->endOfDay();
        $start = $period === 'tout'
            ? ($first ? Carbon::parse($first)->startOfDay() : now()->startOfDay())
            : now()->subDays((int) $period - 1)->startOfDay();

        $base = fn () => ServiceRequest::query()->when($service, fn ($q) => $q->where('service_type', $service));
        $rows = $base()->whereBetween('created_at', [$start, $end])->get();

        // Période précédente de même durée (pour l'évolution).
        $previous = null;
        if ($period !== 'tout') {
            $prevEnd = $start->copy()->subSecond();
            $prevStart = $start->copy()->subDays((int) $period);
            $previous = $base()->whereBetween('created_at', [$prevStart, $prevEnd])->count();
        }

        $total = $rows->count();
        $rated = $rows->whereNotNull('quality');
        $visitors = VisitorLog::humans()->whereBetween('created_at', [$start, $end])->distinct()->count('ip');

        return [
            'period' => $period,
            'periods' => self::PERIODS,
            'service' => $service,
            'start' => $start,
            'end' => $end,
            'total' => $total,
            'kpis' => [
                'total' => $total,
                'previous' => $previous,
                'treated' => $rows->where('status', 'treated')->count(),
                'hot' => $rows->where('quality', 'hot')->count(),
                'rated' => $rated->count(),
                'unrated' => $total - $rated->count(),
                'optin' => $rows->where('marketing_consent', true)->count(),
                'visitors' => $visitors,
                // Taux affiché seulement s'il est plausible (en local, toutes les visites ont la même adresse IP).
                'conversion' => $visitors > 0 && !$service && $total <= $visitors ? round($total / $visitors * 100, 1) : null,
            ],
            'timeline' => self::timeline($rows, $start, $end),
            'byService' => self::count($rows, 'service_type', fn ($key) => [
                'label' => $types[$key]['title'] ?? $key,
                'url' => ['service' => $key],
            ]),
            'byQuality' => self::ordered($rows, 'quality', ServiceRequest::QUALITIES, fn ($key, $meta) => [
                'label' => $meta ? $meta[0] : 'Non évaluée',
                'hint' => $meta[1] ?? 'À qualifier depuis la fiche de la demande.',
                'pill' => $meta[2] ?? 'bg-white text-ink-500 border border-dashed border-ink-200',
                'url' => ['qualite' => $key ?? 'aucune'],
            ]),
            'byStatus' => self::ordered($rows, 'status', RequestController::STATUSES, fn ($key, $meta) => [
                'label' => $meta ?? ucfirst((string) $key),
                'url' => ['status' => $key],
            ], false),
            'bySource' => self::sources($rows),
            'byPage' => self::count($rows->whereNotNull('source_page'), 'source_page', fn ($key) => [
                'label' => self::pageLabel($key),
                'sub' => $key,
            ])->take(8),
            'byReferrer' => self::count($rows->whereNotNull('referrer'), 'referrer', fn ($key) => ['label' => $key])->take(8),
            'byCampaign' => self::count($rows->whereNotNull('campaign'), 'campaign', fn ($key) => ['label' => $key])->take(8),
            'byWeekday' => self::weekdays($rows),
            'byLocale' => self::count($rows, fn ($r) => ($r->service_specific['locale'] ?? 'fr') === 'en' ? 'en' : 'fr', fn ($key) => [
                'label' => $key === 'en' ? 'Anglais' : 'Français',
            ]),
        ];
    }

    /** Volume par jour, semaine ou mois selon la durée. */
    private static function timeline(Collection $rows, Carbon $start, Carbon $end): array
    {
        $days = $start->diffInDays($end) + 1;
        [$unit, $format, $label] = match (true) {
            $days <= 31 => ['day', 'Y-m-d', 'D MMM'],
            $days <= 190 => ['week', 'o-W', '[sem. du] D MMM'],
            default => ['month', 'Y-m', 'MMM YYYY'],
        };

        $buckets = [];
        $cursor = $start->copy()->startOf($unit === 'week' ? 'week' : $unit);
        while ($cursor->lte($end)) {
            $buckets[$cursor->format($format)] = ['label' => $cursor->locale('fr')->isoFormat($label), 'count' => 0];
            $cursor->add(1, $unit);
        }
        foreach ($rows as $row) {
            $key = $row->created_at->format($format);
            if (isset($buckets[$key])) {
                $buckets[$key]['count']++;
            }
        }

        return ['unit' => $unit, 'items' => array_values($buckets)];
    }

    /** Comptage trié du plus grand au plus petit. */
    private static function count(Collection $rows, string|callable $key, callable $meta): Collection
    {
        $total = max(1, $rows->count());

        return $rows->groupBy($key)->map(fn ($group, $value) => ['key' => $value, 'count' => $group->count(), 'share' => $group->count() / $total * 100] + $meta($value))
            ->sortByDesc('count')->values();
    }

    /** Comptage dans un ordre fixe (qualité, statut), « non renseigné » en dernier. */
    private static function ordered(Collection $rows, string $field, array $keys, callable $meta, bool $withNull = true): Collection
    {
        $total = max(1, $rows->count());
        $list = collect(array_keys($keys))->when($withNull, fn ($c) => $c->push(null));

        return $list->map(function ($key) use ($rows, $field, $keys, $meta, $total) {
            $count = $rows->filter(fn ($r) => $r->{$field} === $key)->count();

            return ['key' => $key, 'count' => $count, 'share' => $count / $total * 100] + $meta($key, $key === null ? null : $keys[$key]);
        });
    }

    /** Provenance, avec la qualité des demandes de chaque canal. */
    private static function sources(Collection $rows): Collection
    {
        $total = max(1, $rows->count());

        return $rows->groupBy(fn ($r) => $r->source ?? '')->map(function (Collection $group, $source) use ($total) {
            $source = $source === '' ? null : $source;
            $quality = [];
            foreach (array_keys(ServiceRequest::QUALITIES) as $q) {
                $quality[$q] = $group->where('quality', $q)->count();
            }
            $rated = array_sum($quality);

            return [
                'key' => $source,
                'label' => Attribution::label($source),
                'icon' => Attribution::icon($source),
                'count' => $group->count(),
                'share' => $group->count() / $total * 100,
                'quality' => $quality,
                'unrated' => $group->count() - $rated,
                'hotRate' => $rated > 0 ? round($quality['hot'] / $rated * 100) : null,
                'treated' => $group->where('status', 'treated')->count(),
                'url' => ['provenance' => $source ?? 'inconnue'],
            ];
        })->sortByDesc('count')->values();
    }

    private static function weekdays(Collection $rows): array
    {
        $names = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi', 'dimanche'];
        $counts = array_fill(1, 7, 0);
        foreach ($rows as $row) {
            $counts[$row->created_at->dayOfWeekIso]++;
        }

        return array_map(fn ($i) => ['label' => ucfirst(mb_substr($names[$i - 1], 0, 3)), 'name' => $names[$i - 1], 'count' => $counts[$i]], range(1, 7));
    }

    /** Nom lisible d'une page du site à partir de son adresse. */
    public static function pageLabel(string $path): string
    {
        $path = '/' . trim($path, '/');
        $static = [
            '/' => 'Accueil', '/contact' => 'Contact', '/prendre-rendez-vous' => 'Prendre rendez-vous',
            '/offres' => 'Offres de voyage', '/nos-services' => 'Nos services', '/l-agence' => 'L’agence',
            '/notre-equipe' => 'Notre équipe', '/questions-frequentes' => 'FAQ', '/conseils' => 'Conseils & actualités',
            '/test-admissibilite-entree-express' => 'Test Entrée express',
        ];
        if (isset($static[$path])) {
            return $static[$path];
        }
        if (preg_match('#^/services/([^/]+)#', $path, $m)) {
            return 'Service · ' . (__('content.services.' . $m[1] . '.title', [], 'fr') !== 'content.services.' . $m[1] . '.title' ? __('content.services.' . $m[1] . '.title', [], 'fr') : $m[1]);
        }
        if (preg_match('#^/offres/([^/]+)#', $path, $m)) {
            $offer = \App\Models\Offer::where('slug', $m[1])->first();

            return 'Offre · ' . ($offer ? $offer->t('title', 'fr') : $m[1]);
        }
        if (preg_match('#^/conseils/([^/]+)#', $path, $m)) {
            return 'Article · ' . $m[1];
        }

        return $path;
    }
}
