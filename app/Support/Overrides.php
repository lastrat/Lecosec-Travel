<?php

namespace App\Support;

use App\Models\SiteOverride;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Applique les modifications faites dans l'administration par-dessus
 * les valeurs par défaut :
 *  - text    : lignes de traduction (lang/{fr,en}/content.php et ui.php)
 *  - image   : config('travel.images.*')
 *  - setting : config('travel.*') (coordonnées, WhatsApp, réseaux, nom, couleurs)
 */
class Overrides
{
    private const CACHE_KEY = 'site_overrides.v1';

    /** Paramètres modifiables depuis l'admin (clé config travel.* => libellé). */
    public const SETTINGS = [
        'whatsapp.number' => 'Numéro WhatsApp (format international, ex. 237678024877)',
        'contact.email' => 'E-mail affiché sur le site',
        'contact.phone' => 'Téléphone principal affiché',
        'contact.phone2' => 'Second téléphone affiché (facultatif)',
        'contact.address' => 'Adresse affichée',
        'contact.notify' => 'E-mail qui reçoit les nouvelles demandes',
        'social.facebook' => 'Lien Facebook',
        'social.instagram' => 'Lien Instagram',
        'social.tiktok' => 'Lien TikTok',
        'social.linkedin' => 'Lien LinkedIn',
    ];

    private static ?array $data = null;
    private static array $appliedLocales = [];
    /** Valeurs d'origine (avant remplacement), pour afficher et rétablir les défauts. */
    private static array $originals = [];

    public static function all(): array
    {
        if (self::$data !== null) {
            return self::$data;
        }

        try {
            self::$data = Cache::rememberForever(self::CACHE_KEY, function () {
                $out = ['text' => [], 'image' => [], 'setting' => []];
                foreach (SiteOverride::all(['type', 'key', 'locale', 'value']) as $row) {
                    if ($row->type === 'text') {
                        $out['text'][$row->locale][$row->key] = $row->value;
                    } else {
                        $out[$row->type][$row->key] = $row->value;
                    }
                }

                return $out;
            });
        } catch (\Throwable $e) {
            // Base indisponible (installation, migration…) : on garde les valeurs par défaut.
            Log::debug('Overrides indisponibles : ' . $e->getMessage());
            self::$data = ['text' => [], 'image' => [], 'setting' => []];
        }

        return self::$data;
    }

    /**
     * À appeler une fois la langue connue (middleware SetLocale).
     */
    public static function apply(string $locale): void
    {
        $data = self::all();

        foreach ($data['setting'] as $key => $value) {
            self::remember('travel.' . $key);
            config(['travel.' . $key => $value]);
        }
        foreach ($data['image'] as $key => $value) {
            self::remember('travel.images.' . $key);
            config(['travel.images.' . $key => $value]);
        }

        $name = trim((string) ($data['setting']['name'] ?? ''));
        $originalName = self::defaultSetting('name');
        $rename = $name !== '' && $name !== $originalName;

        if (in_array($locale, self::$appliedLocales, true) || (empty($data['text'][$locale]) && !$rename)) {
            return;
        }

        $translator = app('translator');
        // Charger d'abord les fichiers, sinon addLines() empêcherait leur chargement.
        foreach (['content', 'ui'] as $group) {
            $translator->load('*', $group, $locale);
        }
        $translator->addLines($data['text'][$locale] ?? [], $locale);

        // Nouveau nom d'entreprise : remplacé dans tous les textes du site.
        if ($rename) {
            foreach (['content', 'ui'] as $group) {
                $lines = $translator->get($group, [], $locale);
                if (!is_array($lines)) {
                    continue;
                }
                $renamed = [];
                foreach (\Illuminate\Support\Arr::dot($lines) as $key => $line) {
                    if (is_string($line) && str_contains($line, $originalName)) {
                        $renamed[$group . '.' . $key] = str_replace($originalName, $name, $line);
                    }
                }
                $translator->addLines($renamed, $locale);
            }
        }

        self::$appliedLocales[] = $locale;
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
        self::$data = null;
        self::$appliedLocales = [];
    }

    /** Valeur par défaut d'un texte, telle que définie dans les fichiers lang/. */
    public static function defaultText(string $key, string $locale): mixed
    {
        [$group, $path] = explode('.', $key, 2);
        $file = lang_path($locale . '/' . $group . '.php');
        static $files = [];
        $files[$file] ??= is_file($file) ? require $file : [];

        return data_get($files[$file], $path);
    }

    private static function remember(string $configKey): void
    {
        if (!array_key_exists($configKey, self::$originals)) {
            self::$originals[$configKey] = config($configKey);
        }
    }

    /** Valeur par défaut d'une image (config/travel.php). */
    public static function defaultImage(string $key): ?string
    {
        $k = 'travel.images.' . $key;

        return array_key_exists($k, self::$originals) ? self::$originals[$k] : config($k);
    }

    /** Valeur par défaut d'un paramètre (config/travel.php + .env). */
    public static function defaultSetting(string $key): ?string
    {
        $k = 'travel.' . $key;

        return (string) (array_key_exists($k, self::$originals) ? self::$originals[$k] : config($k));
    }
}
