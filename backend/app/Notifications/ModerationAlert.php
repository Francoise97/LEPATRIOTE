<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ModerationAlert extends Notification
{
    use Queueable;

    public function __construct(
        public string $kind,
        public string $title,
        public string $excerpt,
        public string $url,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $labels = [
            'comment' => 'Nouveau commentaire à modérer',
            'offer' => 'Nouvelle offre à valider',
            'message' => 'Nouveau message de contact',
        ];

        return (new MailMessage)
            ->subject('[Le Patriote] '.($labels[$this->kind] ?? 'Nouvel élément à modérer'))
            ->greeting('Bonjour')
            ->line($labels[$this->kind] ?? 'Un nouvel élément attend votre validation.')
            ->line('**'.$this->title.'**')
            ->line(\Illuminate\Support\Str::limit(strip_tags($this->excerpt), 200))
            ->action('Ouvrir la modération', route('admin.moderation.index'))
            ->line('Connectez-vous à l’administration pour traiter cet élément.');
    }
}
