<?php

namespace App\Console\Commands;

use App\Models\Article;
use App\Models\Category;
use App\Models\Country;
use App\Models\NewsSource;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use SimplePie\SimplePie;

class ImportRssFeed extends Command
{
    protected $signature = 'rss:import {url?} {--source= : Identifiant d’une source vérifiée enregistrée} {--category= : Rubrique de secours (slug)} {--country= : Code ISO ou slug du pays}';

    protected $description = 'Importer les articles RSS en brouillon pour validation éditoriale';

    public function handle()
    {
        $source = null;
        if ($this->option('source')) {
            $source = NewsSource::query()
                ->whereKey($this->option('source'))
                ->where('is_active', true)
                ->where('is_trusted', true)
                ->first();

            if (! $source) {
                $this->error('La source est introuvable, inactive ou n’a pas été vérifiée.');

                return self::FAILURE;
            }
        }

        $url = $source?->feed_url ?? $this->argument('url');
        if (! $url || ! filter_var($url, FILTER_VALIDATE_URL) || ! in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)) {
            $this->error('Indiquez une URL de flux HTTP(S) valide ou une source enregistrée vérifiée.');

            return self::FAILURE;
        }

        $country = $source?->country;
        if (! $country && $this->option('country')) {
            $country = Country::query()
                ->where('code', strtoupper($this->option('country')))
                ->orWhere('slug', Str::slug($this->option('country')))
                ->first();
            if (! $country) {
                $this->error('Le pays indiqué est introuvable.');

                return self::FAILURE;
            }
        }
        $fallbackCategory = null;

        if ($this->option('category')) {
            $fallbackCategory = Category::active()
                ->where('slug', Str::slug($this->option('category')))
                ->first();

            if (! $fallbackCategory) {
                $this->error('La rubrique de secours indiquée est introuvable ou inactive.');

                return self::FAILURE;
            }
        }

        if (! $fallbackCategory && $source?->category_id) {
            $fallbackCategory = Category::active()->find($source->category_id);
        }

        $author = User::query()
            ->where('is_active', true)
            ->whereIn('role', ['admin', 'editor'])
            ->orderBy('id')
            ->first();

        if (! $author) {
            $this->error('Aucun compte actif administrateur ou éditeur ne peut être attribué aux articles importés.');

            return self::FAILURE;
        }

        $this->info("Importing from: {$url}");

        $feed = new SimplePie;
        $feed->set_feed_url($url);
        $feed->set_useragent('Mozilla/5.0 (compatible; LePatrioteBot/1.0; +https://lepatriote.local)');
        $feed->enable_cache(false);
        $feed->init();

        if ($feed->error()) {
            $this->error('Error: '.$feed->error());

            return 1;
        }

        $count = 0;
        $skippedWithoutCategory = 0;

