<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pronostic extends Model
{
    protected $fillable = [
        'sport',
        'home_team',
        'away_team',
        'match_at',
        'home_pct',
        'draw_pct',
        'away_pct',
        'home_form',
        'away_form',
        'analysis_url',
        'is_correct',
    ];

    protected $casts = [
        'match_at' => 'datetime',
        'is_correct' => 'boolean',
    ];

    public function scopeUpcoming($query)
    {
        return $query->where('match_at', '>=', now()->startOfDay());
    }

    public function scopeDecided($query)
    {
        return $query->whereNotNull('is_correct');
    }

    public function formDots(?string $form): array
    {
        return collect(str_split(strtoupper((string) $form)))
            ->map(fn (string $letter) => match ($letter) {
                'V' => 'win',
                'N' => 'draw',
                default => 'loss',
            })
            ->all();
    }
}
