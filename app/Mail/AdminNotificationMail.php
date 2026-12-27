<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<int, array{label: string, value: string}>  $details
     */
    public function __construct(
        public readonly string $eventSubject,
        public readonly string $heading,
        public readonly string $intro,
        public readonly array $details = [],
        public readonly ?string $replyToEmail = null,
        public readonly ?string $replyToName = null,
    ) {}

    public function envelope(): Envelope
    {
        $replyTo = [];

        if ($this->replyToEmail !== null && $this->replyToEmail !== '') {
            $replyTo[] = new Address($this->replyToEmail, (string) ($this->replyToName ?? ''));
        }

        return new Envelope(
            from: new Address((string) config('tracking.support_email'), (string) config('app.name')),
            replyTo: $replyTo,
            subject: $this->eventSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.admin-notification',
        );
    }
}
