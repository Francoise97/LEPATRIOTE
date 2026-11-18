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
