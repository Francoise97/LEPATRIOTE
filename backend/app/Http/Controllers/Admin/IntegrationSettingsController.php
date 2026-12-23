<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class IntegrationSettingsController extends Controller
{
    private const SOCIAL_NETWORKS = [
        'social_facebook' => 'Facebook',
        'social_x' => 'X (Twitter)',
        'social_youtube' => 'YouTube',
        'social_instagram' => 'Instagram',
        'social_tiktok' => 'TikTok',
        'social_whatsapp' => 'WhatsApp',
        'social_linkedin' => 'LinkedIn',
    ];

    public function edit()
    {
        $this->ensureAdministrator();

        $settings = [];
        foreach (['gtm_id', 'analytics_ga_id', 'analytics_matomo_url', 'analytics_matomo_id', 'ai_provider', 'ai_model', 'recaptcha_site_key', 'recaptcha_secret_key', ...array_keys(self::SOCIAL_NETWORKS)] as $key) {
            $settings[$key] = Setting::get($key);
        }
        $settings['ai_api_key_set'] = ! empty(Setting::get('ai_api_key'));
        $settings['recaptcha_secret_key_set'] = ! empty(Setting::get('recaptcha_secret_key'));
        $settings['sports_api_key_set'] = ! empty(Setting::get('sports_api_key'));

        // AdSense settings
        $settings['adsense_enabled'] = Setting::get('adsense_enabled', '0');
        $settings['adsense_global_code'] = Setting::get('adsense_global_code', '');
        $settings['adsense_header_ad'] = Setting::get('adsense_header_ad', '');
        $settings['adsense_article_ad'] = Setting::get('adsense_article_ad', '');
        $settings['adsense_sidebar_ad'] = Setting::get('adsense_sidebar_ad', '');
        $settings['adsense_footer_ad'] = Setting::get('adsense_footer_ad', '');
        $settings['adsense_ads_txt'] = Setting::get('adsense_ads_txt', '');
        $settings['adsense_meta_tag'] = Setting::get('adsense_meta_tag', '');

        return view('admin.integrations.edit', [
            'settings' => $settings,
            'socialNetworks' => self::SOCIAL_NETWORKS,
        ]);
    }

    public function update(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'gtm_id' => ['nullable', 'string', 'max:50', 'regex:/^(GTM-[A-Z0-9]+)?$/i'],
            'analytics_ga_id' => ['nullable', 'string', 'max:50', 'regex:/^(G-[A-Z0-9]+)?$/i'],
            'analytics_matomo_url' => ['nullable', 'url', 'max:255'],
            'analytics_matomo_id' => ['nullable', 'string', 'max:20'],
            'ai_provider' => ['nullable', 'in:openai,mistral,anthropic,none'],
            'ai_model' => ['nullable', 'string', 'max:80'],
            'ai_api_key' => ['nullable', 'string', 'max:255'],
            'recaptcha_site_key' => ['nullable', 'string', 'max:100'],
            'recaptcha_secret_key' => ['nullable', 'string', 'max:255'],
            'sports_api_key' => ['nullable', 'string', 'max:255'],
            // AdSense settings
            'adsense_enabled' => ['nullable', 'boolean'],
            'adsense_global_code' => ['nullable', 'string', 'max:5000'],
            'adsense_header_ad' => ['nullable', 'string', 'max:2000'],
            'adsense_article_ad' => ['nullable', 'string', 'max:2000'],
            'adsense_sidebar_ad' => ['nullable', 'string', 'max:2000'],
            'adsense_footer_ad' => ['nullable', 'string', 'max:2000'],
            'adsense_ads_txt' => ['nullable', 'string', 'max:500'],
            'adsense_meta_tag' => ['nullable', 'string', 'max:500'],
        ]);

        foreach (['gtm_id', 'analytics_ga_id', 'analytics_matomo_url', 'analytics_matomo_id', 'ai_provider', 'ai_model', 'recaptcha_site_key'] as $key) {
            Setting::set($key, (string) ($validated[$key] ?? ''), 'string', 'integrations');
        }
        if (! empty($validated['ai_api_key'])) {
            Setting::set('ai_api_key', $validated['ai_api_key'], 'string', 'integrations');
        } elseif ($request->boolean('ai_api_key_clear')) {
            Setting::set('ai_api_key', '', 'string', 'integrations');
        }
        if (! empty($validated['recaptcha_secret_key'])) {
            Setting::set('recaptcha_secret_key', $validated['recaptcha_secret_key'], 'string', 'integrations');
        } elseif ($request->boolean('recaptcha_secret_key_clear')) {
            Setting::set('recaptcha_secret_key', '', 'string', 'integrations');
        }
        if (! empty($validated['sports_api_key'])) {
            Setting::set('sports_api_key', $validated['sports_api_key'], 'string', 'integrations');
        } elseif ($request->boolean('sports_api_key_clear')) {
            Setting::set('sports_api_key', '', 'string', 'integrations');
        }
        if ($request->has('sports_api_key_clear') || ! empty($validated['sports_api_key'])) {
            \Illuminate\Support\Facades\Cache::forget('sports_scores_today');
        }

        // Save AdSense settings
        Setting::set('adsense_enabled', $request->boolean('adsense_enabled') ? '1' : '0', 'string', 'adsense');
        Setting::set('adsense_global_code', (string) ($validated['adsense_global_code'] ?? ''), 'string', 'adsense');
        Setting::set('adsense_header_ad', (string) ($validated['adsense_header_ad'] ?? ''), 'string', 'adsense');
        Setting::set('adsense_article_ad', (string) ($validated['adsense_article_ad'] ?? ''), 'string', 'adsense');
        Setting::set('adsense_sidebar_ad', (string) ($validated['adsense_sidebar_ad'] ?? ''), 'string', 'adsense');
        Setting::set('adsense_footer_ad', (string) ($validated['adsense_footer_ad'] ?? ''), 'string', 'adsense');
        Setting::set('adsense_ads_txt', (string) ($validated['adsense_ads_txt'] ?? ''), 'string', 'adsense');
        Setting::set('adsense_meta_tag', (string) ($validated['adsense_meta_tag'] ?? ''), 'string', 'adsense');

        foreach (self::SOCIAL_NETWORKS as $key => $label) {
            $request->validate([$key => ['nullable', 'url', 'max:255']]);
            Setting::set($key, (string) $request->input($key, ''), 'string', 'social');
        }

        return redirect()->route('admin.integrations.edit')->with('success', 'Les intégrations ont été mises à jour.');
    }

    public function export()
    {
        $this->ensureAdministrator();

        $settings = Setting::all()->pluck('value', 'key')->toArray();
        
        return response()->json($settings)
            ->header('Content-Disposition', 'attachment; filename="lepatriote-settings-' . now()->format('Y-m-d') . '.json"');
    }

    public function import(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:json', 'max:1024'],
        ]);

        $json = file_get_contents($validated['file']);
        $data = json_decode($json, true);

        if (! is_array($data)) {
            return back()->with('error', 'Le fichier JSON est invalide.');
        }

        foreach ($data as $key => $value) {
            Setting::set($key, $value, 'string', 'imported');
        }

        return back()->with('success', 'Les paramètres ont été importés avec succès.');
    }

    private function ensureAdministrator(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }
}
