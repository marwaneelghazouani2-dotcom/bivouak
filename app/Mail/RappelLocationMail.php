<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/**
 * Rappel envoyé la veille du début et la veille de la fin d'une location (BF-47)
 * Envoyé par l'agent EnvoyerRappels (php artisan agent:rappels)
 * Propriétaire : Ilyass
 */
class RappelLocationMail extends Mailable
{
    /** @param 'debut'|'fin' $moment */
    public function __construct(
        public Reservation $reservation,
        public string $moment,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->moment === 'debut'
                ? 'Bivouak : votre location commence demain'
                : 'Bivouak : votre location se termine demain',
        );
    }

    public function content(): Content
    {
        // Vue Blade : resources/views/emails/rappel-location.blade.php ($reservation et $moment y sont disponibles)
        return new Content(view: 'emails.rappel-location');
    }
}