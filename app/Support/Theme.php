<?php

namespace App\Support;

/**
 * Charte graphique modifiable depuis l'administration.
 * Trois couleurs de base suffisent : toutes les nuances utilisées par le site
 * (ink-50 … ink-950, accent clair/foncé, fonds) en sont dérivées.
 * Les valeurs sont exposées en variables CSS (canaux RGB) lues par Tailwind.
 */
class Theme
{
    public const DEFAULTS = [
        'primary' => '#0d2b6e',     // bleu marine LECOSEC : textes, titres, boutons principaux, pied de page
        'accent' => '#e31e24',      // rouge LECOSEC : touches de couleur, liens, boutons d'action
        'background' => '#f6f8fc',  // fond des pages
    ];

    /** Palettes proposées dans l'administration. */
    public const PRESETS = [
        'Marine & rouge LECOSEC (origine)' => ['#0d2b6e', '#e31e24', '#f6f8fc'],
        'Bleu nuit & cuivre' => ['#111a2b', '#b4562c', '#f8f6f1'],
        'Marine & corail' => ['#0f2341', '#e0603f', '#f7f7f5'],
        'Vert forêt & or' => ['#13291f', '#b08a2e', '#f6f5ef'],
        'Bordeaux & sable' => ['#2a1016', '#a8323e', '#f8f4ee'],
        'Anthracite & turquoise' => ['#1a1d21', '#0f8b8d', '#f5f7f7'],
        'Violet profond & ambre' => ['#1e1433', '#c27a12', '#f8f6f3'],
    ];

    public static function colors(): array
    {
        $out = [];
        foreach (self::DEFAULTS as $key => $default) {
            $value = (string) config('travel.theme.' . $key, $default);
            $out[$key] = self::isHex($value) ? strtolower($value) : $default;
        }

        return $out;
    }

    public static function isCustom(): bool
    {
        return self::colors() !== self::DEFAULTS;
    }

    /** Toutes les variables CSS (--c-ink-900: 17 26 43; …). */
    public static function variables(?array $colors = null): array
    {
        $c = $colors ?? self::colors();
        $vars = [];

        // Échelle « ink » dérivée de la couleur principale (part de couleur mélangée au blanc).
        $ink = [];
        foreach ([50 => .05, 100 => .1, 200 => .19, 300 => .37, 400 => .56, 500 => .71, 600 => .8, 700 => .87, 800 => .94] as $step => $amount) {
            $ink[$step] = self::mix('#ffffff', $c['primary'], $amount);
        }
        $ink[900] = $c['primary'];
        $ink[950] = self::mix($c['primary'], '#000000', .4);
        foreach ($ink as $step => $hex) {
            $vars['--c-ink-' . $step] = self::rgb($hex);
        }

        $accent = $c['accent'];
        $vars['--c-accent'] = self::rgb($accent);
        $vars['--c-accent-soft'] = self::rgb(self::mix('#ffffff', $accent, .11));
        $vars['--c-accent-dark'] = self::rgb(self::mix($accent, '#000000', .22));
        $vars['--c-accent-hover'] = self::rgb(self::mix($accent, '#000000', .16));

        $bg = $c['background'];
        $vars['--c-paper'] = self::rgb($bg);
        $vars['--c-soft'] = self::rgb(self::mix($bg, '#000000', .045));
        $vars['--c-line'] = self::rgb(self::mix($bg, '#000000', .085));

        return $vars;
    }

    /** Bloc <style> à placer dans <head> : seulement si la charte a été modifiée. */
    public static function style(): string
    {
        if (!self::isCustom()) {
            return '';
        }
        $css = '';
        foreach (self::variables() as $name => $value) {
            $css .= $name . ':' . $value . ';';
        }

        return '<style id="theme">html:root{' . $css . '}</style>';
    }

    /** Icône d'onglet aux couleurs de la charte. */
    public static function favicon(): string
    {
        $c = self::colors();
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32"><rect width="32" height="32" rx="8" fill="' . $c['primary'] . '"/>'
            . '<g transform="translate(6 6) scale(.8333)" fill="none" stroke="' . $c['accent'] . '" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">'
            . '<path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></g></svg>';

        return 'data:image/svg+xml,' . rawurlencode($svg);
    }

    /** Contraste WCAG entre deux couleurs (1 à 21). */
    public static function contrast(string $a, string $b): float
    {
        $l1 = self::luminance($a);
        $l2 = self::luminance($b);

        return round((max($l1, $l2) + .05) / (min($l1, $l2) + .05), 2);
    }

    public static function isHex(string $value): bool
    {
        return (bool) preg_match('/^#[0-9a-fA-F]{6}$/', $value);
    }

    /** Mélange : $amount = part de $b (0 → $a, 1 → $b). */
    public static function mix(string $a, string $b, float $amount): string
    {
        [$r1, $g1, $b1] = self::channels($a);
        [$r2, $g2, $b2] = self::channels($b);
        $m = fn ($x, $y) => (int) round($x + ($y - $x) * $amount);

        return sprintf('#%02x%02x%02x', $m($r1, $r2), $m($g1, $g2), $m($b1, $b2));
    }

    private static function rgb(string $hex): string
    {
        return implode(' ', self::channels($hex));
    }

    private static function channels(string $hex): array
    {
        $hex = ltrim($hex, '#');

        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    private static function luminance(string $hex): float
    {
        $lin = array_map(function ($v) {
            $v /= 255;

            return $v <= .03928 ? $v / 12.92 : (($v + .055) / 1.055) ** 2.4;
        }, self::channels($hex));

        return .2126 * $lin[0] + .7152 * $lin[1] + .0722 * $lin[2];
    }
}
