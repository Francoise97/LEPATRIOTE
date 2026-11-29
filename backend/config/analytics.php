<?php

return [
    // Google Analytics 4 : définir ANALYTICS_GA_ID=G-XXXXXXX dans .env
    'ga_id' => env('ANALYTICS_GA_ID'),

    // Matomo (auto-hébergé possible) : ANALYTICS_MATOMO_URL + ANALYTICS_MATOMO_ID
    'matomo_url' => env('ANALYTICS_MATOMO_URL'),
    'matomo_id' => env('ANALYTICS_MATOMO_ID'),
];
