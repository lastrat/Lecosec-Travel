# Projet Laravel --- Plateforme Immigration, Voyage & TCF

> README de référence destiné à l'agent de développement. Lire ce
> document avant toute modification du projet.

## 1. Présentation

Créer un site vitrine professionnel, moderne et responsive pour une
entreprise qui présente quatre catégories de services :

1.  Immigration Canada : information générale et demandes de prise de
    contact.
2.  Billets d'avion : demandes de recherche et d'assistance à la
    réservation.
3.  Visa touristique : information et demandes d'assistance pour
    préparer un voyage.
4.  TCF : information sur le Test de connaissance du français et
    demandes d'accompagnement ou de préparation.

Le projet doit être développé sur mesure avec **Laravel**, et non avec
WordPress.

**Budget initial maximal : 250 CAD hors taxes.** Livrer un MVP propre et
réellement fonctionnel. Ne pas ajouter de services payants, d'API ou de
fonctionnalités complexes sans validation. Les évolutions avancées
seront chiffrées séparément.

## 2. Direction artistique --- exigence majeure

Le site doit avoir une identité visuelle premium, contemporaine et
crédible, au niveau des meilleurs sites de services et produits digitaux
de 2026. Il ne doit pas ressembler à un ancien thème WordPress ou à un
template Bootstrap générique.

### Style attendu

-   Design éditorial, minimaliste, raffiné et aéré.
-   Typographie moderne avec une hiérarchie forte : grands titres,
    textes courts, lisibles.
-   Grille structurée, compositions asymétriques maîtrisées et espaces
    blancs généreux.
-   Palette sobre : bleu nuit / encre, blanc cassé, gris doux et une
    couleur d'accent utilisée avec retenue.
-   Photographies de qualité liées au voyage, aux études et à
    l'accompagnement international.
-   Boutons et champs soignés, états hover/focus visibles, bordures
    fines et ombres discrètes.
-   Micro-interactions rapides et utiles, jamais décoratives au point de
    ralentir le site.
-   Responsive irréprochable : mobile, tablette et grands écrans.

### À éviter absolument

-   Thème Bootstrap classique ou apparence de template préfabriqué.
-   Quatre cartes identiques répétées dans chaque section.
-   Dégradés criards, néons, ombres lourdes et coins excessivement
    arrondis.
-   Animations automatiques inutiles et carrousels sans valeur.
-   Emojis utilisés comme icônes professionnelles.
-   Pages surchargées, textes trop longs ou boutons sans fonction.

Créer une expérience visuelle distinctive, cohérente et haut de gamme.
Ne pas copier un site existant.

## 3. Pages et contenu

### Accueil

-   Header avec logo, navigation et CTA principal « Parler à un
    conseiller ».
-   Hero avec proposition de valeur claire, titre marquant, texte
    concis, CTA « Découvrir nos services » et CTA de contact.
-   Présentation visuelle des quatre services.
-   Section « Pourquoi nous choisir » basée uniquement sur les
    informations confirmées par le client.
-   Étapes simples expliquant comment envoyer une demande.
-   Bloc de contact et accès WhatsApp.
-   FAQ courte.
-   Footer avec coordonnées, navigation, réseaux sociaux et liens légaux
    nécessaires.

### À propos

Présenter l'entreprise, sa mission, son approche et son équipe à partir
des informations fournies. Ne pas inventer d'expérience, de
certifications ou de statistiques.

### Services

Créer une page générale et, si le périmètre le permet, des sections ou
pages dédiées :

**Immigration Canada** - Présentation générale des services réellement
offerts. - Formulaire de demande d'information ou de prise de contact.

**Billets d'avion** - Formulaire : départ, destination, date aller, date
retour facultative, nombre de passagers, type de trajet (aller simple /
aller-retour), commentaire. - Préciser qu'il s'agit d'une demande et non
d'une réservation confirmée ou d'un billet émis.

**Visa touristique** - Formulaire : pays de destination, pays de
résidence, date de voyage envisagée, nombre de voyageurs, message. - Ne
jamais garantir l'obtention d'un visa.

**TCF** - Présentation du test et des services de préparation ou
d'orientation réellement proposés. - Formulaire : type de demande
(information / préparation / orientation), objectif ou niveau
facultatif, disponibilités et message. - Ne pas présenter l'entreprise
comme un centre officiel d'examen sans confirmation.

### Conseils & actualités

Prévoir une section simple d'articles. Pour le MVP, utiliser quelques
articles fournis ou validés par le client. Ne pas développer un CMS
complexe si cela dépasse le budget.

### Contact

Coordonnées confirmées, formulaire général, e-mail et accès WhatsApp.

## 4. Formulaires et demandes

Les formulaires doivent être simples, responsives et validés côté client
et côté serveur. Afficher des messages d'erreur et de confirmation
clairs. Ajouter une protection anti-spam de base (honeypot ou équivalent
et limitation de fréquence).

