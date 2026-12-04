<?php

namespace App\Support;

use Illuminate\Support\Arr;

/**
 * Point d'accès unique au contenu traduit (lang/{locale}/content.php),
 * aux liens WhatsApp et à la navigation.
 */
class Site
{
    /**
     * Contenu traduit : Site::content('services.immigration.title').
     */
    public static function content(string $key, mixed $default = null): mixed
    {
        $value = trans('content.' . $key);

        return $value === 'content.' . $key ? $default : $value;
    }

    public static function image(string $key, ?string $fallback = null): ?string
    {
        $value = config('travel.images.' . $key, $fallback);

        // Images envoyées depuis l'administration : chemin relatif (/storage/site/…)
        return is_string($value) && str_starts_with($value, '/') ? url($value) : $value;
    }

    /**
     * Normalise un numéro au format international.
     * Les numéros locaux reçoivent l'indicatif par défaut (WHATSAPP_COUNTRY_CODE).
     * $plus = true : « +237671624397 » ; false : « 237671624397 » (pour wa.me).
     */
    public static function normalizePhone(?string $phone, bool $plus = true): string
    {
        $raw = trim((string) $phone);
        $digits = preg_replace('/\D+/', '', $raw);
        if ($digits === '') {
            return '';
        }

        if (str_starts_with($raw, '+')) {
            // déjà international
        } elseif (str_starts_with($digits, '00')) {
            $digits = substr($digits, 2);
        } else {
            $code = preg_replace('/\D+/', '', (string) config('travel.whatsapp.country_code'));
            if ($code !== '' && strlen($digits) <= 10 && !str_starts_with($digits, $code)) {
                $digits = $code . ltrim($digits, '0');
            }
        }

        return ($plus ? '+' : '') . $digits;
    }

    /**
     * Numéro WhatsApp au format international, chiffres uniquement.
     */
    public static function whatsappNumber(): string
    {
        $raw = trim((string) config('travel.whatsapp.number'));
        $number = preg_replace('/\D+/', '', $raw);
        $code = preg_replace('/\D+/', '', (string) config('travel.whatsapp.country_code'));

        // « +… » = numéro déjà international (ex. saisi dans l'administration).
        if ($number === '' || str_starts_with($raw, '+')) {
            return $number;
        }

        if ($code !== '' && !str_starts_with($number, $code)) {
            $number = $code . ltrim($number, '0');
        }

        return $number;
    }

    /**
     * Lien Click to Chat avec message prérempli (dans la langue courante).
     */
    public static function whatsapp(?string $message = null): string
    {
        $number = self::whatsappNumber();
        if ($number === '') {
            return route('contact');
        }

        $message ??= __('ui.whatsapp.default');

        return 'https://wa.me/' . $number . '?text=' . rawurlencode($message);
    }

    public static function locales(): array
    {
        return config('travel.locales', ['fr' => 'Français']);
    }

    /**
     * Services regroupés par catégorie (immigration, voyage), dans l'ordre du contenu.
     * [ 'immigration' => ['label' => …, 'lead' => …, 'items' => [slug => service]] … ]
     */
    public static function servicesByCategory(): array
    {
        $groups = [];
        foreach (self::content('categories', []) as $key => $category) {
            $groups[$key] = $category + ['items' => []];
        }
        foreach (self::content('services', []) as $slug => $service) {
            $cat = $service['category'] ?? 'voyage';
            $groups[$cat] ??= ['title' => $cat, 'nav' => $cat, 'lead' => '', 'items' => []];
            $groups[$cat]['items'][$slug] = $service;
        }

        return $groups;
    }

