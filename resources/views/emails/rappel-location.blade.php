{{-- Email de rappel — BF-47 — Propriétaire : Ilyass. Variables : $reservation, $moment ('debut' ou 'fin') --}}
@php
    $titre = $reservation->annonce->titre ?? 'votre location';
    $debut = \Carbon\Carbon::parse($reservation->date_debut)->format('d/m/Y');
    $fin = \Carbon\Carbon::parse($reservation->date_fin)->format('d/m/Y');
@endphp
<div style="font-family: Arial, sans-serif; color: #14281F; max-width: 480px;">
    <h1 style="color: #1F4D3A; font-size: 22px;">Bivouak</h1>
    <p>Bonjour,</p>
    @if ($moment === 'debut')
        <p>Votre location <strong>« {{ $titre }} »</strong> commence demain, le <strong>{{ $debut }}</strong>.</p>
        <p>Elle se termine le {{ $fin }}. Bonne sortie !</p>
    @else
        <p>Votre location <strong>« {{ $titre }} »</strong> se termine demain, le <strong>{{ $fin }}</strong>.</p>
        <p>Pensez à rendre l'objet au partenaire dans l'état où vous l'avez reçu.</p>
    @endif
    <p style="color: #5b6660; font-size: 13px;">L'équipe Bivouak</p>
</div>