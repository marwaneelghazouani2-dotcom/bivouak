@forelse ($reservations as $r)
    @php($debut = \Carbon\Carbon::parse($r->date_debut)->format('d/m/Y'))
    @php($fin = \Carbon\Carbon::parse($r->date_fin)->format('d/m/Y'))
    @php($photo = $r->annonce?->photos->first())
    <article class="reservation-carte" data-reservation-card="{{ $r->id_reservation }}">
        <div class="reservation-carte__visuel">
            @if ($photo)
                <img src="{{ asset('storage/' . $photo->url) }}"
                     alt="Photo de {{ $r->annonce->titre ?? 'l’objet réservé' }}"
                     loading="lazy"
                     decoding="async">
            @else
                <div class="reservation-carte__sans-photo" role="img" aria-label="Aucune photo disponible pour cet objet">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="m3 17 5.5-6 3.5 4 3-3 6 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        <circle cx="8.5" cy="7.5" r="1.5" stroke="currentColor" stroke-width="1.7"/>
                        <rect x="2.5" y="3.5" width="19" height="17" rx="2.5" stroke="currentColor" stroke-width="1.7"/>
                    </svg>
                    <span>Photo indisponible</span>
                </div>
            @endif
        </div>
        <div class="reservation-carte__details">
            <h3>{{ $r->annonce->titre ?? 'Annonce #' . $r->id_annonce }}</h3>
            <p class="reservation-carte__meta"><span class="statut statut--{{ \Illuminate\Support\Str::slug($r->statut) }}">{{ $r->libelleStatut() }}</span> Du {{ $debut }} au {{ $fin }} · {{ $r->nbJours() }} jour(s) · {{ $r->montantTotal() }} MAD</p>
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
            @if ($r->evaluationPartenaire)
                <aside class="reservation-avis-partenaire" aria-label="Évaluation publiée par le partenaire">
                    <div class="reservation-avis-partenaire__entete">
                        <strong>Évaluation du partenaire</strong>
                        <span aria-label="Note {{ $r->evaluationPartenaire->note_client }} sur 5">
                            <span aria-hidden="true">★</span> {{ $r->evaluationPartenaire->note_client }}/5
                        </span>
                    </div>
                    @if ($r->evaluationPartenaire->commentaire)
                        <p>{{ $r->evaluationPartenaire->commentaire }}</p>
                    @endif
                    @if ($r->evaluationPartenaire->criteres_client)
                        <ul>
                            @foreach ($r->evaluationPartenaire->criteres_client as $critere => $note)
                                <li>{{ $critere }} <strong>{{ $note }}/5</strong></li>
                            @endforeach
                        </ul>
                    @endif
                    <small>
                        Publiée le {{ \Illuminate\Support\Carbon::parse($r->evaluationPartenaire->date_publication ?? $r->evaluationPartenaire->date_evaluation)->format('d/m/Y') }}
                    </small>
                    @include('partials.signaler-avis-form', [
                        'action' => route('client.avis-partenaire.signaler', ['id' => $r->evaluationPartenaire->id_eval_partenaire]),
                    ])
                </aside>
            @endif
            @if ($r->peutEtreAnnulee())
                <button type="button" class="btn-annuler" data-id="{{ $r->id_reservation }}">Annuler</button>
            @endif
        </div>
    </article>
@empty
    <p>Vous n'avez aucune réservation.</p>
@endforelse
