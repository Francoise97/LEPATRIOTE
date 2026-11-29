<?php

namespace App\Console\Commands;

use App\Models\Comment;
use Illuminate\Console\Command;

class PurgeRejectedComments extends Command
{
    protected $signature = 'comments:purge-rejected {--days=30 : Ancienneté en jours}';

    protected $description = 'Supprime définitivement les commentaires refusés anciens';

    public function handle(): int
    {
        $days = (int) $this->option('days');

        $count = Comment::where('status', 'rejected')
            ->where('created_at', '<=', now()->subDays($days))
            ->delete();

        $this->info("{$count} commentaire(s) refusé(s) de plus de {$days} jour(s) supprimé(s).");

        return self::SUCCESS;
    }
}
