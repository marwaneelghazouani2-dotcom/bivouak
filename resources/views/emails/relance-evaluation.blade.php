{{-- Email — CU15 · RG18 — Propriétaire : Lamiae --}}
<div style="font-family:Arial,sans-serif;color:#14281F">
    <h1 style="color:#1F4D3A">Votre avis est attendu</h1>
    <p>Bonjour {{ $donnees['destinataire'] ?? '' }},</p>
    <p>Le délai J+{{ $donnees['jours'] ?? 2 }} est arrivé. Merci de prendre quelques instants pour partager votre retour.</p>
    @if (! empty($donnees['reservation']))
        <p>
            <a href="{{ url(($donnees['role'] ?? 'client') === 'partenaire'
                ? '/partenaire/evaluations/'.$donnees['reservation']->id_reservation
                : '/client/evaluations/'.$donnees['reservation']->id_reservation) }}"
               style="display:inline-block;background:#C4501B;color:white;padding:12px 18px;border-radius:8px;text-decoration:none">
                Donner mon avis
            </a>
        </p>
    @endif
</div>
