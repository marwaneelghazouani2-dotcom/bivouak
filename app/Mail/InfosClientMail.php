<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * CU14 · RG16
 * Envoi : Mail::to($email)->send(new InfosClientMail([...]));  — visible dans Mailpit (http://localhost:8025)
 * Propriétaire : Marouane
 */
class InfosClientMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $donnees = [])
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Coordonnées de votre client');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.infos-client');
    }
}
