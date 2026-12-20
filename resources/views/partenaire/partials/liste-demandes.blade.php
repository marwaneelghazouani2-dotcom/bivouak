@if ($demandes->isEmpty())
    <section class="demandes-vide" aria-live="polite">
        <svg viewBox="0 0 48 48" fill="none" aria-hidden="true">
            <rect x="7" y="11" width="34" height="27" rx="5" stroke="currentColor" stroke-width="2"/>
            <path d="M8 16h32M15 25h8m-8 6h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            <circle cx="14" cy="13.5" r="1" fill="currentColor"/>
            <circle cx="19" cy="13.5" r="1" fill="currentColor"/>
        </svg>
        <h2>Tout est à jour</h2>
        <p>Vous n’avez aucune demande de réservation en attente.</p>
    </section>
@else
    <div class="demandes-resume">
        <span>{{ $demandes->count() }} demande{{ $demandes->count() === 1 ? '' : 's' }} en attente</span>
        <p>Les demandes sans réponse avant l’échéance sont refusées automatiquement.</p>
    </div>
    <div class="liste-demandes">
        @foreach ($demandes as $demande)
            @php($photo = $demande->annonce->photos->first())
            <article
                class="carte-demande"
                data-demande-card
                data-demande-id="{{ $demande->id_reservation }}"
            >
                <div class="carte-demande__photo">
                    @if ($photo)
                        <img src="{{ asset('storage/' . $photo->url) }}" alt="{{ $demande->annonce->titre }}" loading="lazy" decoding="async">
                    @else
                        <div class="carte-demande__photo-vide" role="img" aria-label="Aucune photo disponible">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="m3 17 5.5-6 3.5 4 3-3 6 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                <circle cx="8.5" cy="7.5" r="1.5" stroke="currentColor" stroke-width="1.7"/>
                                <rect x="2.5" y="3.5" width="19" height="17" rx="2.5" stroke="currentColor" stroke-width="1.7"/>
                            </svg>
                            <span>Photo indisponible</span>
                        </div>
                    @endif
                </div>

                <div class="carte-demande__contenu">
                    <div class="carte-demande__entete">
                        <div>
                            <p class="carte-demande__numero">Réservation n°{{ $demande->id_reservation }}</p>
                            <h2>{{ $demande->annonce->titre }}</h2>
                        </div>
                        <span class="statut statut--{{ \Illuminate\Support\Str::slug($demande->statut) }}" data-demande-statut>{{ $demande->libelleStatut() }}</span>
                    </div>

                    <div class="demande-client">
                        <span class="demande-client__avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($demande->client->surnom ?: $demande->client->nom_complet ?: 'C', 0, 1)) }}</span>
                        <div class="demande-client__identite">
                            <span>Demandeur</span>
                            <strong>{{ $demande->client->nom_complet ?: 'Client' }}</strong>
                            <span>{{ $demande->client->surnom ?: '' }}</span>
                        </div>
                        <a class="lien-profil-demande" href="{{ route('partenaire.fiche-client', ['id' => $demande->id_client]) }}">
                            Voir le profil et les avis
                        </a>
                    </div>

                    <dl class="demande-details">
                        <div>
                            <dt>Période de location</dt>
                            <dd>Du {{ \Carbon\Carbon::parse($demande->date_debut)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y') }}</dd>
                            <small>{{ $demande->nbJours() }} jour(s)</small>
                        </div>
                        <div>
                            <dt>Prix par jour</dt>
                            <dd>{{ number_format((float) $demande->prix_jour_applique, 2, ',', ' ') }} MAD</dd>
                        </div>
                        <div>
                            <dt>Livraison</dt>
                            <dd>{{ $demande->avec_livraison ? 'Oui' : 'Non' }}</dd>
                            @if ($demande->avec_livraison)
                                <small>Frais : {{ number_format((float) $demande->frais_livraison, 2, ',', ' ') }} MAD</small>
                            @endif
                        </div>
                        <div class="demande-details__total">
                            <dt>Montant total</dt>
                            <dd>{{ number_format($demande->montantTotal(), 2, ',', ' ') }} MAD</dd>
                        </div>
                    </dl>

                    <div class="demande-echeance">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <p>
                            Reçue le {{ \Carbon\Carbon::parse($demande->date_demande)->format('d/m/Y à H\hi') }}.
                            à traiter avant le <strong>{{ $demande->limiteReponse()->format('d/m à H\hi') }}</strong>
                            (sinon la demande est refusée automatiquement).
                        </p>
                    </div>

                    <div class="actions-demande">
                        <button
                            type="button"
                            class="action-demande action-demande--accepter"
                            data-demande-action="accepter"
                            data-url="{{ route('api.partenaire.demandes.accepter', ['id' => $demande->id_reservation]) }}"
                        >
                            Accepter la demande
                        </button>
                        <button
                            type="button"
                            class="action-demande action-demande--refuser"
                            data-demande-action="refuser"
                            data-url="{{ route('api.partenaire.demandes.refuser', ['id' => $demande->id_reservation]) }}"
                        >
                            Refuser
                        </button>
                    </div>
                    <p class="demande-message" data-demande-message role="status" aria-live="polite"></p>
                </div>
            </article>
        @endforeach
    </div>
@endif
