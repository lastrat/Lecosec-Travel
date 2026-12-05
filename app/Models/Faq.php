<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Question fréquente, gérée depuis l'administration.
 * Alimente la page FAQ, le bloc FAQ de l'accueil et l'assistant (chatbot).
 */
class Faq extends Model
{
    /** Boutons que l'assistant peut proposer sous la réponse (clé => libellé admin). */
    public const ACTIONS = [
        'appointment' => 'Prendre rendez-vous',
        'contact' => 'Page contact',
        'services' => 'Voir nos services',
        'eligibility' => 'Test d’admissibilité',
        'profile' => 'Analyse du profil',
        'visitor' => 'Visa visiteur Canada',
        'study' => 'Permis d’études',
        'tcf' => 'Préparation TCF / TEF',
    ];

    protected $fillable = ['content', 'action', 'on_home', 'published', 'sort'];

    protected $casts = [
        'content' => 'array',
        'on_home' => 'boolean',
        'published' => 'boolean',
        'sort' => 'integer',
    ];

    /** Le chatbot IA relit le contenu à jour après chaque modification. */
    protected static function booted(): void
    {
        static::saved(fn () => \App\Support\ChatAssistant::forgetContext());
        static::deleted(fn () => \App\Support\ChatAssistant::forgetContext());
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('published', true)->orderBy('sort')->orderBy('id');
    }

    /** Texte dans la langue demandée, avec repli sur le français. */
    public function t(string $field, ?string $locale = null): ?string
    {
        $locale ??= app()->getLocale();
        $value = $this->content[$locale][$field] ?? null;
        if ($value === null || $value === '') {
            $value = $this->content['fr'][$field] ?? null;
        }

        return $value === null ? null : (string) $value;
    }

    /** Format attendu par les vues et l'assistant. */
    public function toItem(?string $locale = null): array
    {
        $keywords = array_values(array_filter(array_map('trim', explode(',', (string) $this->t('keywords', $locale))), 'strlen'));

        return [
            'question' => (string) $this->t('question', $locale),
            'answer' => (string) $this->t('answer', $locale),
            'keywords' => $keywords,
            'action' => $this->action,
        ];
    }

    /** Questions publiées, prêtes à afficher. */
    public static function items(bool $homeOnly = false): array
    {
        return static::visible()
            ->when($homeOnly, fn ($q) => $q->where('on_home', true))
            ->get()
            ->map(fn (self $f) => $f->toItem())
            ->all();
    }
}
