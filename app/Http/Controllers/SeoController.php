<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Offer;
use App\Models\Post;
use App\Models\SiteOverride;
use App\Support\Site;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

/**
 * robots.txt et sitemap.xml, générés à la volée :
 * une offre, un article ou un service ajouté dans l'administration y apparaît automatiquement.
 */
class SeoController extends Controller
{
    public function robots(): Response
    {
        $lines = [
            '# robots.txt — ' . config('travel.name'),
            'User-agent: *',
            'Allow: /',
            '',
            '# Espace d’administration et actions techniques (sans contenu à indexer)',
            'Disallow: /admin',
            'Disallow: /langue/',
            'Disallow: /demandes',
            'Disallow: /api/',
            '',
            '# Résultats filtrés, recherches et tris (doublons de /offres)',
            'Disallow: /*?categorie=',
            'Disallow: /*?service=',
            'Disallow: /*?q=',
            'Disallow: /*?tri=',
            '',
            'Sitemap: ' . route('sitemap'),
        ];

        return response(implode("\n", $lines) . "\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function sitemap(): Response
    {
        // Date de dernière modification des textes du site (fichiers de langue ou administration).
        $contentDate = Carbon::createFromTimestamp(max(
            @filemtime(lang_path('fr/content.php')) ?: 0,
            @filemtime(lang_path('en/content.php')) ?: 0,
            optional(SiteOverride::max('updated_at'), fn ($d) => Carbon::parse($d)->timestamp) ?? 0,
        ));

        $offers = Offer::visible()->get();
        $posts = Post::visible()->get();
        $latest = fn ($items) => $items->max('updated_at');
        $newest = fn (...$dates) => collect($dates)->filter()->map(fn ($d) => Carbon::parse($d))->sortDesc()->first() ?? $contentDate;

        $faqDate = Faq::max('updated_at');

        $urls = [
            ['loc' => route('home'), 'lastmod' => $newest($contentDate, $latest($offers), $latest($posts), $faqDate), 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => route('services'), 'lastmod' => $contentDate, 'changefreq' => 'monthly', 'priority' => '0.9'],
            ['loc' => route('offers'), 'lastmod' => $newest($latest($offers), $contentDate), 'changefreq' => 'weekly', 'priority' => '0.9'],
            ['loc' => route('appointment'), 'lastmod' => $contentDate, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('eligibility'), 'lastmod' => $contentDate, 'changefreq' => 'monthly', 'priority' => '0.8'],
            ['loc' => route('blog'), 'lastmod' => $newest($latest($posts), $contentDate), 'changefreq' => 'weekly', 'priority' => '0.8'],
            ['loc' => route('faq'), 'lastmod' => $newest($faqDate, $contentDate), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('contact'), 'lastmod' => $contentDate, 'changefreq' => 'yearly', 'priority' => '0.7'],
            ['loc' => route('about'), 'lastmod' => $contentDate, 'changefreq' => 'yearly', 'priority' => '0.6'],
            ['loc' => route('team'), 'lastmod' => $contentDate, 'changefreq' => 'yearly', 'priority' => '0.5'],
        ];

        foreach (Site::content('services', []) as $key => $service) {
            $urls[] = [
                'loc' => route('service.show', $key), 'lastmod' => $contentDate, 'changefreq' => 'monthly',
                'priority' => !empty($service['featured']) ? '0.9' : '0.8',
                'image' => Site::image('services.' . $key), 'image_title' => $service['title'] ?? null,
            ];
        }
        foreach ($offers as $offer) {
            $urls[] = [
                'loc' => route('offers.show', $offer), 'lastmod' => $offer->updated_at, 'changefreq' => 'weekly', 'priority' => '0.7',
                'image' => $offer->imageUrl(), 'image_title' => $offer->t('title'),
            ];
        }
        foreach ($posts as $post) {
            $urls[] = [
                'loc' => route('blog.show', $post), 'lastmod' => $newest($post->updated_at, $post->published_at), 'changefreq' => 'monthly', 'priority' => '0.6',
                'image' => $post->imageUrl(), 'image_title' => $post->t('title'),
            ];
        }
        foreach (['terms', 'privacy', 'cgv'] as $legal) {
            $urls[] = ['loc' => route($legal), 'lastmod' => $contentDate, 'changefreq' => 'yearly', 'priority' => '0.2'];
        }

        // Images : uniquement des adresses absolues (http/https), sinon Google les ignore.
        foreach ($urls as &$url) {
            $url['lastmod'] = $url['lastmod'] ? Carbon::parse($url['lastmod'])->toAtomString() : null;
            if (!empty($url['image']) && !preg_match('#^https?://#', $url['image'])) {
                $url['image'] = url($url['image']);
            }
        }
        unset($url);

        return response()->view('sitemap', ['urls' => $urls], 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
