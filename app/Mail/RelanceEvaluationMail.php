<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * CU15 · RG18
 * Envoi : Mail::to($email)->send(new RelanceEvaluationMail([...]));  — visible dans Mailpit (http://localhost:8025)
 * Propriétaire : Lamiae
 */
class RelanceEvaluationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $donnees = [])
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Rappel : votre avis est attendu');
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.relance-evaluation',
            with: ['donnees' => $this->donnees],
        );
    }
}
