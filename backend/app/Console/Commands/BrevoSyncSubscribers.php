<?php

namespace App\Console\Commands;

use App\Models\Newsletter;
use App\Support\Brevo;
use Illuminate\Console\Command;

class BrevoSyncSubscribers extends Command
{
    protected $signature = 'newsletter:brevo-sync {--list= : ID de liste Brevo (optionnel)}';

    protected $description = 'Synchronise les abonnés newsletter confirmés vers Brevo';

    public function handle(): int
    {
        if (! Brevo::configured()) {
            $this->error('Clé API Brevo manquante — configurez-la dans Admin → E-mails (SMTP) ou via BREVO_API_KEY.');

            return self::FAILURE;
        }

        $listIds = $this->option('list') ? [(int) $this->option('list')] : [];
        $ok = 0;
        $fail = 0;

        Newsletter::where('status', 'active')
            ->whereNotNull('confirmed_at')
            ->chunkById(100, function ($subscribers) use ($listIds, &$ok, &$fail) {
                foreach ($subscribers as $subscriber) {
                    try {
                        Brevo::upsertContact($subscriber->email, [
                            'PRENOM' => null,
                            'SOURCE' => 'lepatriote.fr',
                            'CONFIRME_LE' => $subscriber->confirmed_at?->toDateString(),
                        ], $listIds);
                        $ok++;
                    } catch (\Throwable $e) {
                        $fail++;
                        $this->warn($subscriber->email.' : '.$e->getMessage());
                    }
                }
            });

        $this->info("Synchronisation terminée : {$ok} contact(s) OK, {$fail} échec(s).");

        return self::SUCCESS;
    }
}
