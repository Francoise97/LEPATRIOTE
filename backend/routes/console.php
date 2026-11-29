<?php

use App\Models\NewsSource;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    NewsSource::query()
        ->where('is_active', true)
        ->where('is_trusted', true)
        ->orderBy('id')
        ->each(function (NewsSource $source) {
            $exitCode = Artisan::call('rss:import', ['--source' => $source->id]);

            if ($exitCode !== 0) {
                logger()->warning('Import RSS échoué', [
                    'source' => $source->name,
                    'feed_url' => $source->feed_url,
                    'output' => Artisan::output(),
                ]);
            } else {
                $source->update(['last_imported_at' => now()]);
            }
        });
})->hourly()->name('rss-import-all-sources')->withoutOverlapping();

Schedule::command('backup:database')->dailyAt('03:00')->name('database-backup')->withoutOverlapping();
Schedule::command('moderation:digest')->dailyAt('07:30')->name('moderation-digest')->withoutOverlapping();
Schedule::command('articles:publish-scheduled')->everyFiveMinutes()->name('publish-scheduled')->withoutOverlapping();
Schedule::command('comments:purge-rejected')->dailyAt('04:00')->name('purge-rejected-comments')->withoutOverlapping();
Schedule::command('images:optimize')->weekly()->name('optimize-images')->withoutOverlapping();
