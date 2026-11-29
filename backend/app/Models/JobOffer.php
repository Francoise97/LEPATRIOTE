<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class JobOffer extends Model
{
    public const TYPES = [
        'emploi' => 'Emploi',
        'stage' => 'Stage',
        'alternance' => 'Alternance',
        'benevolat' => 'Bénévolat',
        'bourse' => 'Bourse',
        'appel' => 'Appel d’offres',
    ];

    public const STATUSES = [
        'pending' => 'En attente',
        'published' => 'Publiée',
    ];

    protected $fillable = [
        'title',
        'slug',
        'company',
        'location',
        'job_type',
        'contract_type',
        'description',
        'contact_email',
        'contact_url',
        'deadline',
        'is_active',
        'status',
        'views_count',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'deadline' => 'date',
    ];

    protected static function booted(): void
    {
        static::saving(function (JobOffer $offer) {
            if (empty($offer->slug)) {
                $offer->slug = static::uniqueSlug($offer->title);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where('status', 'published')
            ->where(fn ($q) => $q->whereNull('deadline')->orWhere('deadline', '>=', now()->toDateString()));
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->job_type] ?? ucfirst($this->job_type);
    }

    private static function uniqueSlug(string $title): string
    {
        $slug = Str::slug($title);
        $original = $slug;
        $i = 2;

        while (static::where('slug', $slug)->exists()) {
            $slug = $original.'-'.$i++;
        }

        return $slug;
    }
}
