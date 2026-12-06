<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Testimonial;
use App\Models\Offer;
use App\Models\Post;
use App\Support\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $services = Site::content('services', []);

        return view('pages.home', [
            'services' => $services,
            'featured' => array_key_first(array_filter($services, fn ($s) => !empty($s['featured']))),
            'offers' => $this->offersQuery()->take(6)->get(),
            'why' => Site::content('why', []),
            'testimonials' => array_slice(Testimonial::items(true), 0, 3),
            'articles' => Post::visible()->take(3)->get(),
            'faq' => array_slice(Faq::items(true), 0, 6),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'about' => Site::content('about'),
            'why' => Site::content('why', []),
            'testimonials' => Testimonial::items(),
        ]);
    }

    public function team(): View
    {
        return view('pages.team', ['page' => Site::content('team_page')]);
    }

    public function services(): View
    {
        return view('pages.services', [
            'page' => Site::content('services_page'),
            'groups' => Site::servicesByCategory(),
            'featured' => 'residence-permanente-entree-express',
        ]);
    }

    public function service(string $service): View
    {
        $services = Site::content('services', []);
        abort_unless(isset($services[$service]), 404);
        $current = $services[$service];

        $articles = Post::visible()->where('service', $service)->get();

        return view('pages.service', [
            'key' => $service,
            'service' => $current,
            'others' => array_filter(
                array_diff_key($services, [$service => true]),
                fn ($s) => ($s['category'] ?? null) === ($current['category'] ?? null)
            ),
            'articles' => $articles,
            'offers' => $current['category'] === 'voyage' ? $this->offersQuery()->take(3)->get() : collect(),
        ]);
    }

    public function offers(Request $request): View
    {
        $all = $this->offersQuery()->get();
        $categories = $all->pluck('category')->unique()->values();
        $category = $categories->contains($request->query('categorie')) ? $request->query('categorie') : null;
        $q = Str::limit(trim((string) $request->query('q', '')), 80, '');
        $sort = in_array($request->query('tri'), ['price', 'date'], true) ? $request->query('tri') : 'recommended';

        $offers = $all
            ->when($category, fn ($c) => $c->where('category', $category))
            ->when($q !== '', fn ($c) => $c->filter(fn (Offer $o) => $this->offerMatches($o, $q)));

        $offers = match ($sort) {
            // Offres sans prix ou sans date à la fin.
            'price' => $offers->sortBy(fn (Offer $o) => $o->price_from ?? PHP_INT_MAX),
            'date' => $offers->sortBy(fn (Offer $o) => $o->starts_at?->timestamp ?? PHP_INT_MAX),
            default => $offers,
        };

        return view('pages.offers', [
            'page' => Site::content('offers_page'),
            'offers' => $offers->values(),
            'categories' => $categories,
            'category' => $category,
            'q' => $q,
            'sort' => $sort,
            // Visuel de l'en-tête : les 3 premières offres en ligne (indépendant des filtres).
            'heroOffers' => $all->filter(fn (Offer $o) => $o->imageUrl())->take(3)->values(),
            'offersCount' => $all->count(),
        ]);
    }

    /** Recherche sans accents ni majuscules, dans les deux langues ; tous les mots doivent être trouvés. */
    private function offerMatches(Offer $offer, string $q): bool
    {
        $normalize = fn (string $text) => Str::lower(Str::ascii($text));
        $haystack = [];
        foreach (['fr', 'en'] as $locale) {
            foreach (['title', 'summary', 'destination', 'departure', 'duration', 'dates', 'price', 'included', 'highlights'] as $field) {
                $value = $offer->content[$locale][$field] ?? null;
                $haystack[] = is_array($value) ? implode(' ', $value) : (string) $value;
            }
            $haystack[] = Offer::CATEGORIES[$offer->category][$locale] ?? '';
        }
        $haystack = $normalize(implode(' ', $haystack));

        foreach (preg_split('/\s+/', $normalize($q), -1, PREG_SPLIT_NO_EMPTY) as $word) {
            if (!str_contains($haystack, $word)) {
                return false;
            }
        }

        return true;
    }

    public function offer(Offer $offer): View
    {
        abort_unless($offer->published, 404);

        return view('pages.offer', [
            'offer' => $offer,
            'page' => Site::content('offers_page'),
            'others' => $this->offersQuery()->where('id', '!=', $offer->id)->take(3)->get(),
        ]);
    }

    public function blog(): View
    {
        return view('pages.blog', [
            'page' => Site::content('blog_page'),
            'articles' => Post::visible()->get(),
        ]);
    }

    public function article(Post $post): View
    {
        // Un article masqué ou programmé reste consultable par un administrateur connecté (aperçu).
        abort_unless($post->status() === 'online' || auth('admin')->check(), 404);

        return view('pages.article', [
            'post' => $post,
            'page' => Site::content('blog_page'),
            'others' => Post::visible()->where('id', '!=', $post->id)->take(3)->get(),
        ]);
    }

    public function faq(): View
    {
        return view('pages.faq', [
            'page' => Site::content('faq_page'),
            'faq' => Faq::items(),
        ]);
    }

    public function eligibility(): View
    {
        return view('pages.eligibility', ['page' => Site::content('eligibility')]);
    }

    public function appointment(Request $request): View
    {
        $services = Site::content('services', []);
        $selected = (string) $request->query('service', old('service', ''));

        return view('pages.appointment', [
            'page' => Site::content('appointment'),
            'groups' => Site::servicesByCategory(),
            'selected' => isset($services[$selected]) ? $selected : '',
            'days' => Site::appointmentDays(),
            'slots' => Site::appointmentSlots(),
        ]);
    }

    public function contact(Request $request): View
    {
        $types = config('travel.request_types', []);
        $type = (string) $request->query('service', 'contact');

        return view('pages.contact', [
            'page' => Site::content('contact_page'),
            'type' => isset($types[$type]) && !in_array($types[$type], ['appointment'], true) ? $type : 'contact',
        ]);
    }

    public function legal(string $page): View
    {
        $legal = Site::content('legal.' . $page);
        abort_unless(is_array($legal), 404);

        return view('pages.legal', ['legal' => $legal, 'page' => $page]);
    }

    /** Offres en ligne : publiées et non expirées. */
    private function offersQuery()
    {
        return Offer::visible();
    }
}
