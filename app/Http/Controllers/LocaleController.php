<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale): RedirectResponse
    {
        if (!array_key_exists($locale, config('travel.locales', []))) {
            abort(404);
        }

        $request->session()->put('locale', $locale);
        Cookie::queue('locale', $locale, 60 * 24 * 365);

        // Retour sur la page courante uniquement si elle appartient au site.
        $previous = url()->previous();
        $target = str_starts_with($previous, url('/')) ? $previous : route('home');

        return redirect()->to($target);
    }
}
