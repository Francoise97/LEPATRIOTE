<?php

namespace App\Support;

use App\Models\User;
use App\Notifications\ModerationAlert;

class ModerationNotifier
{
    public static function alert(string $kind, string $title, string $excerpt = '', ?string $url = null): void
    {
        $notification = new ModerationAlert($kind, $title, $excerpt, $url ?? route('admin.moderation.index'));

        User::whereIn('role', ['admin', 'editor'])->get()->each->notify($notification);
    }
}
