<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TransactionalMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $heading,
        public array $lines = [],
        public ?string $actionUrl = null,
        public ?string $actionText = null,
        public string $subjectLine = '',
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->subjectLine ?: $this->heading);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.transactional');
    }
}
