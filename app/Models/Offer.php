<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * Offre de voyage (séjour, circuit, visa, promotion vols).
 * Les textes sont stockés par langue dans la colonne JSON « content ».
 */
class Offer extends Model
{
    /** Champs texte par langue. Les champs « liste » contiennent un élément par ligne. */
    public const FIELDS = [
        'title' => ['Titre', 'text'],
        'summary' => ['Résumé (carte et introduction)', 'textarea'],
        'destination' => ['Destination', 'text'],
        'departure' => ['Ville(s) de départ', 'text'],
        'duration' => ['Durée (ex. 4 nuits / 5 jours)', 'text'],
        'dates' => ['Dates affichées (ex. 21 au 28 décembre 2026)', 'text'],
        'price' => ['Prix affiché (ex. 398 000 FCFA)', 'text'],
        'price_note' => ['Précision sur le prix (ex. par personne)', 'text'],
        'included' => ['Ce qui est inclus', 'list'],
        'highlights' => ['Au programme', 'list'],
        'documents' => ['Documents à fournir', 'list'],
        'notes' => ['Bon à savoir', 'list'],
    ];

    public const CATEGORIES = [
        'sejour' => ['fr' => 'Séjour', 'en' => 'Holiday'],
        'circuit' => ['fr' => 'Circuit', 'en' => 'Tour'],
        'visa' => ['fr' => 'Visa', 'en' => 'Visa'],
        'vols' => ['fr' => 'Promo vols', 'en' => 'Flight deals'],
    ];

    protected $fillable = [
        'slug', 'category', 'content', 'image', 'price_from',
        'starts_at', 'ends_at', 'available_until', 'published', 'sort',
    ];

    protected $casts = [
        'content' => 'array',
        'starts_at' => 'date',
        'ends_at' => 'date',
        'available_until' => 'date',
        'published' => 'boolean',
        'price_from' => 'integer',
        'sort' => 'integer',
    ];

    /** Le chatbot IA relit le contenu à jour après chaque modification. */
    protected static function booted(): void
    {
        static::saved(fn () => \App\Support\ChatAssistant::forgetContext());
        static::deleted(fn () => \App\Support\ChatAssistant::forgetContext());
    }

    /** Offres visibles : publiées et non expirées. */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('published', true)
            ->where(fn ($q) => $q->whereNull('available_until')->orWhereDate('available_until', '>=', today()))
            ->orderBy('sort')
            ->orderBy('id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isExpired(): bool
    {
        return $this->available_until !== null && $this->available_until->lt(today());
    }

    /** Texte dans la langue courante, avec repli sur le français. */
    public function t(string $field, ?string $locale = null): mixed
    {
        $locale ??= app()->getLocale();
        $value = $this->content[$locale][$field] ?? null;
        if ($value === null || $value === '' || $value === []) {
            $value = $this->content['fr'][$field] ?? null;
        }

        return (self::FIELDS[$field][1] ?? null) === 'list' ? array_values(array_filter((array) $value)) : $value;
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category][app()->getLocale()] ?? self::CATEGORIES[$this->category]['fr'] ?? $this->category;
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

        return $this->isExpired() ? 'expired' : 'online';
    }
}
