<?php

namespace App\Console\Commands;

use App\Mail\TransactionalMail;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\JobOffer;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class ModerationDigest extends Command
{
    protected $signature = 'moderation:digest';

    protected $description = 'Envoie un récapitulatif quotidien des éléments en attente de modération';

    public function handle(): int
    {
        $comments = Comment::where('status', 'pending')->count();
        $offers = JobOffer::where('status', 'pending')->count();
        $messages = ContactMessage::where('is_read', false)->count();

        if ($comments + $offers + $messages === 0) {
            $this->info('Rien en attente — aucun e-mail envoyé.');

            return self::SUCCESS;
        }

        $lines = [
            'Bonjour,',
            'Voici ce qui attend votre modération ce matin :',
            '- Commentaires en attente : '.$comments,
            '- Offres d’emploi à valider : '.$offers,
            '- Messages de contact non lus : '.$messages,
        ];

        $total = $comments + $offers + $messages;
        $sent = 0;

        User::where('is_active', true)->whereIn('role', ['admin', 'editor'])->get()->each(function (User $user) use ($lines, $total, &$sent) {
            try {
                Mail::to($user->email)->send(new TransactionalMail(
                    heading: 'Modération — '.now()->format('d/m/Y'),
                    lines: $lines,
                    actionUrl: route('admin.moderation.index'),
                    actionText: 'Ouvrir la modération',
                    subjectLine: 'Le Patriote — '.$total.' élément(s) à modérer',
                ));
                $sent++;
            } catch (\Throwable $e) {
                $this->warn('Échec pour '.$user->email.' : '.$e->getMessage());
            }
        });

        $this->info("Récapitulatif envoyé à {$sent} membre(s) de la rédaction.");

        return self::SUCCESS;
    }
}
