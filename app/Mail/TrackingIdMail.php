<?php

namespace App\Mail;

use App\Models\TrackingPurchase;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TrackingIdMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public readonly TrackingPurchase $purchase,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Your '.config('app.name').' tracking ID: '.$this->purchase->tracking_id,
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.tracking-id',
        );
    }
}
