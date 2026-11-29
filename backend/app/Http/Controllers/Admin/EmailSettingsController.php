<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TransactionalMail;
use App\Models\Setting;
use App\Support\MailSettings;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class EmailSettingsController extends Controller
{
    public function edit()
    {
        $this->ensureAdministrator();

        return view('admin.emails.edit', [
            'settings' => [
                'mail_mailer' => Setting::get('mail_mailer', config('mail.default', 'log')),
                'mail_host' => Setting::get('mail_host', config('mail.mailers.smtp.host')),
                'mail_port' => Setting::get('mail_port', config('mail.mailers.smtp.port', 587)),
                'mail_username' => Setting::get('mail_username', config('mail.mailers.smtp.username')),
                'mail_password' => Setting::get('mail_password', ''),
                'mail_encryption' => Setting::get('mail_encryption', config('mail.mailers.smtp.encryption', 'tls')),
                'mail_from_address' => Setting::get('mail_from_address', config('mail.from.address')),
                'mail_from_name' => Setting::get('mail_from_name', config('mail.from.name', config('site.name'))),
                'brevo_api_key' => Setting::get('brevo_api_key', env('BREVO_API_KEY')),
            ],
            'hasPassword' => filled(Setting::get('mail_password')),
            'hasBrevoKey' => filled(Setting::get('brevo_api_key') ?: env('BREVO_API_KEY')),
        ]);
    }

    public function update(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'mail_mailer' => ['required', 'in:log,smtp'],
            'mail_host' => ['nullable', 'string', 'max:255', 'required_if:mail_mailer,smtp'],
            'mail_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'mail_username' => ['nullable', 'string', 'max:255'],
            'mail_password' => ['nullable', 'string', 'max:255'],
            'mail_encryption' => ['nullable', 'in:tls,ssl,null'],
            'mail_from_address' => ['required', 'email', 'max:255'],
            'mail_from_name' => ['required', 'string', 'max:120'],
            'brevo_api_key' => ['nullable', 'string', 'max:255'],
        ]);

        foreach (MailSettings::KEYS as $key) {
            if (in_array($key, ['mail_password', 'brevo_api_key'], true) && blank($validated[$key] ?? null)) {
                continue; // On conserve l'ancien secret si le champ est vide.
            }
            if (array_key_exists($key, $validated)) {
                Setting::set($key, (string) $validated[$key], 'string', 'mail');
            }
        }

        return redirect()->route('admin.emails.edit')->with('success', 'Configuration e-mail enregistrée.');
    }

    public function test(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'test_email' => ['required', 'email', 'max:255'],
        ]);

        try {
            Mail::to($validated['test_email'])->send(new TransactionalMail(
                heading: 'Test d’envoi — '.config('site.name'),
                lines: [
                    'Si vous lisez cet e-mail, la configuration SMTP fonctionne correctement.',
                    'Expéditeur : '.config('mail.from.address').' · Transport : '.config('mail.default'),
                ],
                actionUrl: route('home'),
                actionText: 'Voir le site',
            ));

            return back()->with('success', 'E-mail de test envoyé à '.$validated['test_email'].'.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Échec de l’envoi : '.$e->getMessage());
        }
    }

    private function ensureAdministrator(): void
    {
        abort_unless(auth()->user()?->isAdmin(), 403);
    }
}
