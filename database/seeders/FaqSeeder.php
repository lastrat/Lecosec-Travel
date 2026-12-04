<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

/**
 * Reprend les questions d'origine (lang/{fr,en}/content.php, clé « faq ») dans la table faqs.
 * Ne fait rien si des questions existent déjà : les modifications de l'administration sont conservées.
 */
class FaqSeeder extends Seeder
{
    public function run(): void
    {
        if (Faq::exists()) {
            return;
        }

        $fr = trans('content.faq', [], 'fr');
        $en = trans('content.faq', [], 'en');
        if (!is_array($fr)) {
            return;
        }

        foreach (array_values($fr) as $i => $item) {
            $other = array_values(is_array($en) ? $en : [])[$i] ?? [];
            Faq::create([
                'content' => [
                    'fr' => ['question' => $item['question'] ?? null, 'answer' => $item['answer'] ?? null, 'keywords' => implode(', ', $item['keywords'] ?? []) ?: null],
                    'en' => ['question' => $other['question'] ?? null, 'answer' => $other['answer'] ?? null, 'keywords' => implode(', ', $other['keywords'] ?? []) ?: null],
                ],
                'action' => isset(Faq::ACTIONS[$item['action'] ?? '']) ? $item['action'] : null,
                'on_home' => $i < 5,
                'published' => true,
                'sort' => ($i + 1) * 10,
            ]);
        }
    }
}
