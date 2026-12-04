<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Décrit les textes modifiables depuis l'administration, à partir des
 * fichiers lang/fr/*.php (référence) et lang/en/*.php.
 */
class ContentSchema
{
    /**
     * Rubriques de l'éditeur : slug => [titre, description, icône, clés racines].
     */
    public const GROUPS = [
        'accueil' => ['Accueil', 'Titre principal, liste « une seule adresse », chiffres, blocs de la page d\'accueil.', 'home', ['content.home', 'content.tagline', 'content.description', 'content.hours', 'content.payment']],
        'services' => ['Services', 'Les 12 services : textes, avantages, étapes, documents, avertissements.', 'briefcase', ['content.categories', 'content.services_page', 'content.services', 'content.documents_block']],
        'agence' => ['L’agence & l’équipe', 'Mission, valeurs, histoire, équipe, « pourquoi nous », témoignages.', 'users', ['content.about', 'content.team_page', 'content.why', 'content.testimonials']],
        'offres' => ['Page Offres', 'En-tête et libellés de la page Offres (les offres elles-mêmes se gèrent dans « Offres de voyage »).', 'sun', ['content.offers_page']],
        'rendez-vous' => ['Rendez-vous & test', 'Page « Prendre rendez-vous » et test d’admissibilité Entrée express.', 'calendar', ['content.appointment', 'content.eligibility']],
        'faq' => ['Page FAQ & assistant', 'En-tête de la page FAQ et messages de l’assistant (les questions elles-mêmes se gèrent dans « Questions fréquentes »).', 'message-circle', ['content.faq_page', 'content.chatbot']],
        'articles' => ['Page Conseils', 'En-tête de la page Conseils (les articles eux-mêmes se gèrent dans « Conseils & actualités »).', 'book-open', ['content.blog_page']],
        'contact' => ['Contact & cookies', 'Page contact et bandeau cookies.', 'mail', ['content.contact_page', 'content.cookie_banner']],
        'legal' => ['Pages légales', 'Mentions légales, confidentialité, CGV.', 'shield-check', ['content.legal']],
        'interface' => ['Boutons & formulaires', 'Libellés d\'interface : menu, boutons, champs, messages.', 'layers', ['ui.nav', 'ui.cta', 'ui.whatsapp', 'ui.form', 'ui.labels', 'ui.chatbot', 'ui.request_types']],
    ];

    /** Clés techniques à ne jamais afficher. */
    private const HIDDEN = ['icon', 'form', 'image', 'core', 'keywords', 'action', 'date', 'anchors', 'category', 'featured', 'service', 'url', 'official_url'];

    private const LABELS = [
        'title' => 'Titre', 'title_accent' => 'Titre (2e ligne, en couleur)', 'lead' => 'Introduction', 'body' => 'Texte',
        'intro' => 'Texte d\'introduction', 'nav' => 'Libellé dans le menu', 'badge' => 'Étiquette', 'short' => 'Résumé',
        'disclaimer' => 'Avertissement', 'whatsapp' => 'Message WhatsApp prérempli', 'included' => 'Point inclus',
        'points' => 'Point', 'question' => 'Question', 'answer' => 'Réponse', 'text' => 'Texte', 'name' => 'Nom',
        'meta_title' => 'Titre SEO (onglet du navigateur)', 'meta_description' => 'Description SEO (Google)',
        'eyebrow' => 'Surtitre', 'category' => 'Catégorie', 'excerpt' => 'Extrait', 'route' => 'Trajet', 'service' => 'Service',
        'updated' => 'Date de mise à jour', 'welcome' => 'Message d\'accueil', 'unknown' => 'Réponse quand il ne sait pas',
        'go_to' => 'Bouton « ouvrir la page »', 'tagline' => 'Slogan', 'description' => 'Description générale du site',
        'who' => 'Paragraphe', 'mission' => 'Mission', 'direction' => 'Texte direction', 'group' => 'Texte groupe',
        'partners_lead' => 'Introduction partenaires', 'appointment' => 'Texte rendez-vous', 'good_to_know' => 'Point « bon à savoir »',
        'do' => 'Ce que nous faisons', 'dont' => 'Ce que nous ne faisons pas',
        'benefits' => 'Avantage', 'steps' => 'Étape', 'documents' => 'Document', 'note' => 'Note', 'list' => 'Point',
        'sections' => 'Section', 'role' => 'Fonction', 'bio' => 'Présentation', 'story' => 'Paragraphe', 'values' => 'Valeur',
        'one_address' => 'Ligne', 'ticker' => 'Destination', 'methods' => 'Moyen de paiement', 'label' => 'Libellé',
        'value' => 'Valeur', 'year' => 'Année / précision', 'notes' => 'Note', 'rows' => 'Ligne', 'head' => 'Colonne',
        'success' => 'Message de confirmation', 'submit' => 'Bouton d’envoi',
    ];

    public static function group(string $slug): ?array
    {
        if (!isset(self::GROUPS[$slug])) {
            return null;
        }
        [$title, $description, $icon, $roots] = self::GROUPS[$slug];

        return compact('slug', 'title', 'description', 'icon', 'roots');
    }

