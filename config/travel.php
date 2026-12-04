<?php

/*
|--------------------------------------------------------------------------
| LECOSEC TRAVEL'S — paramètres du site
|--------------------------------------------------------------------------
| Seuls les paramètres techniques sont ici. Tous les textes affichés
| (navigation, services, équipe, FAQ, articles…) sont dans
| lang/fr/content.php et lang/en/content.php afin d'être traduits.
*/

return [

    'name' => "LECOSEC TRAVEL'S",

    // Charte graphique (modifiable depuis l'administration > Identité & couleurs).
    // Couleurs reprises de la charte LECOSEC : bleu marine et rouge.
    'theme' => [
        'primary' => '#0d2b6e',
        'accent' => '#e31e24',
        'background' => '#f6f8fc',
    ],

    /*
    | Langues disponibles. La première est la langue par défaut.
    */
    'locales' => [
        'fr' => 'Français',
        'en' => 'English',
    ],
    'default_locale' => 'fr',

    /*
    | WhatsApp Click to Chat : https://wa.me/NUMERO?text=MESSAGE
    | WHATSAPP_NUMBER peut contenir le numéro complet (237678024877) ou le
    | numéro local si WHATSAPP_COUNTRY_CODE est renseigné (+237).
    */
    'whatsapp' => [
        'number' => env('WHATSAPP_NUMBER', '237678024877'),
        'country_code' => env('WHATSAPP_COUNTRY_CODE', '+237'),
    ],

    'contact' => [
        'email' => env('CONTACT_EMAIL', 'contact@lecosec.com'),
        'phone' => env('CONTACT_PHONE', '+237 678 99 23 69'),
        'phone2' => env('CONTACT_PHONE_2', '+237 678 02 48 77'),
        'address' => env('CONTACT_ADDRESS', 'Bonamoussadi, Douala – Cameroun'),
        // Adresse qui reçoit les notifications de nouvelles demandes.
        'notify' => env('REQUESTS_NOTIFY_EMAIL', env('CONTACT_EMAIL', 'contact@lecosec.com')),
    ],

    /*
    | Horaires d'ouverture (utilisés aussi par la prise de rendez-vous).
    | Jours : 1 = lundi … 7 = dimanche.
    */
    'hours' => [
        'days' => [1, 2, 3, 4, 5, 6],
        'open' => '08:00',
        'close' => '17:00',
        'slot_minutes' => 30,
        'booking_weeks' => 8,
    ],

    /*
    | Informations légales (mentions légales, CGV, pied de page).
    */
    'legal' => [
        'company' => 'ETS LEZOUNE CONSULTING SERVICE AND CORPORATION TRAVEL',
        'rccm' => 'CM-DLA-01-2024-A10-00242',
        'rccm_date' => '18 janvier 2024',
        'niu' => 'P012416369496N',
        'director' => 'Zounedou Mfouayie',
        'host' => 'Hostinger',
        'host_url' => 'https://www.hostinger.fr',
    ],

    /*
    | Réseaux sociaux : laisser vide pour masquer l'icône.
    */
    'social' => [
        'facebook' => env('SOCIAL_FACEBOOK', 'https://www.facebook.com/lecosectravels'),
        'instagram' => env('SOCIAL_INSTAGRAM', 'https://www.instagram.com/lecosec.travels'),
        'tiktok' => env('SOCIAL_TIKTOK', 'https://www.tiktok.com/@lecosec.travels'),
        'linkedin' => env('SOCIAL_LINKEDIN', ''),
    ],

    /*
    | Visuels (indépendants de la langue), tous remplaçables depuis
    | l'administration > Images. Chemins « /images/… » = fichiers du site.
    */
    'images' => [
        'logo' => '/images/lecosec/logo.webp',
        'hero' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=1400&q=75&auto=format&fit=crop',
        'about' => 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?w=1400&q=75&auto=format&fit=crop',
        'canada' => 'https://images.unsplash.com/photo-1503614472-8c93d56e92ce?w=1400&q=75&auto=format&fit=crop',
        'canada_flyer' => '/images/lecosec/flyer-canada.webp',
        'travel' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1400&q=75&auto=format&fit=crop',
        'office' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?w=1400&q=75&auto=format&fit=crop',
        'services' => [
            'residence-permanente-entree-express' => 'https://images.unsplash.com/photo-1503614472-8c93d56e92ce?w=1400&q=75&auto=format&fit=crop',
            'analyse-et-evaluation-du-profil' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?w=1400&q=75&auto=format&fit=crop',
            'visa-visiteur-canada' => 'https://images.unsplash.com/photo-1519832979-6fa011b87667?w=1400&q=75&auto=format&fit=crop',
            'permis-etudes-canada' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1400&q=75&auto=format&fit=crop',
            'permis-travail-canada' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=1400&q=75&auto=format&fit=crop',
            'preuves-de-fonds' => 'https://images.unsplash.com/photo-1501504905252-473c47e087f8?w=1400&q=75&auto=format&fit=crop',
            'tests-de-langue-tcf-tef-dalf' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=1400&q=75&auto=format&fit=crop',
            'circuits-touristiques-et-sejours' => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?w=1400&q=75&auto=format&fit=crop',
            'billets-d-avion' => 'https://images.unsplash.com/photo-1530521954074-e64f6810b32d?w=1400&q=75&auto=format&fit=crop',
            'assistance-visa' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=1400&q=75&auto=format&fit=crop',
            'reservations-hotelieres' => 'https://images.unsplash.com/photo-1518684079-3c830dcef090?w=1400&q=75&auto=format&fit=crop',
            'conseils-et-accompagnement' => 'https://images.unsplash.com/photo-1511632765486-a01980e01a18?w=1400&q=75&auto=format&fit=crop',
        ],
        'team' => [
            'zounedou' => '/images/lecosec/team-zounedou.webp',
            'fadilatou' => '/images/lecosec/team-fadilatou.webp',
            'franky' => '/images/lecosec/team-franky.webp',
            'claudia' => '/images/lecosec/team-claudia.webp',
        ],
        'blog' => [
            'billet-d-avion-bien-choisir-son-vol' => 'https://images.unsplash.com/photo-1530521954074-e64f6810b32d?w=1400&q=75&auto=format&fit=crop',
            'refus-de-visa-que-faire' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=1400&q=75&auto=format&fit=crop',
            'biometrie-canada' => 'https://images.unsplash.com/photo-1556761175-b413da4baf72?w=1400&q=75&auto=format&fit=crop',
            'entree-express-maximiser-son-score' => 'https://images.unsplash.com/photo-1503614472-8c93d56e92ce?w=1400&q=75&auto=format&fit=crop',
            'visa-visiteur-canada-documents' => 'https://images.unsplash.com/photo-1519832979-6fa011b87667?w=1400&q=75&auto=format&fit=crop',
            'permis-d-etudes-canada-etapes' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?w=1400&q=75&auto=format&fit=crop',
            'preuve-de-fonds-canada' => 'https://images.unsplash.com/photo-1501504905252-473c47e087f8?w=1400&q=75&auto=format&fit=crop',
            'tcf-canada-preparation' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=1400&q=75&auto=format&fit=crop',
        ],
    ],

    /*
    | Types de demandes acceptés par le formulaire (clé => formulaire utilisé).
    | Les clés de services correspondent aux pages /services/{clé}.
    */
    'request_types' => [
        'contact' => 'general',
        'rendez-vous' => 'appointment',
        'offre' => 'trip',
        'residence-permanente-entree-express' => 'immigration',
        'analyse-et-evaluation-du-profil' => 'immigration',
        'visa-visiteur-canada' => 'visa',
        'permis-etudes-canada' => 'general',
        'permis-travail-canada' => 'general',
        'preuves-de-fonds' => 'general',
        'tests-de-langue-tcf-tef-dalf' => 'tcf',
        'circuits-touristiques-et-sejours' => 'trip',
        'billets-d-avion' => 'flights',
        'assistance-visa' => 'visa',
        'reservations-hotelieres' => 'trip',
        'conseils-et-accompagnement' => 'general',
    ],

    /*
    | Anti-spam : nombre maximal d'envois par IP et fenêtre (secondes).
    */
    'rate_limit' => [
        'max' => 5,
        'decay' => 600,
    ],

];
