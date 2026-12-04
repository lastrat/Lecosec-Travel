<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\VisitorLog;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Exception;

class TrackVisitor
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only track GET requests for pages (not admin, API, or assets)
        $ignored = ['admin', 'admin/*', 'langue/*', 'sitemap.xml', 'robots.txt', 'storage/*', 'build/*'];
        if ($request->isMethod('GET') && !$request->is(...$ignored) && $response->getStatusCode() === 200) {
            try {
                VisitorLog::create([
                    'ip' => $request->ip(),
                    'page' => '/' . ltrim($request->path(), '/'),
                    'user_agent' => mb_substr((string) $request->userAgent(), 0, 250),
                    'referer' => mb_substr((string) $request->headers->get('referer'), 0, 250),
                ]);
            } catch (Exception $e) {
                // Silently fail if tracking table doesn't exist yet
            }
        }

        return $response;
    }
}
