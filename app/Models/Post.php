<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Article de la rubrique « Conseils & actualités », géré depuis l'administration.
 * Les textes sont stockés par langue dans la colonne JSON « content ».
 *
 * Le corps (« body ») s'écrit en texte simple :
 *   ## Intertitre
 *   ### Sous-titre
 *   Un paragraphe (une ligne vide sépare deux paragraphes).
 *   - un élément de liste
 *   **texte en gras** et [lien](https://exemple.com)
 */
class Post extends Model
{
    public const FIELDS = [
        'title' => ['Titre', 'text'],
        'category' => ['Catégorie (ex. Canada, Visa, Voyage, Actualité)', 'text'],
        'excerpt' => ['Résumé (carte et référencement)', 'textarea'],
        'intro' => ['Introduction (chapô)', 'textarea'],
        'body' => ['Contenu de l’article', 'body'],
        'note' => ['Encadré « Bon à savoir » en fin d’article', 'textarea'],
        'source_label' => ['Nom de la source officielle (ex. IRCC — Biométrie)', 'text'],
    ];

    protected $fillable = ['slug', 'content', 'service', 'image', 'source_url', 'published_at', 'published'];

    protected $casts = [
        'content' => 'array',
        'published_at' => 'date',
        'published' => 'boolean',
    ];

    /** Articles visibles : publiés et dont la date est atteinte, du plus récent au plus ancien. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('published', true)
            ->whereDate('published_at', '<=', today())
            ->orderByDesc('published_at')
            ->orderByDesc('id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Texte dans la langue courante, avec repli sur le français. */
    public function t(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $value = $this->content[$locale][$field] ?? null;
        if ($value === null || $value === '') {
            $value = $this->content['fr'][$field] ?? null;
        }

        return $value === null ? null : (string) $value;
    }

    public function imageUrl(): ?string
    {
        $image = $this->image;

        return $image && str_starts_with($image, '/') ? url($image) : $image;
    }

    public function status(): string
    {
        if (!$this->published) {
            return 'draft';
        }

        return $this->published_at && $this->published_at->gt(today()) ? 'scheduled' : 'online';
    }

    /**
     * Découpe le corps en blocs prêts à afficher.
     * Chaque bloc : ['type' => 'h2'|'h3'|'p'|'ul', 'html' => string|string[]] — HTML déjà échappé.
     */
    public function blocks(?string $locale = null): array
    {
        $blocks = [];
        $paragraph = [];
        $list = [];

        $flush = function () use (&$blocks, &$paragraph, &$list) {
            if ($paragraph) {
                $blocks[] = ['type' => 'p', 'html' => self::inline(implode(' ', $paragraph))];
                $paragraph = [];
            }
            if ($list) {
                $blocks[] = ['type' => 'ul', 'html' => array_map([self::class, 'inline'], $list)];
                $list = [];
            }
        };

        foreach (preg_split('/\R/', (string) $this->t('body', $locale)) as $line) {
            $line = trim($line);
            if ($line === '') {
                $flush();
            } elseif (preg_match('/^(#{2,3})\s+(.+)$/u', $line, $m)) {
                $flush();
                $blocks[] = ['type' => strlen($m[1]) === 2 ? 'h2' : 'h3', 'html' => self::inline($m[2])];
            } elseif (preg_match('/^[-*•]\s+(.+)$/u', $line, $m)) {
                if ($paragraph) {
                    $blocks[] = ['type' => 'p', 'html' => self::inline(implode(' ', $paragraph))];
                    $paragraph = [];
                }
                $list[] = $m[1];
            } else {
                if ($list) {
                    $flush();
                }
                $paragraph[] = $line;
            }
        }
        $flush();

        return $blocks;
    }

    /** Échappe le texte puis autorise seulement **gras** et [lien](https://…). */
    public static function inline(string $text): string
    {
        $html = e($text);
        $html = preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $html);

        return preg_replace(
            '/\[([^\]]+)\]\((https?:\/\/[^\s)]+)\)/u',
            '<a href="$2" target="_blank" rel="noopener">$1</a>',
            $html
        );
    }

    /** Convertit des sections [title, text, list] (ancien format) en corps texte. */
    public static function sectionsToBody(array $sections): string
    {
        $parts = [];
        foreach ($sections as $section) {
            if (!empty($section['title'])) {
                $parts[] = '## ' . $section['title'];
            }
            if (!empty($section['text'])) {
                $parts[] = $section['text'];
            }
            if (!empty($section['list'])) {
                $parts[] = implode("\n", array_map(fn ($i) => '- ' . $i, $section['list']));
            }
        }

        return implode("\n\n", $parts);
    }
}
