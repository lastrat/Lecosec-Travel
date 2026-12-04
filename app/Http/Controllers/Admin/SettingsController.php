<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteOverride;
use App\Support\Overrides;
use App\Support\Site;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingsController extends Controller
{
    public function index(): View
    {
        $fields = [];
        foreach (Overrides::SETTINGS as $key => $label) {
            $fields[] = [
                'key' => $key,
                'name' => str_replace('.', '__', $key),
                'label' => $label,
                'value' => $key === 'whatsapp.number' ? Site::whatsappNumber() : (string) config('travel.' . $key),
                'default' => $key === 'whatsapp.number' ? self::defaultWhatsapp() : Overrides::defaultSetting($key),
            ];
        }

        return view('admin.settings.index', [
            'fields' => $fields,
            'admin' => Auth::guard('admin')->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'whatsapp__number' => ['nullable', 'regex:/^\+?[0-9\s]{8,20}$/'],
            'contact__email' => ['nullable', 'email', 'max:255'],
            'contact__notify' => ['nullable', 'email', 'max:255'],
            'contact__phone' => ['nullable', 'string', 'max:50'],
            'contact__phone2' => ['nullable', 'string', 'max:50'],
            'contact__address' => ['nullable', 'string', 'max:255'],
            'social__facebook' => ['nullable', 'url', 'max:255'],
            'social__instagram' => ['nullable', 'url', 'max:255'],
            'social__tiktok' => ['nullable', 'url', 'max:255'],
            'social__linkedin' => ['nullable', 'url', 'max:255'],
        ], [
            'whatsapp__number.regex' => 'Le numéro WhatsApp doit contenir uniquement des chiffres, indicatif compris (ex. 237678024877).',
        ]);

        foreach (array_keys(Overrides::SETTINGS) as $key) {
            $name = str_replace('.', '__', $key);
            if (!$request->exists($name)) {
                continue;
            }
            $value = trim((string) $request->input($name));

            if ($key === 'whatsapp.number') {
                // Numéro complet saisi (indicatif inclus) : stocké avec « + » pour qu'aucun
                // indicatif ne soit ajouté. L'indicatif par défaut du .env reste intact
                // (il sert à normaliser les numéros locaux des visiteurs).
                $value = preg_replace('/\D+/', '', $value);
                SiteOverride::where(['type' => 'setting', 'key' => 'whatsapp.country_code'])->delete();
                if ($value === self::defaultWhatsapp()) {
                    SiteOverride::where(['type' => 'setting', 'key' => 'whatsapp.number'])->delete();
                } else {
                    SiteOverride::updateOrCreate(['type' => 'setting', 'key' => 'whatsapp.number', 'locale' => ''], ['value' => $value === '' ? '' : '+' . $value]);
                }
                continue;
            }

            $default = Overrides::defaultSetting($key);

            if ($value === $default) {
                SiteOverride::where(['type' => 'setting', 'key' => $key])->delete();
            } else {
                SiteOverride::updateOrCreate(['type' => 'setting', 'key' => $key, 'locale' => ''], ['value' => $value]);
            }
        }

        Overrides::flush();

        return back()->with('success', 'Paramètres enregistrés.');
    }

    /** Numéro WhatsApp complet d'origine (.env : numéro + indicatif). */
    private static function defaultWhatsapp(): string
    {
        $number = preg_replace('/\D+/', '', Overrides::defaultSetting('whatsapp.number'));
        $code = preg_replace('/\D+/', '', Overrides::defaultSetting('whatsapp.country_code'));
        if ($number !== '' && $code !== '' && !str_starts_with($number, $code)) {
            $number = $code . ltrim($number, '0');
        }

        return $number;
    }

    public function password(Request $request): RedirectResponse
    {
        $admin = Auth::guard('admin')->user();
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.min' => 'Le nouveau mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
        ]);

        if (!Hash::check($request->current_password, $admin->password)) {
            return back()->withErrors(['current_password' => 'Mot de passe actuel incorrect.']);
        }

        $admin->password = Hash::make($request->password);
        $admin->save();

        return back()->with('success', 'Mot de passe modifié.');
    }
}
