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
        'video_url',
        'media_type',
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

    /**
     * Obtenir l'URL embed pour les vidéos YouTube/Vimeo
     */
    public function getVideoEmbedUrl(): ?string
    {
        if (!$this->video_url) {
            return null;
        }

        // YouTube
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([a-zA-Z0-9_-]+)/', $this->video_url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1] . '?autoplay=1&mute=1&rel=0&modestbranding=1&controls=0&showinfo=0&loop=1&playlist=' . $matches[1];
        }

        // Vimeo
        if (preg_match('/vimeo\.com\/(\d+)/', $this->video_url, $matches)) {
            return 'https://player.vimeo.com/video/' . $matches[1] . '?autoplay=1&muted=1&loop=1&background=1';
        }

        // Si c'est déjà un lien embed ou un fichier direct
        return $this->video_url;
    }
}