    /**
     * Navigation principale construite à partir du contenu traduit,
     * afin que menu, pages et sitemap restent synchronisés.
     */
    public static function nav(): array
    {
        $groups = self::servicesByCategory();
        $items = fn (string $cat) => array_map(fn ($slug, $service) => [
            'label' => $service['nav'] ?? $service['title'],
            'url' => route('service.show', $slug),
            'icon' => $service['icon'] ?? 'arrow-right',
        ], array_keys($groups[$cat]['items'] ?? []), $groups[$cat]['items'] ?? []);

        $immigration = $items('immigration');
        $immigration[] = ['label' => __('ui.nav.eligibility'), 'url' => route('eligibility'), 'icon' => 'target', 'highlight' => true];

        $travel = $items('voyage');
        $travel[] = ['label' => __('ui.nav.offers'), 'url' => route('offers'), 'icon' => 'sun', 'highlight' => true];

        $agency = [
            ['label' => __('ui.nav.agency'), 'url' => route('about'), 'icon' => 'award'],
            ['label' => __('ui.nav.team'), 'url' => route('team'), 'icon' => 'users'],
            ['label' => __('ui.nav.blog'), 'url' => route('blog'), 'icon' => 'book-open'],
            ['label' => __('ui.nav.faq'), 'url' => route('faq'), 'icon' => 'message-circle'],
        ];

        return [
            ['key' => 'immigration', 'label' => __('ui.nav.immigration'), 'url' => route('services') . '#immigration', 'type' => 'list', 'items' => $immigration,
                'active' => array_merge(array_map(fn ($s) => 'services/' . $s, array_keys($groups['immigration']['items'] ?? [])), ['test-admissibilite-entree-express'])],
            ['key' => 'travel', 'label' => __('ui.nav.travel'), 'url' => route('services') . '#voyage', 'type' => 'list', 'items' => $travel,
                'active' => array_map(fn ($s) => 'services/' . $s, array_keys($groups['voyage']['items'] ?? []))],
            ['key' => 'offers', 'label' => __('ui.nav.offers'), 'url' => route('offers'), 'type' => 'link', 'active' => 'offres*'],
            ['key' => 'agency', 'label' => __('ui.nav.agency'), 'url' => route('about'), 'type' => 'list', 'items' => $agency,
                'active' => ['l-agence', 'notre-equipe', 'conseils*', 'questions-frequentes']],
            ['key' => 'contact', 'label' => __('ui.nav.contact'), 'url' => route('contact'), 'type' => 'link', 'active' => 'contact'],
        ];
    }

    /** Numéros de téléphone affichés (principal + secondaire). */
    public static function phones(): array
    {
        return array_values(array_filter([
            config('travel.contact.phone'),
            config('travel.contact.phone2'),
        ]));
    }

    public static function tel(string $phone): string
    {
        return 'tel:' . preg_replace('/[^0-9+]/', '', $phone);
    }

    /**
     * Jours proposés pour un rendez-vous : à partir de demain, jours d'ouverture uniquement.
     * [ '2026-12-07' => 'lundi 7 décembre' … ]
     */
    public static function appointmentDays(): array
    {
        $open = config('travel.hours.days', [1, 2, 3, 4, 5, 6]);
        $weeks = (int) config('travel.hours.booking_weeks', 8);
        $days = [];
        $date = now()->startOfDay()->addDay();
        $last = now()->startOfDay()->addWeeks($weeks);

        while ($date->lte($last)) {
            if (in_array($date->dayOfWeekIso, $open, true)) {
                $days[$date->toDateString()] = $date->locale(app()->getLocale())->isoFormat('dddd D MMMM');
            }
            $date->addDay();
        }

        return $days;
    }

    /** Créneaux horaires : de l'ouverture à la fermeture moins un créneau. */
    public static function appointmentSlots(): array
    {
        $step = max(15, (int) config('travel.hours.slot_minutes', 30));
        $time = \Illuminate\Support\Carbon::createFromFormat('H:i', config('travel.hours.open', '08:00'));
        $close = \Illuminate\Support\Carbon::createFromFormat('H:i', config('travel.hours.close', '17:00'));
        $slots = [];

        while ($time->copy()->addMinutes($step)->lte($close)) {
            $slots[] = $time->format('H:i');
            $time->addMinutes($step);
        }

        return $slots;
    }

    /**
     * Libellés des types de demandes (utilisé par l'administration).
     */
    public static function requestTypeLabels(): array
    {
        $labels = [];
        foreach (array_keys(config('travel.request_types', [])) as $type) {
            $labels[$type] = ['title' => __('ui.request_types.' . $type)];
        }

        return $labels;
    }

    public static function isActive(string|array $patterns): bool
    {
        return request()->is(...Arr::wrap($patterns));
    }
}
