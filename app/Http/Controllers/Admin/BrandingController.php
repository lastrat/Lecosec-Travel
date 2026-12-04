<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteOverride;
use App\Support\Overrides;
use App\Support\Theme;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Identité : nom de l'entreprise et couleurs de la charte graphique.
 */
class BrandingController extends Controller
{
    private const KEYS = ['name', 'theme.primary', 'theme.accent', 'theme.background'];

    public function index(): View
    {
        return view('admin.branding.index', [
            'name' => (string) config('travel.name'),
            'defaultName' => Overrides::defaultSetting('name'),
            'colors' => Theme::colors(),
            'defaults' => Theme::DEFAULTS,
            'presets' => Theme::PRESETS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $hex = ['required', 'regex:/^#[0-9a-fA-F]{6}$/'];
        $data = $request->validate([
            'name' => ['required', 'string', 'max:40'],
            'primary' => $hex,
            'accent' => $hex,
            'background' => $hex,
        ], [
            'name.required' => 'Le nom de l\'entreprise est obligatoire.',
            'name.max' => 'Le nom ne doit pas dépasser 40 caractères.',
            '*.regex' => 'Couleur invalide : utilisez le format #RRGGBB (ex. #b4562c).',
        ]);

        $values = [
            'name' => [trim(strip_tags($data['name'])), Overrides::defaultSetting('name')],
            'theme.primary' => [strtolower($data['primary']), Theme::DEFAULTS['primary']],
            'theme.accent' => [strtolower($data['accent']), Theme::DEFAULTS['accent']],
            'theme.background' => [strtolower($data['background']), Theme::DEFAULTS['background']],
        ];

        foreach ($values as $key => [$value, $default]) {
            if ($value === $default) {
                SiteOverride::where(['type' => 'setting', 'key' => $key])->delete();
            } else {
                SiteOverride::updateOrCreate(['type' => 'setting', 'key' => $key, 'locale' => ''], ['value' => $value]);
            }
        }
        Overrides::flush();

        return back()->with('success', 'Identité enregistrée : le site affiche désormais ce nom et ces couleurs.');
    }

    public function reset(): RedirectResponse
    {
        SiteOverride::where('type', 'setting')->whereIn('key', self::KEYS)->delete();
        Overrides::flush();

        return back()->with('success', 'Nom et couleurs d\'origine rétablis.');
    }
}
