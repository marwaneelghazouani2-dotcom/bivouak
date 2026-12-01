{{-- Email — CU15 · RG17 — Propriétaire : Lamiae --}}
<div style="font-family:Arial,sans-serif;color:#14281F">
    <h1 style="color:#1F4D3A">Comment s’est passée votre location ?</h1>
    <p>Bonjour {{ $donnees['destinataire'] ?? '' }},</p>
    <p>Votre avis nous aide à améliorer la qualité du matériel et des échanges sur Bivouak.</p>
    @if (! empty($donnees['reservation']))
        <p>Réservation n°{{ $donnees['reservation']->id_reservation }}</p>
        <p>
            <a href="{{ url(($donnees['role'] ?? 'client') === 'partenaire'
                ? '/partenaire/evaluations/'.$donnees['reservation']->id_reservation
                : '/client/evaluations/'.$donnees['reservation']->id_reservation) }}"
               style="display:inline-block;background:#C4501B;color:white;padding:12px 18px;border-radius:8px;text-decoration:none">
                Évaluer cette location
            </a>
        </p>
    @endif
</div>
