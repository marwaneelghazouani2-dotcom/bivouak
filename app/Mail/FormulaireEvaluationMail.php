<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * CU15 · RG17
 * Envoi : Mail::to($email)->send(new FormulaireEvaluationMail([...]));  — visible dans Mailpit (http://localhost:8025)
 * Propriétaire : Lamiae
 */
class FormulaireEvaluationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $donnees = [])
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Comment s\'est passée votre location ?');
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.formulaire-evaluation',
            with: ['donnees' => $this->donnees],
        );
    }
}
