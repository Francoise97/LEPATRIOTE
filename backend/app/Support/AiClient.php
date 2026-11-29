<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class AiClient
{
    public static function isConfigured(): bool
    {
        return ! empty(Setting::get('ai_api_key'))
            && ! in_array(Setting::get('ai_provider'), [null, '', 'none'], true);
    }

    /**
     * Envoie un prompt et retourne la réponse texte du modèle.
     */
    public static function chat(string $prompt, ?string $system = null): string
    {
        $provider = Setting::get('ai_provider');
        $apiKey = Setting::get('ai_api_key');
        $model = Setting::get('ai_model') ?: match ($provider) {
            'mistral' => 'mistral-small-latest',
            'anthropic' => 'claude-haiku-4-5',
            default => 'gpt-4o-mini',
        };

        return match ($provider) {
            'openai', 'mistral' => self::openAiCompatible($apiKey, $model, $prompt, $system, $provider),
            'anthropic' => self::anthropic($apiKey, $model, $prompt, $system),
            default => throw new RuntimeException('Fournisseur IA non configuré ou non supporté.'),
        };
    }

    private static function openAiCompatible(string $apiKey, string $model, string $prompt, ?string $system, string $provider): string
    {
        $base = $provider === 'mistral' ? 'https://api.mistral.ai/v1' : 'https://api.openai.com/v1';

        $messages = [];
        if ($system) {
            $messages[] = ['role' => 'system', 'content' => $system];
        }
        $messages[] = ['role' => 'user', 'content' => $prompt];

        $response = Http::withToken($apiKey)
            ->timeout(60)
            ->post($base.'/chat/completions', [
                'model' => $model,
                'messages' => $messages,
                'temperature' => 0.7,
            ]);

        if ($response->failed()) {
            throw new RuntimeException('Erreur API '.$provider.' : '.$response->status().' '.Str::limit($response->body(), 200));
        }

        return trim($response->json('choices.0.message.content', ''));
    }

    private static function anthropic(string $apiKey, string $model, string $prompt, ?string $system): string
    {
        $response = Http::withHeaders([
            'x-api-key' => $apiKey,
            'anthropic-version' => '2023-06-01',
        ])->timeout(60)->post('https://api.anthropic.com/v1/messages', [
            'model' => $model,
            'max_tokens' => 2000,
            'system' => $system,
            'messages' => [['role' => 'user', 'content' => $prompt]],
        ]);

        if ($response->failed()) {
            throw new RuntimeException('Erreur API Anthropic : '.$response->status().' '.Str::limit($response->body(), 200));
        }

        return trim(collect($response->json('content', []))->pluck('text')->implode(''));
    }
}
