<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('admin')->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Non autorisé.'], 401);
            }

            return redirect()->route('admin.login')
                ->with('error', 'Veuillez vous connecter pour accéder à l’administration.');
        }

        // Compte désactivé par un administrateur : déconnexion immédiate.
        if (!Auth::guard('admin')->user()->active) {
            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('admin.login')->withErrors(['email' => 'Ce compte a été désactivé. Contactez un administrateur.']);
        }

        return $next($request);
    }
}
