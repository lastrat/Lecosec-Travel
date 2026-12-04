<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'ip',
        'page',
        'user_agent',
        'referer',
    ];

    /** Signatures des robots, aperçus de liens et outils automatiques. */
    public const BOT_PATTERN = 'bot|crawl|spider|slurp|facebookexternalhit|whatsapp|preview|curl|wget|python|headless|lighthouse|monitor|scan';

    public static function isBot(?string $userAgent): bool
    {
        return $userAgent === null || trim($userAgent) === '' || preg_match('/' . self::BOT_PATTERN . '/i', $userAgent) === 1;
    }

    /** Exclut les robots (utile pour les données enregistrées avant le filtrage à l'entrée). */
    public function scopeHumans($query)
    {
        return $query->whereNotNull('user_agent')->where('user_agent', '!=', '')
            ->whereRaw('LOWER(user_agent) NOT REGEXP ?', [self::BOT_PATTERN]);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month);
    }
}