Enregistrer au minimum : - type de service ; - nom complet ; - e-mail
; - téléphone ; - champs spécifiques au service ; - message ; - date de
création.

Ne pas collecter de passeport, de données bancaires ou de documents
d'identité dans le MVP. Une collecte de documents sensibles demanderait
une conception de sécurité et de confidentialité spécifique.

Prévoir une notification e-mail à l'adresse configurée. Si SMTP n'est
pas configuré, ne jamais exposer d'erreur technique au visiteur.

## 5. Chatbot intégré --- obligatoire

Ajouter un chatbot visible sur toutes les pages via un bouton flottant
discret, idéalement en bas à droite.

### Interface

-   Panneau de discussion moderne, responsive et cohérent avec le
    design.
-   Message d'accueil concis.
-   Questions fréquentes sous forme de suggestions cliquables.
-   Réponses lisibles, rapides et adaptées au mobile.
-   Bouton clair « Continuer sur WhatsApp » pour parler à une personne.
-   Possibilité de fermer et rouvrir le chatbot sans perdre inutilement
    le contexte de la session.

### FAQ initiale

-   Quels services proposez-vous ?
-   Comment obtenir des informations sur l'immigration au Canada ?
-   Comment demander un billet d'avion ?
-   Accompagnez-vous les demandes de visa touristique ?
-   Proposez-vous une préparation au TCF ?
-   Comment contacter un conseiller ?

### Logique de réponse

Pour respecter le budget, le MVP doit utiliser un **chatbot FAQ à
scénarios prédéfinis**, sans API IA payante. Les réponses doivent
provenir d'un contenu configurable et validé par le client.

Le chatbot doit : - orienter vers la page ou le formulaire approprié ; -
proposer WhatsApp si la question dépasse sa FAQ ; - dire clairement
lorsqu'il ne connaît pas la réponse ; - ne jamais inventer des prix,
délais, conditions ou règles d'immigration ; - ne jamais garantir un
visa, un statut d'immigration, un billet ou un résultat au TCF ; - ne
pas donner de conseil juridique personnalisé.

Préparer le code pour qu'une API d'IA puisse être ajoutée
ultérieurement, mais ne pas connecter d'API payante sans autorisation et
budget complémentaire.

## 6. WhatsApp --- redirection obligatoire

Ajouter des accès WhatsApp dans le header ou la zone de contact, les
pages de services, le chatbot et un bouton flottant discret.

Utiliser le lien Click to Chat :

`https://wa.me/NUMERO_INTERNATIONAL?text=MESSAGE_ENCODE`

-   Le numéro sera fourni par le client, au format international sans
    `+`, espaces ou tirets.
-   Stocker le numéro dans la configuration ou une variable `.env`, pas
    en dur à plusieurs endroits.
-   Préremplir un message pertinent selon le service sélectionné.
-   Le bouton doit ouvrir WhatsApp ou WhatsApp Web selon l'appareil.
-   Ne pas intégrer l'API WhatsApp Business dans le MVP.

## 7. Stack technique recommandée

-   Backend : version stable de Laravel compatible avec l'hébergement
    choisi.
-   PHP.
-   Base de données : MySQL ou MariaDB.
-   Frontend : Blade + Tailwind CSS + Alpine.js. Utiliser Livewire
    uniquement si cela simplifie réellement une interaction.
-   Icônes : Lucide ou bibliothèque cohérente équivalente.
-   E-mails : système Mail / Notifications de Laravel avec SMTP
    configuré par `.env`.

Éviter les dépendances inutiles et garder le code simple, maintenable et
conforme aux conventions Laravel.

### Organisation indicative

-   `routes/web.php` : routes publiques et formulaires.
-   `app/Http/Controllers/` : contrôleurs.
-   `app/Models/ServiceRequest.php` : demandes.
-   `app/Http/Requests/` : validation des formulaires.
-   `app/Notifications/` ou `app/Mail/` : notifications.
-   `resources/views/` : layouts, composants et pages Blade.
-   `resources/css/` et `resources/js/` : styles et interactions.
-   `config/` : paramètres configurables.

Adapter cette organisation à la structure réelle du dépôt et à la
version Laravel installée.

## 8. Administration --- option limitée

Si le temps et le budget le permettent, prévoir une interface protégée
minimale pour consulter les demandes et modifier leur statut (nouvelle /
en cours / traitée).

Ne pas développer dans le MVP : - espace client ; - CRM avancé ; -
gestion de documents sensibles ; - facturation ou paiements ; - prise de
rendez-vous complète ; - automatisation WhatsApp Business.

Si l'administration dépasse le budget, la reporter à une phase
ultérieure plutôt que de livrer une fonctionnalité incomplète ou non
sécurisée.

## 9. Sécurité, confidentialité et conformité

-   Utiliser les protections Laravel : CSRF, validation, échappement des
    sorties et hashage des mots de passe.
