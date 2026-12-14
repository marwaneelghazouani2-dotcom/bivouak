<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Email au partenaire après la confirmation : nom, téléphone et adresse du client (CU14 · RG16)
 * Envoyé par l'agent : php artisan agent:infos-client
 * Propriétaire : Marouane
 */
class InfosClientMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Réservation confirmée : coordonnées de votre client');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.infos-client');
    }
}
