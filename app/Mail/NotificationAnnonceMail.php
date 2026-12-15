<?php

namespace App\Mail;

use App\Models\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;

/**
 * Email aux clients abonnés : les nouvelles annonces publiées (CU17 · RG23)
 * Un seul email par client et par passage de l'agent, avec toutes les nouvelles annonces.
 * Envoyé par l'agent : php artisan agent:notifications
 * Propriétaire : Marouane
 */
class NotificationAnnonceMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Client $client, public Collection $annonces)
    {
    }

    public function envelope(): Envelope
    {
        $sujet = $this->annonces->count() === 1
            ? 'Nouvelle annonce sur Bivouak : ' . $this->annonces->first()->titre
            : $this->annonces->count() . ' nouvelles annonces sur Bivouak';

        return new Envelope(subject: $sujet);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.notification-annonce');
    }
}
