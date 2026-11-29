<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * BF-04
 * Envoi : Mail::to($email)->send(new CodeConnexionMail([...]));  — visible dans Mailpit (http://localhost:8025)
 * Propriétaire : Ilyass
 */
class CodeConnexionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $donnees = [])
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Votre code de connexion');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.code-connexion');
    }
}
