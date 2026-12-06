<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoController;
use App\Http\Controllers\ServiceRequestController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Pages publiques
|--------------------------------------------------------------------------
*/

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/l-agence', [PageController::class, 'about'])->name('about');
Route::get('/notre-equipe', [PageController::class, 'team'])->name('team');

Route::get('/nos-services', [PageController::class, 'services'])->name('services');
Route::get('/services/{service}', [PageController::class, 'service'])->name('service.show');

Route::get('/offres', [PageController::class, 'offers'])->name('offers');
Route::get('/offres/{offer:slug}', [PageController::class, 'offer'])->name('offers.show');

Route::get('/conseils', [PageController::class, 'blog'])->name('blog');
Route::get('/conseils/{post:slug}', [PageController::class, 'article'])->name('blog.show');
Route::get('/questions-frequentes', [PageController::class, 'faq'])->name('faq');
Route::get('/test-admissibilite-entree-express', [PageController::class, 'eligibility'])->name('eligibility');
Route::get('/prendre-rendez-vous', [PageController::class, 'appointment'])->name('appointment');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

Route::get('/mentions-legales', [PageController::class, 'legal'])->defaults('page', 'terms')->name('terms');
Route::get('/politique-de-confidentialite', [PageController::class, 'legal'])->defaults('page', 'privacy')->name('privacy');
Route::get('/conditions-generales-de-vente', [PageController::class, 'legal'])->defaults('page', 'cgv')->name('cgv');

/*
| Redirections 301 : anciennes adresses (site Ftravel et ancien site WordPress
| lecosec.com) vers les nouvelles pages, pour conserver le référencement.
*/
foreach ([
    'a-propos' => 'l-agence', 'lagence' => 'l-agence', 'qui-sommes-nous' => 'l-agence', 'equipe' => 'notre-equipe',
    'services' => 'nos-services', 'destinations' => 'nos-services', 'business-travel' => 'nos-services', 'procedures' => 'nos-services',
    'temoignages' => 'l-agence', 'faq' => 'questions-frequentes', 'foire-aux-questions' => 'questions-frequentes',
    'confidentialite' => 'politique-de-confidentialite', 'cookies' => 'politique-de-confidentialite',
    'cgv' => 'conditions-generales-de-vente', 'rendez-vous' => 'prendre-rendez-vous', 'test-admissibilite' => 'test-admissibilite-entree-express',
    'offres-du-moment' => 'offres', 'category/offres-du-moment' => 'offres', 'blog' => 'conseils', 'actualites' => 'conseils',
    // Anciennes offres
    'visa-tourisme-dubai-offre-promotionnelle' => 'offres/visa-tourisme-dubai',
    'hurghada-en-famille-depart-abidjan' => 'offres/hurghada-abidjan',
    'hurghada-en-famille-depart-yaounde' => 'offres/hurghada-yaounde',
    'hurghada-en-famille-depart-douala' => 'offres/hurghada-douala',
    'hurghada-en-famille-noel-depart-yaounde' => 'offres/hurghada-noel-yaounde',
    'hurghada-en-famille-noel-depart-douala' => 'offres/hurghada-noel-douala',
    'thailande-welcome-the-new-year' => 'offres/thailande-nouvel-an',
    'turquie-partez-a-la-decouverte' => 'offres/turquie-istanbul-cappadoce',
    'singapour-decouvrez-la-lion-city' => 'offres/singapour-lion-city',
    'seychelles-rivages-turquoise' => 'offres/seychelles-rivages-turquoise',
    'zanzibar-saison-des-fetes' => 'offres/zanzibar-saison-des-fetes',
    'zambie-sejour-relaxant' => 'offres/zambie-sejour-relaxant',
    'maldives-perle-ocean-indien' => 'offres/maldives-perle-ocean-indien',
    'maroc-excursion-agadir' => 'offres/maroc-agadir',
    'kenya-noel-safari' => 'offres/kenya-noel-safari',
    'malaisie-escapade-nouvel-an' => 'offres/malaisie-escapade-nouvel-an',
    'promotions-vols-decembre-2026' => 'offres/promotions-vols-decembre-2026',
    // Anciens articles
    'billet-davion-comment-bien-choisir-son-vol-et-eviter-les-mauvaises-surprises' => 'conseils/billet-d-avion-bien-choisir-son-vol',
    'refus-de-visa-pourquoi-ca-arrive-et-que-faire-ensuite' => 'conseils/refus-de-visa-que-faire',
    'biometrie-pour-le-canada-ou-quand-et-comment-ca-se-passe' => 'conseils/biometrie-canada',
    'entree-express-comment-ca-marche-et-comment-maximiser-votre-score' => 'conseils/entree-express-maximiser-son-score',
    'visa-visiteur-pour-le-canada-les-documents-a-preparer-et-les-erreurs-a-eviter' => 'conseils/visa-visiteur-canada-documents',
    'permis-detudes-au-canada-les-etapes-du-choix-de-lecole-a-larrivee' => 'conseils/permis-d-etudes-canada-etapes',
    'preuve-de-fonds-pour-le-canada-combien-faut-il-et-comment-la-prouver' => 'conseils/preuve-de-fonds-canada',
    'tcf-canada-comment-se-preparer-et-reussir' => 'conseils/tcf-canada-preparation',
] as $from => $to) {
    Route::permanentRedirect('/' . $from, '/' . $to);
}
// Anciennes sous-pages Ftravel (destinations, business travel…)
Route::get('/destinations/{any}', fn () => redirect('/nos-services', 301))->where('any', '.*');
Route::get('/business-travel/{any}', fn () => redirect('/nos-services', 301))->where('any', '.*');

