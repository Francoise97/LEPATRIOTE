<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Advertisement extends Model
{
    // Constantes pour les emplacements disponibles
    public const PLACEMENT_HOME = 'home';
    public const PLACEMENT_SIDEBAR = 'sidebar';
    public const PLACEMENT_FOOTER = 'footer';
    public const PLACEMENT_TOP_BANNER = 'top_banner';
    public const PLACEMENT_IN_ARTICLE = 'in_article';
    public const PLACEMENT_POST_ARTICLE = 'post_article';

    public const PLACEMENTS = [
        self::PLACEMENT_HOME => 'Page d\'accueil',
        self::PLACEMENT_SIDEBAR => 'Barre latérale',
        self::PLACEMENT_FOOTER => 'Pied de page',
        self::PLACEMENT_TOP_BANNER => 'Bandeau supérieur rotatif',
        self::PLACEMENT_IN_ARTICLE => 'Dans l\'article',
        self::PLACEMENT_POST_ARTICLE => 'Après l\'article',
    ];

    protected $fillable = [
        'title',
        'image_path',
        'target_url',
        'placement',
        'is_active',
        'starts_at',
        'ends_at',
        'sort_order',
        'rotation_interval',
        'after_paragraph',
        'impressions_count',
        'clicks_count',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'rotation_interval' => 'integer',
        'after_paragraph' => 'integer',
        'impressions_count' => 'integer',
        'clicks_count' => 'integer',
    ];

    public function scopeCurrentlyVisible($query)
    {
        return $query->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($query) => $query->whereNull('ends_at')->orWhere('ends_at', '>=', now()));
    }

    public function scopeByPlacement($query, string $placement)
    {
        return $query->where('placement', $placement);
    }

    public function incrementImpressions(): void
    {
        $this->increment('impressions_count');
    }

    public function incrementClicks(): void
    {
        $this->increment('clicks_count');
    }

    public function getClickThroughRateAttribute(): float
    {
        if ($this->impressions_count === 0) {
            return 0.0;
        }

        return round(($this->clicks_count / $this->impressions_count) * 100, 2);
    }
}