    /**
     * Champs d'une rubrique, regroupés par bloc :
     * [ ['heading' => '…', 'fields' => [ ['key','label','fr','en','long'] … ]] … ]
     */
    public static function sections(string $slug): array
    {
        $group = self::group($slug);
        $sections = [];

        foreach ($group['roots'] as $root) {
            [$file, $path] = explode('.', $root, 2);
            $fr = Overrides::defaultText($root, 'fr');
            if ($fr === null) {
                continue;
            }
            $leaves = is_array($fr) ? self::flatten($fr, $path) : [$path => $fr];

            foreach ($leaves as $leafPath => $value) {
                $segments = explode('.', $leafPath);
                if (array_intersect($segments, self::HIDDEN) || !is_string($value)) {
                    continue;
                }
                $key = $file . '.' . $leafPath;
                $blockPath = self::blockPath($segments);
                $sections[$blockPath] ??= ['heading' => self::heading($file, $blockPath), 'fields' => []];
                $sections[$blockPath]['fields'][] = [
                    'key' => $key,
                    'label' => self::label($segments),
                    'long' => mb_strlen($value) > 90 || in_array(end($segments), ['body', 'answer', 'text', 'intro', 'disclaimer'], true),
                ];
            }
        }

        return array_values($sections);
    }

    /** Toutes les clés texte d'une rubrique (pour la sauvegarde). */
    public static function keys(string $slug): array
    {
        $keys = [];
        foreach (self::sections($slug) as $section) {
            foreach ($section['fields'] as $field) {
                $keys[] = $field['key'];
            }
        }

        return $keys;
    }

    private static function flatten(array $array, string $prefix): array
    {
        $out = [];
        foreach ($array as $k => $v) {
            $path = $prefix . '.' . $k;
            if (is_array($v)) {
                $out += self::flatten($v, $path);
            } else {
                $out[$path] = $v;
            }
        }

        return $out;
    }

    /** Bloc = chemin sans la feuille ni les index de liste. */
    private static function blockPath(array $segments): string
    {
        array_pop($segments);
        while (count($segments) > 1 && in_array(end($segments), ['included', 'points', 'who', 'do', 'dont', 'good_to_know', 'benefits', 'documents', 'one_address', 'ticker', 'methods', 'story', 'list', 'notes'], true)) {
            array_pop($segments);
        }
        // Les éléments de liste (faq.0, why.1…) gardent leur index pour former un bloc chacun.
        return implode('.', $segments);
    }

    private const BLOCKS = [
        '' => 'Général', 'home' => "Page d'accueil", 'services_page' => 'Page « Services » (en-tête)',
        'destinations_page' => 'Page « Destinations » (en-tête)', 'business' => 'Page Business Travel (en-tête)',
        'about' => 'Page L’agence', 'blog_page' => 'Page Conseils (en-tête)', 'team_page' => 'Page Notre équipe',
        'contact_page' => 'Page Contact', 'faq_page' => 'Page FAQ (en-tête)', 'offers_page' => 'Page Offres',
        'appointment' => 'Page Prendre rendez-vous', 'eligibility' => 'Test d’admissibilité', 'hours' => 'Horaires',
        'payment' => 'Moyens de paiement', 'categories' => 'Catégories de services', 'documents_block' => 'Bloc « Confidentialité de vos documents »',
        'cookie_banner' => 'Bandeau cookies', 'home.stats' => 'Accueil — chiffres clés', 'home.one_address' => 'Accueil — « Une seule adresse »',
        'home.ticker' => 'Accueil — destinations qui défilent',
        'chatbot' => 'Assistant (chatbot)', 'nav' => 'Menu', 'cta' => 'Boutons', 'whatsapp' => 'Messages WhatsApp',
        'form' => 'Formulaires', 'labels' => 'Libellés divers', 'request_types' => 'Types de demandes',
    ];

    private static function heading(string $file, string $blockPath): string
    {
        if (array_key_exists($blockPath, self::BLOCKS)) {
            return self::BLOCKS[$blockPath];
        }
        $node = Overrides::defaultText($file . '.' . $blockPath, 'fr');
        if (is_array($node)) {
            foreach (['title', 'name', 'question'] as $k) {
                if (!empty($node[$k]) && is_string($node[$k])) {
                    return $node[$k];
                }
            }
        }
        $last = Str::afterLast($blockPath, '.');

        return self::LABELS[$last] ?? Str::headline(str_replace(['_page', '_'], ['', ' '], $last));
    }

    private static function label(array $segments): string
    {
        $last = end($segments);
        if (is_numeric($last)) {
            $parent = $segments[count($segments) - 2] ?? '';
            return (self::LABELS[$parent] ?? Str::headline($parent)) . ' ' . ((int) $last + 1);
        }

        return self::LABELS[$last] ?? Str::headline(str_replace('_', ' ', $last));
    }

    /** Libellés des images modifiables. */
    public static function images(): array
    {
        $out = [
            'logo' => ['label' => 'Logo (PNG/WebP à fond transparent)', 'category' => 'Identité'],
            'hero' => ['label' => 'Accueil — grande image de fond', 'category' => 'Accueil'],
            'canada_flyer' => ['label' => 'Visuel « Destination Canada »', 'category' => 'Accueil'],
            'about' => ['label' => 'Page L’agence', 'category' => 'Pages'],
            'travel' => ['label' => 'Image par défaut des offres sans visuel', 'category' => 'Pages'],
        ];
        foreach (array_keys(config('travel.images.team', [])) as $m) {
            $name = Overrides::defaultText('content.team_page.members.' . $m . '.name', 'fr') ?? $m;
            $out['team.' . $m] = ['label' => $name, 'category' => 'Équipe'];
        }
        foreach (array_keys(config('travel.images.services', [])) as $s) {
            $title = Overrides::defaultText('content.services.' . $s . '.nav', 'fr') ?? $s;
            $out['services.' . $s] = ['label' => $title, 'category' => 'Services'];
        }

        return $out;
    }
}
