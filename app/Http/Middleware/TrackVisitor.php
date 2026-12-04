<?php

namespace App\Http\Middleware;

use App\Models\VisitorLog;
use Closure;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Uniquement les pages publiques affichées (GET 200), hors admin, fichiers techniques,
        // robots d'indexation et administrateur connecté (ses aperçus ne comptent pas comme des vues).
        $ignored = ['admin', 'admin/*', 'langue/*', 'sitemap.xml', 'robots.txt', 'storage/*', 'build/*'];
        if (
            $request->isMethod('GET')
            && $response->getStatusCode() === 200
            && !$request->is(...$ignored)
            && !VisitorLog::isBot($request->userAgent())
            && !Auth::guard('admin')->check()
        ) {
            try {
                VisitorLog::create([
                    'ip' => $request->ip(),
                    'page' => '/' . ltrim($request->path(), '/'),
                    'user_agent' => mb_substr((string) $request->userAgent(), 0, 250),
                    'referer' => mb_substr((string) $request->headers->get('referer'), 0, 250),
                ]);
            } catch (Exception $e) {
                // Table absente (avant migration) : on n'empêche jamais l'affichage de la page.
            }
        }

        return $response;
    }
}
