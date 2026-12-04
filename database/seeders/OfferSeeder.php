<?php

namespace Database\Seeders;

use App\Models\Offer;
use Illuminate\Database\Seeder;

/**
 * Offres reprises du site lecosec.com (décembre 2026).
 * Prix « à partir de », fournis par le client : à confirmer avant publication.
 * Relançable sans doublon : chaque offre est identifiée par son slug.
 *
 *   php artisan db:seed --class=OfferSeeder
 */
class OfferSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->offers() as $i => $offer) {
            Offer::updateOrCreate(['slug' => $offer['slug']], $offer + ['sort' => ($i + 1) * 10, 'published' => true]);
        }
    }

    private function offers(): array
    {
        $tripFr = ['Vol aller-retour', 'Hébergement', 'Visites guidées', 'Transferts', 'Repas selon le programme', 'Assistance'];
        $tripEn = ['Return flight', 'Accommodation', 'Guided visits', 'Transfers', 'Meals as per programme', 'Assistance'];
        $stayFr = ['Hôtel', 'Transport', 'Visites touristiques', 'Repas'];
        $stayEn = ['Hotel', 'Transport', 'Sightseeing', 'Meals'];

        $hurghada = function (string $slug, string $cityFr, string $cityEn, string $datesFr, string $datesEn, string $child, string $adult, bool $noel, string $start, string $end, int $from) {
            $titleFr = 'Hurghada en famille' . ($noel ? ' — Noël' : '') . ' — départ ' . $cityFr;
            $titleEn = 'Hurghada family holiday' . ($noel ? ' — Christmas' : '') . ' — from ' . $cityEn;

            return [
                'slug' => $slug,
                'category' => 'sejour',
                'image' => '/images/lecosec/offre-' . $slug . '.webp',
                'price_from' => $from,
                'starts_at' => $start,
                'ends_at' => $end,
                'available_until' => $start,
                'content' => [
                    'fr' => [
                        'title' => $titleFr,
                        'summary' => 'Une semaine en famille au bord de la mer Rouge, en Égypte : vols, visa, hôtel 4* avec petit-déjeuner et activités inclus.',
                        'destination' => 'Hurghada, Égypte',
                        'departure' => $cityFr,
                        'duration' => '7 jours',
                        'dates' => $datesFr,
                        'price' => $child . ' FCFA (enfant) · ' . $adult . ' FCFA (adulte)',
                        'price_note' => 'Prix par personne, à partir de.',
                        'included' => [
                            'Vol aller-retour Egyptair ou similaire',
                            'Navette aéroport',
                            'Visa pour l’Égypte',
                            'Hôtel MINAMARK RESORT & SPA 4* (familles et couples uniquement) ou similaire, avec petit-déjeuner',
                        ],
                        'highlights' => [
                            'Journée sur l’île d’Orange : snorkeling et Banana Boat',
                            'Safari dans le désert et visite d’un village bédouin',
                            'Baignade avec les dauphins',
                        ],
                        'documents' => ['Passeport valide au moins 6 mois après le retour'],
                        'notes' => ['Places limitées, soumises à disponibilité au moment de la confirmation.'],
                    ],
                    'en' => [
                        'title' => $titleEn,
                        'summary' => 'A family week by the Red Sea in Egypt: flights, visa, 4* hotel with breakfast and activities included.',
                        'destination' => 'Hurghada, Egypt',
                        'departure' => $cityEn,
                        'duration' => '7 days',
                        'dates' => $datesEn,
                        'price' => 'XAF ' . $child . ' (child) · XAF ' . $adult . ' (adult)',
                        'price_note' => 'Per person, from.',
                        'included' => [
                            'Return flight with Egyptair or similar',
                            'Airport shuttle',
                            'Egypt visa',
                            'MINAMARK RESORT & SPA 4* (families and couples only) or similar, with breakfast',
                        ],
                        'highlights' => [
                            'A day on Orange Island: snorkelling and banana boat',
                            'Desert safari and visit to a Bedouin village',
                            'Swimming with dolphins',
                        ],
                        'documents' => ['Passport valid at least 6 months after return'],
                        'notes' => ['Limited places, subject to availability at the time of confirmation.'],
                    ],
                ],
            ];
        };

        return [
            [
                'slug' => 'visa-tourisme-dubai',
                'category' => 'visa',
                'image' => '/images/lecosec/offre-dubai.webp',
                'price_from' => 165990,
                'available_until' => null,
                'content' => [
                    'fr' => [
                        'title' => 'Visa tourisme Dubaï — offre promotionnelle',
                        'summary' => 'Obtenez votre visa touristique pour Dubaï au meilleur prix, avec un accompagnement complet pour votre demande.',
                        'destination' => 'Dubaï, Émirats arabes unis',
                        'departure' => 'Douala',
                        'duration' => null,
                        'dates' => null,
                        'price' => '165 990 FCFA',
                        'price_note' => 'À partir de, par personne.',
                        'included' => ['Constitution et dépôt de la demande de visa touristique', 'Suivi jusqu’à la décision'],
                        'highlights' => ['Ses monuments emblématiques', 'Ses activités de loisirs', 'Une destination moderne et sûre'],
                        'documents' => ['Passeport (copie)', 'Carte nationale d’identité (copie)', 'Acte de naissance (copie)'],
                        'notes' => ['Aucun visa n’est garanti : la décision appartient aux autorités émiriennes.'],
                    ],
                    'en' => [
                        'title' => 'Dubai tourist visa — special offer',
                        'summary' => 'Get your Dubai tourist visa at the best price, with full support for your application.',
                        'destination' => 'Dubai, United Arab Emirates',
                        'departure' => 'Douala',
                        'duration' => null,
                        'dates' => null,
                        'price' => 'XAF 165,990',
                        'price_note' => 'From, per person.',
                        'included' => ['Preparing and filing the tourist visa application', 'Follow-up until the decision'],
                        'highlights' => ['Its iconic landmarks', 'Its leisure activities', 'A modern and safe destination'],
                        'documents' => ['Passport (copy)', 'National ID card (copy)', 'Birth certificate (copy)'],
                        'notes' => ['No visa is guaranteed: the decision belongs to the UAE authorities.'],
                    ],
                ],
            ],
            $hurghada('hurghada-abidjan', 'Abidjan', 'Abidjan', 'Du 29 décembre 2026 au 4 janvier 2027', '29 December 2026 to 4 January 2027', '1 449 000', '1 699 000', false, '2026-12-29', '2027-01-04', 1449000),
            $hurghada('hurghada-yaounde', 'Yaoundé', 'Yaoundé', 'Du 29 décembre 2026 au 4 janvier 2027', '29 December 2026 to 4 January 2027', '1 409 000', '1 539 000', false, '2026-12-29', '2027-01-04', 1409000),
            $hurghada('hurghada-douala', 'Douala', 'Douala', 'Du 29 décembre 2026 au 4 janvier 2027', '29 December 2026 to 4 January 2027', '1 439 000', '1 619 000', false, '2026-12-29', '2027-01-04', 1439000),
            $hurghada('hurghada-noel-yaounde', 'Yaoundé', 'Yaoundé', 'Du 22 au 29 décembre 2026', '22 to 29 December 2026', '1 369 000', '1 499 000', true, '2026-12-22', '2026-12-29', 1369000),
            $hurghada('hurghada-noel-douala', 'Douala', 'Douala', 'Du 22 au 29 décembre 2026', '22 to 29 December 2026', '1 389 000', '1 519 000', true, '2026-12-22', '2026-12-29', 1389000),
            [
                'slug' => 'thailande-nouvel-an',
                'category' => 'circuit',
                'image' => '/images/lecosec/offre-thailande.webp',
                'price_from' => 429500,
                'starts_at' => '2026-12-20', 'ends_at' => '2027-01-03', 'available_until' => '2026-12-20',
                'content' => [
                    'fr' => [
                        'title' => 'Thaïlande — Welcome the New Year',
                        'summary' => 'Fêtez le Nouvel An en Thaïlande : Bangkok, ses temples et ses marchés, puis les plages de Pattaya.',
                        'destination' => 'Bangkok et Pattaya, Thaïlande', 'departure' => 'Douala',
                        'duration' => null, 'dates' => 'Du 20 décembre 2026 au 3 janvier 2027',
                        'price' => '429 500 FCFA (684 USD)', 'price_note' => 'À partir de, par personne.',
                        'included' => $tripFr, 'highlights' => ['Bangkok', 'Pattaya'],
                        'documents' => ['Passeport valide au moins 6 mois après le retour'], 'notes' => [],
                    ],
                    'en' => [
                        'title' => 'Thailand — Welcome the New Year',
                        'summary' => 'Celebrate New Year in Thailand: Bangkok, its temples and markets, then the beaches of Pattaya.',
                        'destination' => 'Bangkok and Pattaya, Thailand', 'departure' => 'Douala',
                        'duration' => null, 'dates' => '20 December 2026 to 3 January 2027',
                        'price' => 'XAF 429,500 (USD 684)', 'price_note' => 'From, per person.',
                        'included' => $tripEn, 'highlights' => ['Bangkok', 'Pattaya'],
                        'documents' => ['Passport valid at least 6 months after return'], 'notes' => [],
                    ],
                ],
            ],
            [
                'slug' => 'turquie-istanbul-cappadoce',
                'category' => 'circuit',
                'image' => '/images/lecosec/offre-turquie.webp',
                'price_from' => 332500,
                'starts_at' => '2026-12-20', 'ends_at' => '2026-12-28', 'available_until' => '2026-12-20',
                'content' => [
                    'fr' => [
                        'title' => 'Turquie — partez à la découverte',
                        'summary' => 'D’Istanbul aux paysages lunaires de la Cappadoce : un circuit entre histoire et nature.',
                        'destination' => 'Istanbul et Cappadoce, Turquie', 'departure' => 'Douala',
                        'duration' => null, 'dates' => 'Du 20 au 28 décembre 2026',
                        'price' => '332 500 FCFA (522 USD)', 'price_note' => 'À partir de, par personne.',
                        'included' => $tripFr, 'highlights' => ['Istanbul', 'Cappadoce'],
                        'documents' => ['Passeport valide au moins 6 mois après le retour', 'Visa, si nécessaire'], 'notes' => [],
                    ],
                    'en' => [
                        'title' => 'Turkey — go exploring',
                        'summary' => 'From Istanbul to the lunar landscapes of Cappadocia: a tour between history and nature.',
                        'destination' => 'Istanbul and Cappadocia, Turkey', 'departure' => 'Douala',
                        'duration' => null, 'dates' => '20 to 28 December 2026',
                        'price' => 'XAF 332,500 (USD 522)', 'price_note' => 'From, per person.',
                        'included' => $tripEn, 'highlights' => ['Istanbul', 'Cappadocia'],
                        'documents' => ['Passport valid at least 6 months after return', 'Visa, if required'], 'notes' => [],
                    ],
                ],
            ],
            [
                'slug' => 'singapour-lion-city',
                'category' => 'circuit',
                'image' => '/images/lecosec/offre-singapour.webp',
                'price_from' => 606000,
                'starts_at' => '2026-12-20', 'ends_at' => '2027-01-03', 'available_until' => '2026-12-20',
                'content' => [
                    'fr' => [
                        'title' => 'Singapour — découvrez la Lion City',
                        'summary' => 'Marina Bay, Gardens by the Bay et une ville futuriste à vivre pendant les fêtes.',
                        'destination' => 'Singapour', 'departure' => 'Douala',
                        'duration' => null, 'dates' => 'Du 20 décembre 2026 au 3 janvier 2027',
                        'price' => '606 000 FCFA (979 USD)', 'price_note' => 'À partir de, par personne.',
                        'included' => $tripFr, 'highlights' => ['Marina Bay', 'Gardens by the Bay'],
                        'documents' => ['Passeport valide au moins 6 mois après le retour'], 'notes' => [],
                    ],
                    'en' => [
                        'title' => 'Singapore — discover the Lion City',
                        'summary' => 'Marina Bay, Gardens by the Bay and a futuristic city to enjoy over the holidays.',
                        'destination' => 'Singapore', 'departure' => 'Douala',
                        'duration' => null, 'dates' => '20 December 2026 to 3 January 2027',
                        'price' => 'XAF 606,000 (USD 979)', 'price_note' => 'From, per person.',
                        'included' => $tripEn, 'highlights' => ['Marina Bay', 'Gardens by the Bay'],
                        'documents' => ['Passport valid at least 6 months after return'], 'notes' => [],
                    ],
                ],
            ],
            [
                'slug' => 'seychelles-rivages-turquoise',
                'category' => 'sejour',
                'image' => '/images/lecosec/offre-seychelles.webp',
                'price_from' => 1480600,
                'starts_at' => '2026-12-21', 'ends_at' => '2026-12-28', 'available_until' => '2026-12-21',
                'content' => [
                    'fr' => [
                        'title' => 'Seychelles — rivages turquoise',
                        'summary' => 'Plages de sable blanc et eaux turquoise : un séjour de rêve dans l’océan Indien.',
                        'destination' => 'Seychelles', 'departure' => null,
                        'duration' => '4 nuits / 5 jours', 'dates' => 'Du 21 au 28 décembre 2026',
                        'price' => '1 480 600 FCFA', 'price_note' => 'À partir de, par personne.',
                        'included' => ['Repas', 'Hôtel', 'Transport', 'Tourisme'], 'highlights' => [],
                        'documents' => ['Passeport valide au moins 6 mois après le retour'],
                        'notes' => ['Toutes les chambres disposent de 2 lits.'],
                    ],
                    'en' => [
                        'title' => 'Seychelles — turquoise shores',
                        'summary' => 'White sand beaches and turquoise water: a dream holiday in the Indian Ocean.',
                        'destination' => 'Seychelles', 'departure' => null,
                        'duration' => '4 nights / 5 days', 'dates' => '21 to 28 December 2026',
                        'price' => 'XAF 1,480,600', 'price_note' => 'From, per person.',
                        'included' => ['Meals', 'Hotel', 'Transport', 'Sightseeing'], 'highlights' => [],
                        'documents' => ['Passport valid at least 6 months after return'],
                        'notes' => ['All rooms have 2 beds.'],
                    ],
                ],
            ],
            [
                'slug' => 'zanzibar-saison-des-fetes',
                'category' => 'sejour',
                'image' => '/images/lecosec/offre-zanzibar.webp',
                'price_from' => 398000,
                'starts_at' => '2026-12-21', 'ends_at' => '2026-12-28', 'available_until' => '2026-12-21',
                'content' => [
                    'fr' => [
                        'title' => 'Zanzibar — saison des fêtes',
                        'summary' => 'Passez les fêtes à Zanzibar : plages blanches, bancs de sable et îles paisibles.',
                        'destination' => 'Zanzibar, Tanzanie', 'departure' => null,
                        'duration' => '4 nuits / 5 jours', 'dates' => 'Du 21 au 28 décembre 2026',
                        'price' => '398 000 FCFA', 'price_note' => 'À partir de, par personne.',
                        'included' => ['Repas', 'Hôtel', 'Transferts', 'Tourisme'],
                        'highlights' => ['Snorkeling', 'Bancs de sable', 'Îles paisibles', 'Dauphins', 'Plages de sable blanc'],
                        'documents' => ['Passeport valide au moins 6 mois après le retour', 'Carnet de vaccination'], 'notes' => [],
                    ],
                    'en' => [
                        'title' => 'Zanzibar — festive season',
                        'summary' => 'Spend the holidays in Zanzibar: white beaches, sandbanks and peaceful islands.',
                        'destination' => 'Zanzibar, Tanzania', 'departure' => null,
                        'duration' => '4 nights / 5 days', 'dates' => '21 to 28 December 2026',
                        'price' => 'XAF 398,000', 'price_note' => 'From, per person.',
                        'included' => ['Meals', 'Hotel', 'Transfers', 'Sightseeing'],
                        'highlights' => ['Snorkelling', 'Sandbanks', 'Peaceful islands', 'Dolphins', 'White sand beaches'],
                        'documents' => ['Passport valid at least 6 months after return', 'Vaccination card'], 'notes' => [],
                    ],
                ],
            ],
            [
                'slug' => 'zambie-sejour-relaxant',
                'category' => 'sejour',
                'image' => '/images/lecosec/offre-zambie.webp',
                'price_from' => 452100,
                'starts_at' => '2027-01-04', 'ends_at' => '2027-12-31', 'available_until' => '2027-12-31',
                'content' => [
                    'fr' => [
                        'title' => 'Zambie — séjour relaxant',
                        'summary' => 'Un séjour nature et détente en Zambie, à réserver tout au long de l’année 2027.',
                        'destination' => 'Zambie', 'departure' => null,
                        'duration' => '4 nuits / 5 jours', 'dates' => 'Du 4 janvier au 31 décembre 2027',
                        'price' => '452 100 FCFA', 'price_note' => 'À partir de, par personne en chambre double ou twin.',
                        'included' => $stayFr, 'highlights' => [],
                        'documents' => ['Passeport valide au moins 6 mois après le retour'], 'notes' => [],
                    ],
                    'en' => [
                        'title' => 'Zambia — relaxing stay',
                        'summary' => 'A nature and relaxation stay in Zambia, bookable throughout 2027.',
                        'destination' => 'Zambia', 'departure' => null,
                        'duration' => '4 nights / 5 days', 'dates' => '4 January to 31 December 2027',
                        'price' => 'XAF 452,100', 'price_note' => 'From, per person in a double or twin room.',
                        'included' => $stayEn, 'highlights' => [],
                        'documents' => ['Passport valid at least 6 months after return'], 'notes' => [],
                    ],
                ],
            ],
            [
                'slug' => 'maldives-perle-ocean-indien',
                'category' => 'sejour',
                'image' => '/images/lecosec/offre-maldives.webp',
                'price_from' => 1586000,
                'starts_at' => '2026-12-29', 'ends_at' => '2027-01-03', 'available_until' => '2026-12-29',
                'content' => [
                    'fr' => [
                        'title' => 'Maldives — la perle de l’océan Indien',
                        'summary' => 'Commencez 2027 aux Maldives : lagons, plages et détente absolue.',
                        'destination' => 'Maldives', 'departure' => null,
                        'duration' => '4 nuits / 5 jours', 'dates' => 'Du 29 décembre 2026 au 3 janvier 2027',
                        'price' => '1 586 000 FCFA', 'price_note' => 'À partir de, par personne.',
                        'included' => ['Hôtel', 'Transport', 'Visites', 'Repas'], 'highlights' => [],
                        'documents' => ['Passeport valide au moins 6 mois après le retour'], 'notes' => [],
                    ],
                    'en' => [
                        'title' => 'Maldives — pearl of the Indian Ocean',
                        'summary' => 'Start 2027 in the Maldives: lagoons, beaches and total relaxation.',
                        'destination' => 'Maldives', 'departure' => null,
                        'duration' => '4 nights / 5 days', 'dates' => '29 December 2026 to 3 January 2027',
                        'price' => 'XAF 1,586,000', 'price_note' => 'From, per person.',
                        'included' => ['Hotel', 'Transport', 'Visits', 'Meals'], 'highlights' => [],
                        'documents' => ['Passport valid at least 6 months after return'], 'notes' => [],
                    ],
                ],
            ],
            [
                'slug' => 'maroc-agadir',
                'category' => 'sejour',
                'image' => '/images/lecosec/offre-maroc.webp',
                'price_from' => 616000,
                'starts_at' => '2026-12-29', 'ends_at' => '2027-01-03', 'available_until' => '2026-12-29',
                'content' => [
                    'fr' => [
                        'title' => 'Maroc — excursion à Agadir',
                        'summary' => 'Soleil d’hiver, plages et souks : le Nouvel An à Agadir.',
                        'destination' => 'Agadir, Maroc', 'departure' => null,
                        'duration' => '3 nuits / 4 jours', 'dates' => 'Du 29 décembre 2026 au 3 janvier 2027',
                        'price' => '616 000 FCFA', 'price_note' => 'À partir de, par personne.',
                        'included' => $stayFr, 'highlights' => [],
                        'documents' => ['Passeport valide au moins 6 mois après le retour', 'Visa, si nécessaire'],
                        'notes' => ['Toutes les chambres disposent de 2 lits.'],
                    ],
                    'en' => [
                        'title' => 'Morocco — Agadir getaway',
                        'summary' => 'Winter sun, beaches and souks: New Year in Agadir.',
                        'destination' => 'Agadir, Morocco', 'departure' => null,
                        'duration' => '3 nights / 4 days', 'dates' => '29 December 2026 to 3 January 2027',
                        'price' => 'XAF 616,000', 'price_note' => 'From, per person.',
                        'included' => $stayEn, 'highlights' => [],
                        'documents' => ['Passport valid at least 6 months after return', 'Visa, if required'],
                        'notes' => ['All rooms have 2 beds.'],
                    ],
                ],
            ],
            [
                'slug' => 'kenya-noel-safari',
                'category' => 'sejour',
                'image' => '/images/lecosec/offre-kenya.webp',
                'price_from' => 543000,
                'available_until' => null,
                'content' => [
                    'fr' => [
                        'title' => 'Kenya — Noël en safari',
                        'summary' => 'Vivez un Noël inoubliable au Kenya, au rythme des safaris.',
                        'destination' => 'Kenya', 'departure' => null,
                        'duration' => '3 nuits / 4 jours', 'dates' => 'Dates sur demande',
                        'price' => '543 000 FCFA', 'price_note' => 'À partir de, par personne.',
                        'included' => ['Repas', 'Hôtel', 'Transferts', 'Tourisme'], 'highlights' => ['Safari'],
                        'documents' => ['Passeport valide au moins 6 mois après le retour', 'Carnet de vaccination'],
                        'notes' => ['Toutes les chambres disposent de 2 lits.'],
                    ],
                    'en' => [
                        'title' => 'Kenya — Christmas safari',
                        'summary' => 'Enjoy an unforgettable Christmas in Kenya, on safari.',
                        'destination' => 'Kenya', 'departure' => null,
                        'duration' => '3 nights / 4 days', 'dates' => 'Dates on request',
                        'price' => 'XAF 543,000', 'price_note' => 'From, per person.',
                        'included' => ['Meals', 'Hotel', 'Transfers', 'Sightseeing'], 'highlights' => ['Safari'],
                        'documents' => ['Passport valid at least 6 months after return', 'Vaccination card'],
                        'notes' => ['All rooms have 2 beds.'],
                    ],
                ],
            ],
            [
                'slug' => 'malaisie-escapade-nouvel-an',
                'category' => 'sejour',
                'image' => '/images/lecosec/offre-malaisie.webp',
                'price_from' => 157000,
                'starts_at' => '2026-12-29', 'ends_at' => '2027-01-03', 'available_until' => '2026-12-29',
                'content' => [
                    'fr' => [
                        'title' => 'Malaisie — escapade du Nouvel An',
                        'summary' => 'Une escapade en Malaisie pour passer le cap de la nouvelle année.',
                        'destination' => 'Malaisie', 'departure' => null,
                        'duration' => '3 nuits / 4 jours', 'dates' => 'Du 29 décembre 2026 au 3 janvier 2027',
                        'price' => '157 000 FCFA', 'price_note' => 'À partir de, par personne.',
                        'included' => $stayFr, 'highlights' => [],
                        'documents' => ['Passeport valide au moins 6 mois après le retour'],
                        'notes' => ['Offre applicable uniquement à nos partenaires enregistrés.'],
                    ],
                    'en' => [
                        'title' => 'Malaysia — New Year getaway',
                        'summary' => 'A getaway in Malaysia to see in the new year.',
                        'destination' => 'Malaysia', 'departure' => null,
                        'duration' => '3 nights / 4 days', 'dates' => '29 December 2026 to 3 January 2027',
                        'price' => 'XAF 157,000', 'price_note' => 'From, per person.',
                        'included' => $stayEn, 'highlights' => [],
                        'documents' => ['Passport valid at least 6 months after return'],
                        'notes' => ['Offer only available to our registered partners.'],
                    ],
                ],
            ],
            [
                'slug' => 'promotions-vols-decembre-2026',
                'category' => 'vols',
                'image' => 'https://images.unsplash.com/photo-1436491865332-7a61a109cc05?w=1200&q=75&auto=format&fit=crop',
                'price_from' => 296042,
                'starts_at' => '2026-12-02', 'ends_at' => '2026-12-05', 'available_until' => '2026-12-05',
                'content' => [
                    'fr' => [
                        'title' => 'Promotions vols — décembre 2026',
                        'summary' => 'Des tarifs aller simple vers Paris au départ de Douala et Yaoundé, et des vols depuis Douala vers Zanzibar, les Maldives et la Malaisie.',
                        'destination' => 'Paris, Zanzibar, Maldives, Malaisie', 'departure' => 'Douala et Yaoundé',
                        'duration' => null, 'dates' => 'Départs du 2 au 5 décembre 2026',
                        'price' => '296 042 FCFA', 'price_note' => 'À partir de, aller simple.',
                        'included' => ['Billet d’avion aller simple'],
                        'highlights' => [
                            'Douala – Paris : 299 570 FCFA (2, 4 et 5 décembre)',
                            'Yaoundé – Paris : 416 220 FCFA (2 décembre), 299 570 FCFA (4 décembre), 296 042 FCFA (5 décembre)',
                            'Douala – Zanzibar : 544 620 FCFA',
                            'Douala – Maldives : 1 206 020 FCFA',
                            'Douala – Malaisie : 1 364 620 FCFA',
                        ],
                        'documents' => ['Passeport (le nom doit correspondre exactement au billet)', 'Visa, si la destination l’exige'],
                        'notes' => ['Tarifs aller simple, soumis à disponibilité et aux conditions de la compagnie.'],
                    ],
                    'en' => [
                        'title' => 'Flight deals — December 2026',
                        'summary' => 'One-way fares to Paris from Douala and Yaoundé, and flights from Douala to Zanzibar, the Maldives and Malaysia.',
                        'destination' => 'Paris, Zanzibar, Maldives, Malaysia', 'departure' => 'Douala and Yaoundé',
                        'duration' => null, 'dates' => 'Departures 2 to 5 December 2026',
                        'price' => 'XAF 296,042', 'price_note' => 'From, one way.',
                        'included' => ['One-way flight ticket'],
                        'highlights' => [
                            'Douala – Paris: XAF 299,570 (2, 4 and 5 December)',
                            'Yaoundé – Paris: XAF 416,220 (2 December), XAF 299,570 (4 December), XAF 296,042 (5 December)',
                            'Douala – Zanzibar: XAF 544,620',
                            'Douala – Maldives: XAF 1,206,020',
                            'Douala – Malaysia: XAF 1,364,620',
                        ],
                        'documents' => ['Passport (the name must match the ticket exactly)', 'Visa, if the destination requires one'],
                        'notes' => ['One-way fares, subject to availability and airline conditions.'],
                    ],
                ],
            ],
        ];
    }
}
