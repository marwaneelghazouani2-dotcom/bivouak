{{-- Email au partenaire après confirmation — CU14 · RG16 — Propriétaire : Marouane. Variable : $reservation --}}
@php
    $client = $reservation->client;
    $annonce = $reservation->annonce;
    $debut = \Carbon\Carbon::parse($reservation->date_debut)->format('d/m/Y');
    $fin = \Carbon\Carbon::parse($reservation->date_fin)->format('d/m/Y');
@endphp
<div style="font-family: Arial, sans-serif; color: #14281F; max-width: 480px;">
    <h1 style="color: #1F4D3A; font-size: 22px;">Bivouak</h1>
    <p>Bonjour {{ $annonce->partenaire->nom_complet ?? '' }},</p>
    <p>La location de <strong>« {{ $annonce->titre }} »</strong> du <strong>{{ $debut }}</strong> au <strong>{{ $fin }}</strong> est confirmée.
        Voici les coordonnées de votre client pour organiser la remise de l'objet :</p>
    <table style="border-collapse: collapse; margin: 12px 0;">
        <tr><td style="padding: 4px 12px 4px 0; color: #5b6660;">Nom</td><td><strong>{{ $client->nom_complet }}</strong></td></tr>
        <tr><td style="padding: 4px 12px 4px 0; color: #5b6660;">Téléphone</td><td>{{ $client->telephone ?: 'non renseigné' }}</td></tr>
        <tr><td style="padding: 4px 12px 4px 0; color: #5b6660;">Adresse</td><td>{{ $client->adresse ?: 'non renseignée' }}</td></tr>
    </table>
    <p>Montant de la location : <strong>{{ number_format($reservation->montantTotal(), 2, ',', ' ') }} MAD</strong>
        ({{ $reservation->nbJours() }} jour(s)).</p>
    <p style="color: #5b6660; font-size: 13px;">Ces coordonnées vous sont transmises uniquement pour cette location
        (loi 09-08 sur la protection des données personnelles). Merci de ne pas les utiliser à d'autres fins.</p>
    <p style="color: #5b6660; font-size: 13px;">L'équipe Bivouak</p>
</div>
