<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = ['article_id', 'session_id'];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
