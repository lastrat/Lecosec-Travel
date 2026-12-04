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

    public function scopeNewRequests($query)
    {
        return $query->where('status', 'new');
    }

    public function scopeByService($query, string $service)
    {
        return $query->where('service_type', $service);
    }
}
