<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CodeReinitialisationMotDePasseMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $donnees = []) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Code de réinitialisation de votre mot de passe');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.code-reinitialisation-mot-de-passe');
    }
}
