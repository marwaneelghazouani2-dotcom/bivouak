<?php
namespace App\Services;

/**
 * Envoi des emails de l'agent via SMTP (acteur secondaire « Service de messagerie »).
 * En local avec Docker, tous les emails arrivent dans Mailpit : http://localhost:8025
 * Chaque envoi doit être enregistré dans le journal (Models\JournalEmail, section 9).
 * Propriétaire : Marouane
 */
class Mailer
{
    // TODO : envoyer(string $destinataire, string $sujet, string $vue, array $donnees): bool
}
