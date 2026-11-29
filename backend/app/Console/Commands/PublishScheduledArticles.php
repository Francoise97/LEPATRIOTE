<?php

namespace App\Console\Commands;

use App\Models\Article;
use Illuminate\Console\Command;

class PublishScheduledArticles extends Command
{
    protected $signature = 'articles:publish-scheduled';

    protected $description = 'Publie les articles planifiés dont la date est arrivée';

    public function handle(): int
    {
        $count = Article::where('status', 'scheduled')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->update(['status' => 'published']);

        $this->info("{$count} article(s) programmé(s) publié(s).");

        return self::SUCCESS;
    }
}