        foreach ($feed->get_items() as $item) {
            $title = trim((string) $item->get_title());
            $feedContent = $item->get_content() ?: $item->get_description();
            $content = trim(html_entity_decode(strip_tags((string) $feedContent), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            $link = $item->get_permalink();
            $pubDate = $item->get_date();

            if ($title === '' || $content === '') {
                $this->line('Skipping an RSS item without a title or text.');

                continue;
            }

            $category = $this->resolveCategory($item, $fallbackCategory);

            if (! $category) {
                $skippedWithoutCategory++;
                $this->warn("Skipping (no matching category): {$title}");

                continue;
            }

            $slug = Str::slug($title);
            $existing = Article::where('slug', $slug)->first();

            if ($existing) {
                $this->line("Skipping (exists): {$title}");

                continue;
            }

            $description = trim(html_entity_decode(
                strip_tags((string) ($item->get_description() ?: $content)),
                ENT_QUOTES | ENT_HTML5,
                'UTF-8'
            ));

            Article::create([
                'title' => $title,
                'slug' => $slug,
                'content' => $content,
                'excerpt' => Str::limit($description, 500),
                'featured_image' => $this->importFeaturedImage($item),
                'category_id' => $category->id,
                'user_id' => $author->id,
                'source_url' => $link,
                'source_id' => $source?->id,
                'country_id' => $country?->id,
                'is_featured' => false,
                'is_breaking' => false,
                'status' => 'draft',
                'published_at' => null,
            ]);

            $count++;
            $this->line("Imported as draft in {$category->name}: {$title}");
        }

        $this->info("Imported {$count} articles as drafts.");

        if ($skippedWithoutCategory > 0) {
            $this->warn(
                "{$skippedWithoutCategory} item(s) were skipped because their RSS category does not match an active category. "
                .'Use --category=slug to choose a fallback category.'
            );
        }

        return self::SUCCESS;
    }

    private function importFeaturedImage($item): ?string
    {
        foreach ($this->candidateImageUrls($item) as $url) {
            $path = $this->downloadImage($url);

            if ($path) {
                return $path;
            }
        }

        return null;
    }

    private function candidateImageUrls($item): array
    {
        $urls = [];

        $enclosure = $item->get_enclosure(0);
        if ($enclosure) {
            $urls[] = $enclosure->get_link();
        }

        foreach (['thumbnail', 'content'] as $tag) {
            foreach ($item->get_item_tags('media', $tag) ?? [] as $media) {
                $url = $media['attribs']['']['url'] ?? null;
                if ($url) {
                    $urls[] = $url;
                }
            }
        }

        foreach ($item->get_item_tags('', 'image') ?? [] as $image) {
            $url = $image['attribs']['']['url'] ?? $image['data'] ?? null;
            if ($url && filter_var($url, FILTER_VALIDATE_URL)) {
                $urls[] = $url;
            }
        }

        $raw = (string) $item->get_content();
        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $raw, $m)) {
            $urls[] = html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        return array_values(array_unique(array_filter($urls, function ($url) {
            if (! is_string($url) || ! filter_var($url, FILTER_VALIDATE_URL)) {
                return false;
            }

            return in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true);
        })));
    }

    private function downloadImage(string $url): ?string
    {
        try {
            $context = stream_context_create(['http' => [
                'timeout' => 10,
                'user_agent' => 'LePatrioteBot/1.0 (+https://lepatriote.local)',
                'ignore_errors' => true,
            ]]);

            $data = @file_get_contents($url, false, $context);

            if ($data === false || strlen($data) < 100 || strlen($data) > 8 * 1024 * 1024) {
                return null;
            }

            $info = @getimagesizefromstring($data);
            if (! $info) {
                return null;
            }

            $extension = match ($info[2]) {
                IMAGETYPE_JPEG => 'jpg',
                IMAGETYPE_PNG => 'png',
                IMAGETYPE_GIF => 'gif',
                IMAGETYPE_WEBP => 'webp',
                IMAGETYPE_AVIF => 'avif',
                default => null,
            };

            if (! $extension) {
                return null;
            }

            if (in_array($extension, ['jpg', 'png'])) {
                $optimized = \App\Support\ImageOptimizer::compress($data, $extension);
                if ($optimized !== null) {
                    $data = $optimized;
                }
            }

            $filename = 'uploads/rss/'.Str::random(20).'.'.$extension;
            Storage::disk('public')->put($filename, $data);

            return $filename;
        } catch (\Throwable) {
            return null;
        }
    }

    private function resolveCategory($item, ?Category $fallbackCategory): ?Category
    {
        $categoryAliases = [
            'business' => 'economie',
            'economics' => 'economie',
            'economy' => 'economie',
            'culture' => 'culture',
            'international' => 'international',
            'politics' => 'politique',
            'politique' => 'politique',
            'society' => 'societe',
            'sports' => 'sport',
            'sport' => 'sport',
            'world' => 'international',
        ];

        foreach ($item->get_categories() ?? [] as $feedCategory) {
            $term = $feedCategory->get_label() ?: $feedCategory->get_term();

            if (! $term) {
                continue;
            }

            $slug = Str::slug($term);
            $slug = $categoryAliases[$slug] ?? $slug;

            $category = Category::active()->where('slug', $slug)->first();

            if ($category) {
                return $category;
            }
        }

        return $fallbackCategory;
    }
}
