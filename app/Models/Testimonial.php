<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Témoignage client, géré depuis l'administration.
 * Publication possible uniquement avec l'accord écrit du client (case « consent »).
 */
class Testimonial extends Model
{
    protected $fillable = ['name', 'photo', 'content', 'consent', 'on_home', 'published', 'sort'];

    protected $casts = [
        'content' => 'array',
        'consent' => 'boolean',
        'on_home' => 'boolean',
        'published' => 'boolean',
        'sort' => 'integer',
    ];

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('published', true)->where('consent', true)->orderBy('sort')->orderBy('id');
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

    public function photoUrl(): ?string
    {
        return $this->photo && str_starts_with($this->photo, '/') ? url($this->photo) : $this->photo;
    }

    /** Format attendu par les vues publiques. */
    public function toItem(?string $locale = null): array
    {
        return [
            'name' => $this->name,
            'photo' => $this->photoUrl(),
            'service' => (string) $this->t('service', $locale),
            'year' => (string) $this->t('detail', $locale),
            'text' => (string) $this->t('text', $locale),
        ];
    }

    /** Témoignages publiés, prêts à afficher. */
    public static function items(bool $homeOnly = false): array
    {
        return static::visible()
            ->when($homeOnly, fn ($q) => $q->where('on_home', true))
            ->get()
            ->map(fn (self $t) => $t->toItem())
            ->all();
    }
}
