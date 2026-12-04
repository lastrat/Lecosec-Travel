<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applique la langue choisie par le visiteur (session, puis cookie).
 * Le français est la langue par défaut.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = array_keys(config('travel.locales', []));
        $default = config('travel.default_locale', 'fr');

        $locale = $request->session()->get('locale') ?? $request->cookie('locale');

        if (!in_array($locale, $supported, true)) {
            $locale = $default;
        }

        App::setLocale($locale);
        \App\Support\Overrides::apply($locale);
        setlocale(LC_TIME, $locale === 'fr' ? 'fr_FR.UTF-8' : 'en_US.UTF-8');

        return $next($request);
    }
}
