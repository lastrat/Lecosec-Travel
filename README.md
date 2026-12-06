# LECOSEC TRAVEL'S — Immigration Canada · Voyages · Visas

Site vitrine Laravel 10 (Blade + Tailwind + Alpine.js), bilingue français / anglais
(français par défaut), refonte de lecosec.com. Voir `Project Guide.md` pour le cahier des charges.

## Installation

```bash
composer install
cp .env.example .env        # puis renseigner DB_*, WHATSAPP_*, CONTACT_*, MAIL_*
php artisan key:generate
php artisan migrate
php artisan db:seed                       # offres, 8 articles et 17 questions FAQ d'origine (relançable sans écraser les modifications)
php artisan storage:link
npm install && npm run build
```

Premier administrateur : ouvrir `/admin/register` (désactivé dès qu'un compte existe).

## Déploiement

```bash
composer install --no-dev --optimize-autoloader
npm ci && npm run build
php artisan migrate --force
php artisan config:cache && php artisan route:cache && php artisan view:cache
```

Mettre `APP_ENV=production`, `APP_DEBUG=false` et `APP_URL` avec le vrai domaine
(utilisé par `/sitemap.xml` et `/robots.txt`, générés dynamiquement).

## Pages

| Page | URL |
|---|---|
| Accueil | `/` |
| L'agence · Notre équipe | `/l-agence`, `/notre-equipe` |
| Services (immigration Canada + voyages) | `/nos-services`, `/services/{slug}` |
| Offres de voyage | `/offres`, `/offres/{slug}` (filtre `?categorie=`) |
| Conseils (articles) | `/conseils`, `/conseils/{slug}` |
| FAQ (recherche) | `/questions-frequentes` |
| Test d'admissibilité Entrée express (indicatif, /100) | `/test-admissibilite-entree-express` |
| Prise de rendez-vous (lun.–sam., 8 h–16 h 30) | `/prendre-rendez-vous` |
| Contact | `/contact` |
| Mentions légales, confidentialité, CGV | `/mentions-legales`, `/politique-de-confidentialite`, `/conditions-generales-de-vente` |

Les anciennes adresses (ancien site WordPress lecosec.com et ancienne structure Ftravel)
sont redirigées en 301 dans `routes/web.php`, pour conserver le référencement.

## Où modifier quoi

| Élément | Fichier |
|---|---|
| Textes du site (services, équipe, pages légales, messages de l'assistant) | `lang/fr/content.php` et `lang/en/content.php` (mêmes clés) |
| Libellés d'interface (boutons, formulaires) | `lang/fr/ui.php`, `lang/en/ui.php` |
| WhatsApp, coordonnées, réseaux, images, types de demandes, anti-spam | `config/travel.php` + `.env` |
| Offres de voyage | Administration → Offres de voyage (table `offers`) |
| Articles (conseils & actualités) | Administration → Conseils & actualités (table `posts`) |
| FAQ (page FAQ, accueil, assistant) | Administration → Questions fréquentes (table `faqs`) |
| Témoignages (accueil, page L'agence) | Administration → Témoignages (table `testimonials`) |
| Menu | généré automatiquement à partir du contenu (`app/Support/Site.php`) |

Les fichiers ci-dessus contiennent les **valeurs d'origine**. L'administration peut les
surcharger sans toucher au code (table `site_overrides`) ; vider un champ ou cliquer
« Texte d'origine » supprime la surcharge.

## Langues

Le visiteur change de langue via `/langue/fr` ou `/langue/en` (sélecteur dans le header,
le menu mobile et le footer). Le choix est mémorisé en session et en cookie.

## Formulaires

Validation client (HTML5) et serveur (`app/Http/Requests/ServiceRequestRequest.php`),
honeypot, limite de 5 envois / 10 min par IP. Les demandes (y compris rendez-vous et
demandes d'offre) sont consultables dans `/admin`. Si le SMTP n'est pas configuré,
l'erreur est journalisée sans être montrée au visiteur.

## Administration (`/admin`)

| Rubrique | Rôle |
|---|---|
| Tableau de bord | demandes à traiter, prochains rendez-vous demandés, offres en ligne, activité 30 jours, pages les plus vues |
| Demandes | liste filtrable (statut, service, qualité, provenance, dates), fiche détaillée, qualité (chaude / tiède / froide / non pertinente), provenance, réponse WhatsApp/e-mail, export Excel |
| Statistiques des demandes | `/admin/demandes/statistiques` : évolution, services, qualité, provenance × qualité, pages des formulaires, sites référents, campagnes, jours, langue |
| Contacts & export | une ligne par personne ; export `.xlsx` complet ou **marketing** (uniquement les personnes ayant donné leur accord) |
| Offres de voyage | créer / modifier (FR/EN), affiche (WebP), dates, « visible jusqu'au » (l'offre disparaît seule), masquer, dupliquer, supprimer |
| Conseils & actualités | écrire / modifier / supprimer des articles FR/EN, image de couverture, catégorie, service lié, source officielle, brouillon, publication programmée (date future), aperçu, duplication |
| Questions fréquentes | ajouter / modifier / supprimer des questions-réponses FR/EN, ordre (flèches), masquer, affichage sur l'accueil, mots-clés et bouton pour l'assistant |
| Témoignages | ajouter / modifier / supprimer, photo facultative, textes FR/EN, ordre (flèches), masquer, affichage sur l'accueil (3 premiers). Publication impossible sans cocher l'accord écrit du client |
| Textes du site | tous les textes FR/EN, par rubrique (`app/Support/ContentSchema.php`) |
| Images | logo, accueil, services, équipe, articles… par envoi de fichier ou lien https |
| Charte graphique | couleurs (préréglage « Marine & rouge LECOSEC ») et nom de l'entreprise |
| Coordonnées | WhatsApp, e-mails, 2 téléphones, adresse, réseaux (dont TikTok) |
| Utilisateurs | comptes **managers** avec les tâches cochées par un administrateur (ensembles prêts : accueil, marketing, contenu), administrateurs, désactivation |
| Mon compte | nom, e-mail de connexion, mot de passe (tous les comptes) |

Rôles : `super_admin` (propriétaire, créé par `/admin/register`), `admin` (tout + utilisateurs),
`manager` (permissions listées dans `App\Models\Admin::PERMISSIONS`, vérifiées par le middleware `can.admin`).

Provenance des demandes (`app/Support/Attribution.php`) : à la première page d'une visite, le site
référent, les paramètres `utm_source` / `utm_campaign` (ou `gclid`, `fbclid`) et la page d'arrivée sont
gardés en session (aucun cookie ajouté) puis enregistrés avec la demande. Pour suivre une publication :
ajouter `?utm_source=facebook&utm_campaign=noel` au lien partagé.

Les exports sont de vrais fichiers Excel générés sans dépendance (`app/Support/Xlsx.php`,
extension PHP `zip` requise). Les images envoyées nécessitent `php artisan storage:link`
et l'extension `gd` (avec WebP). Les surcharges sont mises en cache : après une
modification directe en base, lancer `php artisan cache:clear`.

## Chatbot

Assistant IA gratuit, avec repli automatique sur la FAQ.

- **Activer l'IA** : créer une clé gratuite sur [Google AI Studio](https://aistudio.google.com/apikey)
  puis renseigner dans `.env` : `AI_PROVIDER=gemini` et `AI_API_KEY=...`, puis `php artisan config:clear`.
  Autres fournisseurs gratuits possibles : `groq` (console.groq.com), `openrouter`, `mistral`
  (`AI_MODEL` pour changer de modèle, `AI_BASE_URL` pour toute API compatible OpenAI).
- **Contexte** : `App\Support\ChatAssistant` donne au modèle les coordonnées, horaires, services,
  offres publiées et questions fréquentes (mis à jour dès qu'une offre ou une FAQ est modifiée),
  avec des consignes : réponses courtes et simples, aucun prix inventé, aucun visa garanti.
- **Repli** : sans clé, en cas d'erreur, de quota dépassé ou au-delà de `AI_DAILY_LIMIT`
  réponses par jour (900 par défaut), le chatbot répond avec la FAQ (`resources/js/chatbot.js`)
  puis propose WhatsApp. Les suggestions cliquées utilisent toujours la FAQ (instantané).
- Route `POST /assistant` (CSRF, 12 messages par minute et par visiteur). La clé reste côté serveur.
