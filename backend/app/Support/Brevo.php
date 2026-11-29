<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class Brevo
{
    private const BASE = 'https://api.brevo.com/v3';

    public static function apiKey(): ?string
    {
        $key = \App\Models\Setting::get('brevo_api_key') ?: env('BREVO_API_KEY');

        return filled($key) ? $key : null;
    }

    public static function configured(): bool
    {
        return filled(static::apiKey());
    }

    public static function request(string $method, string $path, array $payload = [])
    {
        $key = static::apiKey();

        if (! $key) {
            throw new RuntimeException('Clé API Brevo non configurée (admin → E-mails ou BREVO_API_KEY).');
        }

        $response = Http::withToken($key)
            ->acceptJson()
            ->timeout(30)
            ->{$method}(static::BASE.$path, $payload);

        if ($response->failed()) {
            throw new RuntimeException('Brevo API '.$response->status().': '.$response->body());
        }

        return $response->json();
    }

    public static function upsertContact(string $email, array $attributes = [], array $listIds = []): array
    {
        return static::request('post', '/contacts', array_filter([
            'email' => $email,
            'attributes' => $attributes ?: null,
            'listIds' => $listIds ?: null,
            'updateEnabled' => true,
        ], fn ($v) => $v !== null));
    }

    public static function sendEmail(string $to, string $subject, string $html, ?string $replyTo = null): array
    {
        return static::request('post', '/smtp/email', array_filter([
            'sender' => [
                'email' => config('mail.from.address'),
                'name' => config('mail.from.name'),
            ],
            'to' => [['email' => $to]],
            'subject' => $subject,
            'htmlContent' => $html,
            'replyTo' => $replyTo ? ['email' => $replyTo] : null,
        ], fn ($v) => $v !== null));
    }

    public static function account(): array
    {
        return static::request('get', '/account');
    }
}
