<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Provenance des visiteurs : d'où vient la personne qui envoie une demande ?
 *
 * À la première page vue d'une visite, on mémorise en session (aucun cookie supplémentaire)
 * le site référent, les paramètres de campagne (utm_*, gclid, fbclid) et la page d'arrivée.
 * Ces informations sont enregistrées avec la demande et alimentent les statistiques.
 */
class Attribution
{
    public const SESSION_KEY = 'attribution';

    /** Canaux, dans l'ordre d'affichage. */
    public const CHANNELS = [
        'search' => ['Google et moteurs de recherche', 'search'],
        'google_ads' => ['Annonces Google', 'megaphone'],
        'facebook' => ['Facebook', 'facebook'],
        'instagram' => ['Instagram', 'instagram'],
        'tiktok' => ['TikTok', 'zap'],
        'whatsapp' => ['WhatsApp', 'whatsapp'],
        'linkedin' => ['LinkedIn', 'linkedin'],
        'youtube' => ['YouTube', 'presentation'],
        'email' => ['E-mail / newsletter', 'mail'],
        'campaign' => ['Autre campagne (lien suivi)', 'target'],
        'referral' => ['Autre site internet', 'link'],
        'direct' => ['Accès direct (adresse tapée, favori, lien partagé)', 'globe'],
    ];

    public const UNKNOWN = ['Non renseignée', 'info'];

    /** À appeler sur chaque page publique : mémorise la provenance une seule fois par visite. */
    public static function capture(Request $request): void
    {
        if (!$request->hasSession() || $request->session()->has(self::SESSION_KEY)) {
            return;
        }

        $referrer = (string) $request->headers->get('referer', '');
        $host = Str::lower((string) parse_url($referrer, PHP_URL_HOST));
        $ownHost = Str::lower($request->getHost());
        if ($host !== '' && ($host === $ownHost || Str::endsWith($host, '.' . $ownHost))) {
            $host = '';
            $referrer = '';
        }

        $utm = array_filter([
            'source' => Str::limit(Str::lower(trim((string) $request->query('utm_source'))), 60, ''),
            'medium' => Str::limit(Str::lower(trim((string) $request->query('utm_medium'))), 60, ''),
            'campaign' => Str::limit(trim((string) $request->query('utm_campaign')), 100, ''),
        ]);

        $request->session()->put(self::SESSION_KEY, [
            'source' => self::channel($host, $utm, $request->filled('gclid'), $request->filled('fbclid')),
            'referrer' => $host !== '' ? Str::limit($host, 255, '') : null,
            'landing_page' => Str::limit('/' . ltrim($request->path(), '/'), 255, ''),
            'campaign' => $utm['campaign'] ?? ($utm['source'] ?? null),
        ]);
    }

    /** Données à enregistrer avec une demande (page du formulaire comprise). */
    public static function forRequest(Request $request): array
    {
        $data = $request->hasSession() ? (array) $request->session()->get(self::SESSION_KEY, []) : [];
        $page = parse_url(url()->previous(), PHP_URL_PATH) ?: '/';

        return [
            'source' => $data['source'] ?? 'direct',
            'referrer' => $data['referrer'] ?? null,
            'landing_page' => $data['landing_page'] ?? null,
            'source_page' => Str::limit($page, 255, ''),
            'campaign' => isset($data['campaign']) ? Str::limit($data['campaign'], 120, '') : null,
        ];
    }

    public static function channel(string $host, array $utm = [], bool $gclid = false, bool $fbclid = false): string
    {
        $source = $utm['source'] ?? '';
        $medium = $utm['medium'] ?? '';

        if ($gclid || ($source === 'google' && in_array($medium, ['cpc', 'ppc', 'paid', 'ads'], true))) {
            return 'google_ads';
        }

        // Paramètres de campagne, puis site référent.
        foreach ([$source, $host] as $value) {
            if ($value === '') {
                continue;
            }
            $match = match (true) {
                (bool) preg_match('/(^|\.)(facebook|fb)\.(com|me)$|^facebook$|^fb$|^meta$/', $value) => 'facebook',
                (bool) preg_match('/instagram/', $value) => 'instagram',
                (bool) preg_match('/tiktok/', $value) => 'tiktok',
                (bool) preg_match('/whatsapp|(^|\.)wa\.me$/', $value) => 'whatsapp',
                (bool) preg_match('/linkedin|(^|\.)lnkd\.in$/', $value) => 'linkedin',
                (bool) preg_match('/youtube|youtu\.be/', $value) => 'youtube',
                (bool) preg_match('/(^|\.)(google|bing|yahoo|duckduckgo|qwant|ecosia|yandex|baidu)\./', $value) || in_array($value, ['google', 'bing'], true) => 'search',
                (bool) preg_match('/mail|newsletter/', $value) || $medium === 'email' => 'email',
                default => null,
            };
            if ($match) {
                return $match;
            }
        }

        if ($fbclid) {
            return 'facebook';
        }
        if ($source !== '') {
            return 'campaign';
        }

        return $host !== '' ? 'referral' : 'direct';
    }

    public static function label(?string $channel): string
    {
        return $channel === null ? self::UNKNOWN[0] : (self::CHANNELS[$channel][0] ?? ucfirst($channel));
    }

    public static function icon(?string $channel): string
    {
        return $channel === null ? self::UNKNOWN[1] : (self::CHANNELS[$channel][1] ?? 'link');
    }
}
