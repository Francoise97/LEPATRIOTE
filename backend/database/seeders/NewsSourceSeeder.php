<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Country;
use App\Models\NewsSource;
use Illuminate\Database\Seeder;

class NewsSourceSeeder extends Seeder
{
    public function run(): void
    {
        $sources = [
            [
                'name' => 'Le Monde',
                'feed_url' => 'https://www.lemonde.fr/rss/une.xml',
                'website_url' => 'https://www.lemonde.fr',
                'category_slug' => 'international',
                'country_code' => 'FR',
            ],
            [
                'name' => 'Togo First',
                'feed_url' => 'https://www.togofirst.com/fr/rss-fr',
                'website_url' => 'https://www.togofirst.com',
                'category_slug' => 'societe',
                'country_code' => 'TG',
            ],
            [
                'name' => 'Togo Actualité',
                'feed_url' => 'https://www.togoactualite.com/feed',
                'website_url' => 'https://www.togoactualite.com',
                'category_slug' => 'societe',
                'country_code' => 'TG',
            ],
        ];

        foreach ($sources as $data) {
            NewsSource::updateOrCreate(
                ['feed_url' => $data['feed_url']],
                [
                    'name' => $data['name'],
                    'website_url' => $data['website_url'],
                    'category_id' => Category::where('slug', $data['category_slug'])->value('id'),
                    'country_id' => Country::where('code', $data['country_code'])->value('id'),
                    'is_trusted' => true,
                    'is_active' => true,
                ]
            );
        }
    }
}
