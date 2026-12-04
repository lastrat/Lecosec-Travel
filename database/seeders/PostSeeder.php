<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

/**
 * Reprend les articles d'origine (lang/{fr,en}/content.php, clé « blog ») dans la table posts.
 * Sans effet sur un article déjà présent : les modifications faites dans l'administration sont conservées.
 */
class PostSeeder extends Seeder
{
    public function run(): void
    {
        $fr = trans('content.blog', [], 'fr');
        $en = trans('content.blog', [], 'en');
        if (!is_array($fr)) {
            return;
        }

        foreach ($fr as $slug => $article) {
            $content = [];
            foreach (['fr' => $article, 'en' => $en[$slug] ?? []] as $locale => $a) {
                $content[$locale] = [
                    'title' => $a['title'] ?? null,
                    'category' => $a['category'] ?? null,
                    'excerpt' => $a['excerpt'] ?? null,
                    'intro' => $a['intro'] ?? null,
                    'body' => Post::sectionsToBody($a['sections'] ?? []) ?: null,
                    'note' => $a['note'] ?? null,
                    'source_label' => $a['source']['label'] ?? null,
                ];
            }

            Post::firstOrCreate(['slug' => $slug], [
                'content' => $content,
                'service' => $article['service'] ?? null,
                'image' => config('travel.images.blog.' . $slug),
                'source_url' => $article['source']['url'] ?? null,
                'published_at' => $article['date'] ?? today()->toDateString(),
                'published' => true,
            ]);
        }
    }
}
