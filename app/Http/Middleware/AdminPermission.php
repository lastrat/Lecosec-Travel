<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Vérifie qu'un compte d'administration a la permission demandée.
 * Usage : ->middleware('can.admin:offers') ; plusieurs permissions séparées par « | » = l'une ou l'autre ;
 * « users » = réservé aux administrateurs (gestion des comptes).
 */
class AdminPermission
{
    public function handle(Request $request, Closure $next, string $permissions): Response
    {
        $admin = Auth::guard('admin')->user();
        $list = explode('|', $permissions);

        $allowed = $admin && ($list === ['users'] ? $admin->isAdmin() : $admin->allowsAny($list));

        if (!$allowed) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Accès non autorisé.'], 403);
            }

            // Page d'accueil non autorisée : on redirige vers la première rubrique accessible.
            if ($admin && $request->routeIs('admin.dashboard')) {
                return redirect()->route($admin->homeRoute());
            }

            return response()->view('admin.forbidden', [], 403);
        }

        return $next($request);
    }
}
