<?php

namespace App\Console\Commands;

use App\Support\ImageOptimizer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class OptimizeImages extends Command
{
    protected $signature = 'images:optimize {--dry-run : Afficher les gains sans modifier les fichiers}';

    protected $description = 'Recompresse les images JPEG/PNG des uploads (max 1920px, qualité 80) pour réduire le poids';

    public function handle(): int
    {
        $disk = Storage::disk('public');
        $processed = $saved = 0;
        $totalBefore = $totalAfter = 0;

        foreach ($disk->allFiles('uploads') as $path) {
            $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            if (! in_array($ext, ['jpg', 'jpeg', 'png'])) {
                continue;
            }

            $before = $disk->size($path);
            $optimized = ImageOptimizer::compress($disk->get($path), $ext === 'png' ? 'png' : 'jpg');

            if ($optimized === null || strlen($optimized) >= $before) {
                continue;
            }

            $processed++;
            $totalBefore += $before;
            $totalAfter += strlen($optimized);
            $saved += $before - strlen($optimized);

            if (! $this->option('dry-run')) {
                $disk->put($path, $optimized);
            }
        }

        $this->info(sprintf(
            '%s : %d image(s) optimisée(s), %.1f Ko → %.1f Ko (−%.1f Ko)',
            $this->option('dry-run') ? '[dry-run]' : 'Terminé',
            $processed,
            $totalBefore / 1024,
            $totalAfter / 1024,
            $saved / 1024,
        ));

        return self::SUCCESS;
    }
}
