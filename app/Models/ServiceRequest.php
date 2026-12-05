<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class ServiceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_type',
        'full_name',
        'email',
        'phone',
        'message',
        'service_specific',
        'status',
        'marketing_consent',
        'quality',
        'source',
        'referrer',
        'landing_page',
        'source_page',
        'campaign',
    ];

    /** Qualité de la demande, évaluée par l'équipe (libellé, aide, classes de la pastille). */
    public const QUALITIES = [
        'hot' => ['Chaude', 'Projet sérieux et proche, prête à avancer.', 'bg-red-50 text-red-700'],
        'warm' => ['Tiède', 'Intéressée, à relancer.', 'bg-amber-50 text-amber-800'],
        'cold' => ['Froide', 'Simple renseignement ou projet lointain.', 'bg-sky-50 text-sky-700'],
        'invalid' => ['Non pertinente', 'Faux numéro, hors sujet, doublon ou spam.', 'bg-ink-100 text-ink-600'],
    ];

    protected $casts = [
        'service_specific' => 'array',
        'marketing_consent' => 'boolean',
        'created_at' => 'datetime',
    ];

    /**
     * Libellé lisible du statut (la valeur brute reste new / in_progress / treated).
     */
    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->status) {
                'new' => 'Nouvelle',
                'in_progress' => 'En cours',
                'treated' => 'Traitée',
                default => ucfirst((string) $this->status),
            },
        );
    }

    /**
     * Libellé lisible du type de demande (en français pour l'administration).
     */
    protected function serviceLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => __('ui.request_types.' . $this->service_type, [], 'fr'),
        );
    }

    public function qualityLabel(): string
    {
        return self::QUALITIES[$this->quality][0] ?? 'Non évaluée';
    }

    public function scopeNewRequests($query)
    {
        return $query->where('status', 'new');
    }

    public function scopeByService($query, string $service)
    {
        return $query->where('service_type', $service);
    }
}
