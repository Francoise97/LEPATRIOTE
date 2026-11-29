<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Schema;

class MailSettings
{
    public const KEYS = [
        'mail_mailer',
        'mail_host',
        'mail_port',
        'mail_username',
        'mail_password',
        'mail_encryption',
        'mail_from_address',
        'mail_from_name',
        'brevo_api_key',
    ];

    public static function apply(): void
    {
        try {
            if (! Schema::hasTable('settings')) {
                return;
            }
        } catch (\Throwable) {
            return;
        }

        try {
            $mailer = Setting::get('mail_mailer');

            if ($mailer) {
                config(['mail.default' => $mailer]);
            }

            if ($mailer === 'smtp' || Setting::get('mail_host')) {
                config(['mail.mailers.smtp' => array_filter([
                    'transport' => 'smtp',
                    'host' => Setting::get('mail_host'),
                    'port' => (int) (Setting::get('mail_port') ?: 587),
                    'encryption' => Setting::get('mail_encryption') ?: 'tls',
                    'username' => Setting::get('mail_username'),
                    'password' => Setting::get('mail_password'),
                ], fn ($value) => $value !== null && $value !== '')]);
            }

            if ($from = Setting::get('mail_from_address')) {
                config(['mail.from.address' => $from]);
            }

            if ($name = Setting::get('mail_from_name')) {
                config(['mail.from.name' => $name]);
            }
        } catch (\Throwable) {
            // La configuration .env reste utilisée en cas d'erreur.
        }
    }
}
