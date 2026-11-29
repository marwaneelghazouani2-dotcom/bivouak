<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * CU17 · RG23
 * Envoi : Mail::to($email)->send(new NotificationAnnonceMail([...]));  — visible dans Mailpit (http://localhost:8025)
 * Propriétaire : Marouane
 */
class NotificationAnnonceMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $donnees = [])
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Nouvelle annonce près de chez vous');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.notification-annonce');
    }
}
