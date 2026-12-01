{{-- Email — CU15 · RG17 — Propriétaire : Lamiae --}}
<div style="font-family:Arial,sans-serif;color:#14281F">
    <h1 style="color:#1F4D3A">Comment s’est passée votre location ?</h1>
    <p>Bonjour {{ $donnees['destinataire'] ?? '' }},</p>
    @if (($donnees['mode'] ?? 'client') === 'partenaire')
        <p>Votre avis nous aide à améliorer la confiance entre les propriétaires et les clients Bivouak.</p>
    @else
        <p>Votre avis nous aide à améliorer la qualité du matériel et des échanges sur Bivouak.</p>
    @endif
    @if (! empty($donnees['reservation']))
        <p>Réservation n°{{ $donnees['reservation']->id_reservation }}</p>
        @if (($donnees['mode'] ?? 'client') !== 'partenaire')
            <p>
                <a href="{{ url('/client/evaluations/'.$donnees['reservation']->id_reservation) }}"
                   style="display:inline-block;background:#C4501B;color:white;padding:12px 18px;border-radius:8px;text-decoration:none">
                    Évaluer cette location
                </a>
            </p>
        @endif
    @endif
</div>
