@forelse ($reservations as $r)
    @php($debut = \Carbon\Carbon::parse($r->date_debut)->format('d/m/Y'))
    @php($fin = \Carbon\Carbon::parse($r->date_fin)->format('d/m/Y'))
    <article data-reservation-card="{{ $r->id_reservation }}">
        <h3>{{ $r->annonce->titre ?? 'Annonce #' . $r->id_annonce }}</h3>
        <p><span class="statut statut--{{ \Illuminate\Support\Str::slug($r->statut) }}">{{ $r->libelleStatut() }}</span> Du {{ $debut }} au {{ $fin }} · {{ $r->nbJours() }} jour(s) · {{ $r->montantTotal() }} MAD</p>
        @switch ($r->statut)
            @case ('En attente')
                <p>En attente de la confirmation du partenaire, au plus tard le {{ $r->limiteReponse()->format('d/m à H\hi') }}.
                   Sans réponse, la demande sera annulée automatiquement.</p>
                @break
            @case ('Confirmee')
                <p>Confirmée : la location commence le {{ $debut }}.</p>
                @break
            @case ('En cours')
                <p>Location en cours, jusqu'au {{ $fin }}.</p>
                @break
            @case ('Terminee')
                <p>Location terminée. <a href="{{ route('factures.telecharger', $r->id_reservation) }}" target="_blank" rel="noopener">Télécharger la facture (PDF)</a></p>
                @break
            @case ('Refusee')
                <p>Le partenaire n'a pas pu accepter cette demande.</p>
                @break
            @case ('Annulee')
                <p>Vous avez annulé cette réservation.</p>
                @break
        @endswitch
        @if ($r->peutEtreAnnulee())
            <button type="button" class="btn-annuler" data-id="{{ $r->id_reservation }}">Annuler</button>
        @endif
    </article>
@empty
    <p>Vous n'avez aucune réservation.</p>
@endforelse
