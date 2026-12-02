<?php

namespace App\Mail;

use App\Models\Reservation;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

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
        $titre = e($this->reservation->annonce->titre ?? 'votre location');
        $debut = e($this->reservation->date_debut);
        $fin   = e($this->reservation->date_fin);

        $phrase = $this->moment === 'debut'
            ? "Votre location « {$titre} » commence demain ({$debut})."
            : "Votre location « {$titre} » se termine demain ({$fin}). Pensez à rendre l'objet.";

        return new Content(htmlString: "<p>Bonjour,</p><p>{$phrase}</p><p>L'équipe Bivouak</p>");
    }
}