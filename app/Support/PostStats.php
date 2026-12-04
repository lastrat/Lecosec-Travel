<?php

namespace App\Support;

use App\Models\Post;
use App\Models\VisitorLog;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Statistiques de lecture des articles, calculées à partir des visites enregistrées
 * (table visitor_logs, une ligne par page vue, robots et administrateurs exclus).
 */
class PostStats
{
    public const PERIOD = 30;

    /**
     * @param  Collection<int, Post>  $posts
     * @return array<int, array{total:int, d7:int, d30:int, prev30:int, unique30:int, series:int[]}> indexé par id d'article
     */
    public static function forPosts(Collection $posts): array
    {
        $paths = $posts->mapWithKeys(fn (Post $p) => ['/conseils/' . $p->slug => $p->id]);
        $empty = ['total' => 0, 'd7' => 0, 'd30' => 0, 'prev30' => 0, 'unique30' => 0, 'series' => array_fill(0, self::PERIOD, 0)];
        $out = $posts->mapWithKeys(fn (Post $p) => [$p->id => $empty])->all();
        if ($paths->isEmpty()) {
            return $out;
        }

        $since30 = now()->subDays(self::PERIOD - 1)->startOfDay();
        $since7 = now()->subDays(6)->startOfDay();
        $since60 = now()->subDays(self::PERIOD * 2 - 1)->startOfDay();

        $rows = VisitorLog::humans()
            ->whereIn('page', $paths->keys())
            ->groupBy('page')
            ->select('page')
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('SUM(created_at >= ?) AS d7', [$since7])
            ->selectRaw('SUM(created_at >= ?) AS d30', [$since30])
            ->selectRaw('SUM(created_at >= ? AND created_at < ?) AS prev30', [$since60, $since30])
            ->selectRaw('COUNT(DISTINCT CASE WHEN created_at >= ? THEN ip END) AS unique30', [$since30])
            ->get();

        foreach ($rows as $row) {
            $id = $paths[$row->page];
            $out[$id] = array_merge($out[$id], [
                'total' => (int) $row->total, 'd7' => (int) $row->d7, 'd30' => (int) $row->d30,
                'prev30' => (int) $row->prev30, 'unique30' => (int) $row->unique30,
            ]);
        }

        $daily = VisitorLog::humans()
            ->whereIn('page', $paths->keys())
            ->where('created_at', '>=', $since30)
            ->groupBy('page', DB::raw('DATE(created_at)'))
            ->selectRaw('page, DATE(created_at) AS d, COUNT(*) AS c')
            ->get();

        foreach ($daily as $row) {
            $index = (int) $since30->diffInDays(\Illuminate\Support\Carbon::parse($row->d));
            if ($index >= 0 && $index < self::PERIOD) {
                $out[$paths[$row->page]]['series'][$index] = (int) $row->c;
            }
        }

        return $out;
    }
}
