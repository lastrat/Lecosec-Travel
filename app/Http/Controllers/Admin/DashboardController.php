<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\ServiceRequest;
use App\Models\VisitorLog;
use App\Support\PostStats;
use App\Support\Site;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $since = now()->subDays(29)->startOfDay();

        $counts = ServiceRequest::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        $stats = [
            'total' => $counts->sum(),
            'new' => (int) ($counts['new'] ?? 0),
            'in_progress' => (int) ($counts['in_progress'] ?? 0),
            'treated' => (int) ($counts['treated'] ?? 0),
            'contacts' => ServiceRequest::distinct()->count(DB::raw('LOWER(email)')),
            'optin' => ServiceRequest::where('marketing_consent', true)->distinct()->count(DB::raw('LOWER(email)')),
            'requests_30' => ServiceRequest::where('created_at', '>=', $since)->count(),
            'visits_today' => VisitorLog::whereDate('created_at', today())->count(),
            'visits_30' => VisitorLog::where('created_at', '>=', $since)->count(),
            'visitors_30' => VisitorLog::where('created_at', '>=', $since)->distinct()->count('ip'),
        ];

        // Courbe 30 jours (demandes + visites)
        $requestsByDay = ServiceRequest::where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as d, count(*) as c')->groupBy('d')->pluck('c', 'd');
        $visitsByDay = VisitorLog::where('created_at', '>=', $since)
            ->selectRaw('DATE(created_at) as d, count(*) as c')->groupBy('d')->pluck('c', 'd');

        $days = [];
        for ($i = 0; $i < 30; $i++) {
            $date = $since->copy()->addDays($i);
            $key = $date->toDateString();
            $days[] = [
                'label' => $date->locale('fr')->isoFormat('D MMM'),
                'requests' => (int) ($requestsByDay[$key] ?? 0),
                'visits' => (int) ($visitsByDay[$key] ?? 0),
            ];
        }

        $labels = Site::requestTypeLabels();
        $byService = ServiceRequest::selectRaw('service_type, count(*) as c')->groupBy('service_type')->orderByDesc('c')->get()
            ->map(fn ($r) => ['label' => $labels[$r->service_type]['title'] ?? $r->service_type, 'count' => (int) $r->c, 'type' => $r->service_type]);

        $topPages = VisitorLog::where('created_at', '>=', $since)
            ->select('page', DB::raw('count(*) as c'))->groupBy('page')->orderByDesc('c')->limit(6)->get();

        // Prochains rendez-vous demandés (date >= aujourd'hui), non clôturés.
        $appointments = ServiceRequest::where('service_type', 'rendez-vous')
            ->whereNotIn('status', ['treated', 'archived'])
            ->latest()->limit(200)->get()
            ->filter(fn ($r) => ($r->service_specific['rdv_date'] ?? '') >= today()->toDateString())
            ->sortBy(fn ($r) => ($r->service_specific['rdv_date'] ?? '') . ' ' . ($r->service_specific['rdv_time'] ?? ''))
            ->take(6)->values();

        // Audience des articles (Conseils & actualités) : articles en ligne + ceux qui ont déjà été lus.
        $posts = Post::orderByDesc('published_at')->get();
        $postStats = PostStats::forPosts($posts);
        $articles = $posts
            ->filter(fn (Post $p) => $p->status() === 'online' || $postStats[$p->id]['total'] > 0)
            ->map(fn (Post $p) => ['post' => $p] + $postStats[$p->id])
            ->sortByDesc(fn ($a) => [$a['d30'], $a['total']])
            ->values();
        $articleTotals = [
            'd30' => $articles->sum('d30'),
            'prev30' => $articles->sum('prev30'),
            'd7' => $articles->sum('d7'),
            'total' => $articles->sum('total'),
            'series' => array_map(fn (...$days) => array_sum($days), ...($articles->pluck('series')->all() ?: [array_fill(0, PostStats::PERIOD, 0)])),
        ];

        return view('admin.dashboard', [
            'articles' => $articles,
            'articleTotals' => $articleTotals,
            'appointments' => $appointments,
            'offersOnline' => \App\Models\Offer::visible()->count(),
            'postsOnline' => \App\Models\Post::visible()->count(),
            'stats' => $stats,
            'days' => $days,
            'byService' => $byService,
            'recent' => ServiceRequest::latest()->limit(6)->get(),
            'topPages' => $topPages,
            'greeting' => now()->hour < 18 ? 'Bonjour' : 'Bonsoir',
        ]);
    }
}