Route::get('/sitemap.xml', [SeoController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SeoController::class, 'robots'])->name('robots');

Route::get('/langue/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::post('/demandes', [ServiceRequestController::class, 'store'])->name('demandes.store');
Route::post('/assistant', [\App\Http\Controllers\ChatbotController::class, 'reply'])->middleware('throttle:12,1')->name('chatbot.reply');

/*
|--------------------------------------------------------------------------
| Administration
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'authenticate'])->middleware('throttle:10,1')->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');
Route::get('/admin/register', [AdminAuthController::class, 'register'])->name('admin.register');
Route::post('/admin/register', [AdminAuthController::class, 'registerPost'])->middleware('throttle:5,1')->name('admin.register.post');

Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
    // Chaque rubrique exige une permission (les administrateurs les ont toutes, voir App\Models\Admin).
    Route::get('/', [Admin\DashboardController::class, 'index'])->middleware('can.admin:dashboard')->name('dashboard');

    // Mon compte : accessible à tous les comptes connectés.
    Route::get('/mon-compte', [Admin\AccountController::class, 'index'])->name('account');
    Route::post('/mon-compte', [Admin\AccountController::class, 'update'])->name('account.update');
    Route::post('/mon-compte/mot-de-passe', [Admin\AccountController::class, 'password'])->name('account.password');

    Route::middleware('can.admin:requests.view')->group(function () {
        Route::get('/demandes', [Admin\RequestController::class, 'index'])->name('demandes');
        Route::get('/demandes/statistiques', [Admin\RequestController::class, 'stats'])->name('demandes.stats');
        Route::get('/demandes/{id}', [Admin\RequestController::class, 'show'])->whereNumber('id')->name('demande.detail');
    });
    Route::get('/demandes/export', [Admin\RequestController::class, 'export'])->middleware('can.admin:requests.export')->name('demandes.export');
    Route::middleware('can.admin:requests.manage')->group(function () {
        Route::post('/demandes/{id}/status', [Admin\RequestController::class, 'updateStatus'])->whereNumber('id')->name('demande.status');
        Route::post('/demandes/{id}/qualite', [Admin\RequestController::class, 'updateQuality'])->whereNumber('id')->name('demande.quality');
    });
    Route::delete('/demandes/{id}', [Admin\RequestController::class, 'destroy'])->whereNumber('id')->middleware('can.admin:requests.delete')->name('demande.destroy');

    Route::get('/contacts', [Admin\ContactController::class, 'index'])->middleware('can.admin:contacts.view')->name('contacts');
    Route::get('/contacts/export', [Admin\ContactController::class, 'export'])->middleware('can.admin:contacts.export')->name('contacts.export');
    Route::delete('/contacts', [Admin\ContactController::class, 'destroy'])->middleware('can.admin:contacts.delete')->name('contacts.destroy');

    Route::middleware('can.admin:content')->group(function () {
        Route::get('/contenu', [Admin\ContentController::class, 'index'])->name('content');
        Route::get('/contenu/{slug}', [Admin\ContentController::class, 'edit'])->name('content.edit');
        Route::post('/contenu/{slug}', [Admin\ContentController::class, 'update'])->name('content.update');
        Route::post('/contenu/{slug}/reset', [Admin\ContentController::class, 'reset'])->name('content.reset');
    });

    Route::middleware('can.admin:offers')->group(function () {
        Route::get('/offres', [Admin\OfferController::class, 'index'])->name('offers');
        Route::get('/offres/nouvelle', [Admin\OfferController::class, 'create'])->name('offers.create');
        Route::post('/offres', [Admin\OfferController::class, 'store'])->name('offers.store');
        Route::get('/offres/{offer}', [Admin\OfferController::class, 'edit'])->whereNumber('offer')->name('offers.edit');
        Route::put('/offres/{offer}', [Admin\OfferController::class, 'update'])->whereNumber('offer')->name('offers.update');
        Route::post('/offres/{offer}/toggle', [Admin\OfferController::class, 'toggle'])->whereNumber('offer')->name('offers.toggle');
        Route::post('/offres/{offer}/dupliquer', [Admin\OfferController::class, 'duplicate'])->whereNumber('offer')->name('offers.duplicate');
        Route::delete('/offres/{offer}', [Admin\OfferController::class, 'destroy'])->whereNumber('offer')->name('offers.destroy');
    });

    Route::middleware('can.admin:posts')->group(function () {
        Route::get('/articles', [Admin\PostController::class, 'index'])->name('posts');
        Route::get('/articles/nouveau', [Admin\PostController::class, 'create'])->name('posts.create');
        Route::post('/articles', [Admin\PostController::class, 'store'])->name('posts.store');
        Route::get('/articles/{post}', [Admin\PostController::class, 'edit'])->whereNumber('post')->name('posts.edit');
        Route::put('/articles/{post}', [Admin\PostController::class, 'update'])->whereNumber('post')->name('posts.update');
        Route::post('/articles/{post}/toggle', [Admin\PostController::class, 'toggle'])->whereNumber('post')->name('posts.toggle');
        Route::post('/articles/{post}/dupliquer', [Admin\PostController::class, 'duplicate'])->whereNumber('post')->name('posts.duplicate');
        Route::delete('/articles/{post}', [Admin\PostController::class, 'destroy'])->whereNumber('post')->name('posts.destroy');
    });

    Route::middleware('can.admin:faqs')->group(function () {
        Route::get('/faq', [Admin\FaqController::class, 'index'])->name('faqs');
        Route::get('/faq/nouvelle', [Admin\FaqController::class, 'create'])->name('faqs.create');
        Route::post('/faq', [Admin\FaqController::class, 'store'])->name('faqs.store');
        Route::get('/faq/{faq}', [Admin\FaqController::class, 'edit'])->whereNumber('faq')->name('faqs.edit');
        Route::put('/faq/{faq}', [Admin\FaqController::class, 'update'])->whereNumber('faq')->name('faqs.update');
        Route::post('/faq/{faq}/toggle', [Admin\FaqController::class, 'toggle'])->whereNumber('faq')->name('faqs.toggle');
        Route::post('/faq/{faq}/deplacer/{direction}', [Admin\FaqController::class, 'move'])->whereNumber('faq')->whereIn('direction', ['haut', 'bas'])->name('faqs.move');
        Route::delete('/faq/{faq}', [Admin\FaqController::class, 'destroy'])->whereNumber('faq')->name('faqs.destroy');
    });

    Route::middleware('can.admin:testimonials')->group(function () {
        Route::get('/temoignages', [Admin\TestimonialController::class, 'index'])->name('testimonials');
        Route::get('/temoignages/nouveau', [Admin\TestimonialController::class, 'create'])->name('testimonials.create');
        Route::post('/temoignages', [Admin\TestimonialController::class, 'store'])->name('testimonials.store');
        Route::get('/temoignages/{testimonial}', [Admin\TestimonialController::class, 'edit'])->whereNumber('testimonial')->name('testimonials.edit');
        Route::put('/temoignages/{testimonial}', [Admin\TestimonialController::class, 'update'])->whereNumber('testimonial')->name('testimonials.update');
        Route::post('/temoignages/{testimonial}/toggle', [Admin\TestimonialController::class, 'toggle'])->whereNumber('testimonial')->name('testimonials.toggle');
        Route::post('/temoignages/{testimonial}/deplacer/{direction}', [Admin\TestimonialController::class, 'move'])->whereNumber('testimonial')->whereIn('direction', ['haut', 'bas'])->name('testimonials.move');
        Route::delete('/temoignages/{testimonial}', [Admin\TestimonialController::class, 'destroy'])->whereNumber('testimonial')->name('testimonials.destroy');
    });

    Route::middleware('can.admin:media')->group(function () {
        Route::get('/images', [Admin\MediaController::class, 'index'])->name('media');
        Route::post('/images', [Admin\MediaController::class, 'update'])->name('media.update');
        Route::post('/images/reset', [Admin\MediaController::class, 'reset'])->name('media.reset');
    });

    Route::middleware('can.admin:branding')->group(function () {
        Route::get('/identite', [Admin\BrandingController::class, 'index'])->name('branding');
        Route::post('/identite', [Admin\BrandingController::class, 'update'])->name('branding.update');
        Route::post('/identite/reset', [Admin\BrandingController::class, 'reset'])->name('branding.reset');
    });

    Route::middleware('can.admin:settings')->group(function () {
        Route::get('/parametres', [Admin\SettingsController::class, 'index'])->name('settings');
        Route::post('/parametres', [Admin\SettingsController::class, 'update'])->name('settings.update');
    });

    // Utilisateurs (managers) : réservé aux administrateurs.
    Route::middleware('can.admin:users')->group(function () {
        Route::get('/utilisateurs', [Admin\UserController::class, 'index'])->name('users');
        Route::get('/utilisateurs/nouveau', [Admin\UserController::class, 'create'])->name('users.create');
        Route::post('/utilisateurs', [Admin\UserController::class, 'store'])->name('users.store');
        Route::get('/utilisateurs/{user}', [Admin\UserController::class, 'edit'])->whereNumber('user')->name('users.edit');
        Route::put('/utilisateurs/{user}', [Admin\UserController::class, 'update'])->whereNumber('user')->name('users.update');
        Route::post('/utilisateurs/{user}/toggle', [Admin\UserController::class, 'toggle'])->whereNumber('user')->name('users.toggle');
        Route::delete('/utilisateurs/{user}', [Admin\UserController::class, 'destroy'])->whereNumber('user')->name('users.destroy');
    });
});