-   Protéger les routes privées par authentification et middleware.
-   Ne jamais committer de secrets. Utiliser `.env` et fournir
    `.env.example`.
-   Collecter uniquement les informations nécessaires.
-   Ajouter une politique de confidentialité et une explication de
    l'utilisation des demandes.
-   Ne pas présenter l'entreprise comme un cabinet juridique ou un
    représentant autorisé si ce statut n'est pas confirmé.
-   Le site et le chatbot fournissent de l'information générale et
    facilitent la prise de contact, pas de conseil juridique
    individualisé.

## 10. SEO, performance et accessibilité

-   Titres et méta-descriptions uniques.
-   HTML sémantique et un H1 principal par page.
-   Sitemap XML et `robots.txt`.
-   Images optimisées (WebP/AVIF si possible) et lazy loading hors
    visuels prioritaires.
-   Liens internes descriptifs.
-   Contrastes lisibles, navigation clavier et focus visibles.
-   Libellés explicites pour les champs.
-   Respect de `prefers-reduced-motion`.
-   Optimiser les performances et les Core Web Vitals.

## 11. Méthode de travail de l'agent

### Avant le développement

1.  Examiner le dépôt, la version Laravel/PHP, les dépendances et la
    base de données.
2.  Présenter brièvement l'architecture existante et les risques.
3.  Proposer la structure des pages et les composants UI.
4.  Lister les informations à obtenir : marque, logo, couleurs
    éventuelles, numéro WhatsApp, e-mail, coordonnées, textes, photos et
    hébergement.
5.  Distinguer clairement ce qui entre dans le MVP et ce qui doit être
    reporté.

### Pendant le développement

1.  Construire le design system et le layout global.
2.  Développer les pages et composants réutilisables.
3.  Développer les formulaires et leur validation serveur.
4.  Intégrer le chatbot FAQ.
5.  Ajouter les liens WhatsApp configurables.
6.  Tester les affichages mobile, tablette et desktop.
7.  Tester les interactions, erreurs et états vides.

### Livraison

1.  Exécuter migrations et tests pertinents.
2.  Vérifier les routes, formulaires, notifications et liens WhatsApp.
3.  Fournir les commandes d'installation et de déploiement.
4.  Documenter les variables `.env`.
5.  Lister les fonctions livrées, reportées et les éventuels coûts
    externes.

**Ne pas livrer de simples maquettes :** tous les boutons, formulaires,
réponses FAQ du chatbot et redirections doivent fonctionner dans le
périmètre convenu.

## 12. Critères d'acceptation

-   [ ] Design premium, cohérent et responsive sur mobile, tablette et
    ordinateur.
-   [ ] Les quatre services sont présentés clairement.
-   [ ] Les formulaires valident et transmettent les demandes.
-   [ ] Une confirmation est affichée après l'envoi.
-   [ ] WhatsApp s'ouvre avec le bon numéro et un message prérempli.
-   [ ] Le chatbot s'ouvre sur toutes les pages, répond aux FAQ et
    propose WhatsApp.
-   [ ] Le chatbot n'invente aucune information ni promesse.
-   [ ] Les pages essentielles ont leurs métadonnées SEO.
-   [ ] Aucune clé secrète n'est exposée.
-   [ ] Les instructions d'installation et de déploiement sont
    documentées.

## 13. Informations à obtenir du client

-   Nom exact de l'entreprise et slogan.
-   Logo (SVG ou PNG).
-   Numéro WhatsApp au format international.
-   Adresse e-mail de réception des demandes.
-   Téléphone, adresse et horaires si ceux-ci doivent être affichés.
-   Textes validés pour les quatre services.
-   Photos ou visuels autorisés.
-   Questions/réponses validées pour la FAQ et le chatbot.
-   Hébergement et nom de domaine.
-   Confirmation du statut et des autorisations nécessaires pour les
    services d'accompagnement en immigration, le cas échéant.

## 14. Priorités

  -----------------------------------------------------------------------
  Priorité                            Fonctionnalités
  ----------------------------------- -----------------------------------
  P0 --- MVP                          Design premium, responsive, accueil
                                      et quatre services

  P0 --- MVP                          Formulaires fonctionnels et
                                      confirmation

  P0 --- MVP                          Boutons WhatsApp configurables

  P0 --- MVP                          Chatbot FAQ avec redirection
                                      WhatsApp

  P1 --- si budget disponible         Notifications e-mail et
                                      consultation simple des demandes

  P2 --- phase ultérieure             CRM avancé, espace client,
                                      documents, rendez-vous

  P2 --- phase ultérieure             Chatbot IA connecté à une API
                                      externe
  -----------------------------------------------------------------------

**Règle finale :** privilégier un MVP réduit mais réellement
fonctionnel, sécurisé, rapide et visuellement excellent. Respecter le
plafond de 250 CAD et ne jamais engager de frais externes sans
validation du client.
