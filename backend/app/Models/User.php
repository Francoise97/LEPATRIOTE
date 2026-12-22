<?php

namespace App\Models;

use App\Models\UserSubscription;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'bio',
        'avatar',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isEditor()
    {
        return $this->role === 'editor' || $this->role === 'admin';
    }

    public function subscription()
    {
        return $this->hasOne(UserSubscription::class);
    }

    public function hasActiveSubscription()
    {
        return $this->subscription && $this->subscription->status === 'active' && $this->subscription->ends_at > now();
    }

    public function isAuthor()
    {
        return $this->role === 'author' || $this->role === 'editor' || $this->role === 'admin';
    }
}
