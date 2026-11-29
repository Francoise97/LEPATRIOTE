<?php

namespace App\Console\Commands;

use App\Models\Newsletter;
use App\Support\Brevo;
use Illuminate\Console\Command;

class BrevoSendCampaign extends Command
{
    protected $signature = 'newsletter:brevo-send
                            {subject : Objet de la campagne}
                            {--body= : Corps du message (HTML ou texte simple)}
                            {--file= : Fichier contenant le corps du message}
                            {--limit=0 : Nombre max d\'envois (0 = tous)}
                            {--dry-run : Afficher sans envoyer}';

    protected $description = 'Envoie une campagne newsletter via l’API Brevo aux abonnés confirmés';

    public function handle(): int
    {
        $body = $this->option('file')
            ? file_get_contents($this->option('file'))
            : $this->option('body');

        if (! $body) {
            $this->error('Fournissez --body="..." ou --file=chemin.txt');

            return self::FAILURE;
        }

        $body = nl2br(e($body));
        $limit = (int) $this->option('limit');
        $dryRun = (bool) $this->option('dry-run');

        $query = Newsletter::where('status', 'active')->whereNotNull('confirmed_at');
        if ($limit > 0) {
            $query->limit($limit);
        }
        $total = $query->count();

        if ($dryRun) {
            $this->info("DRY-RUN : « {$this->argument('subject')} » serait envoyé à {$total} abonné(s).");

            return self::SUCCESS;
        }

        if (! Brevo::configured()) {
            $this->error('Clé API Brevo manquante — configurez-la dans Admin → E-mails (SMTP) ou via BREVO_API_KEY.');

            return self::FAILURE;
        }

        $sent = 0;
        $fail = 0;

        $query->chunkById(50, function ($subscribers) use ($body, &$sent, &$fail) {
            foreach ($subscribers as $subscriber) {
                $unsubscribe = $subscriber->token ? route('newsletter.unsubscribe', $subscriber->token) : null;
                $html = $body.'<hr style="border:none;border-top:1px solid #eee;margin:24px 0 12px;">'
                    .'<p style="font-size:12px;color:#666;">Vous recevez cet e-mail car vous êtes abonné à la newsletter de '
                    .e(config('site.name')).'. '
                    .($unsubscribe ? '<a href="'.e($unsubscribe).'">Se désinscrire</a>' : 'Contactez-nous pour vous désinscrire.')
                    .'</p>';

                try {
                    Brevo::sendEmail($subscriber->email, $this->argument('subject'), $html);
                    $sent++;
                } catch (\Throwable $e) {
                    $fail++;
                    $this->warn($subscriber->email.' : '.$e->getMessage());
                }
            }
        });

        \App\Models\ActivityLog::record('newsletter.brevo-send', 'Campagne Brevo « '.$this->argument('subject').' » : '.$sent.' envoyé(s), '.$fail.' échec(s)');

        $this->info("Campagne terminée : {$sent} e-mail(s) envoyé(s), {$fail} échec(s).");

        return self::SUCCESS;
    }
}
