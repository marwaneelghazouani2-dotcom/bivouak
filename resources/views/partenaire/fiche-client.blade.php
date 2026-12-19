{{-- Fiche client — CU11 · BF-27 · RG22 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-form-evaluation-client]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    event.preventDefault();
                    const donnees = new FormData(form);
                    const body = {
                        id_reservation: Number(donnees.get('id_reservation')),
                        note_client: Number(donnees.get('note_client')),
                        commentaire: donnees.get('commentaire') || null,
                        criteres_client: {}
                    };
                    donnees.forEach((value, key) => {
                        const correspondance = key.match(/^criteres_client\[(.+)\]$/);
                        if (correspondance) body.criteres_client[correspondance[1]] = Number(value);
                    });
                    api('POST', form.dataset.endpoint, body)
                        .then((result) => {
                            form.querySelector('[data-message]').textContent = result.message;
                            form.reset();
                            form.querySelectorAll('input, select, textarea, button').forEach((champ) => champ.disabled = true);
                        })
                        .catch((result) => {
                            const erreurs = result.data?.errors;
                            form.querySelector('[data-message]').textContent = erreurs
                                ? Object.values(erreurs).flat().join(' ')
                                : result.data?.message || 'Impossible d’enregistrer l’évaluation.';
                        });
                });
            });
        });
    </script>
@endpush

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partenaire.css') }}">
@endpush

@section('contenu')
    <div class="page-partenaire">
        <h1>{{ $titre }}</h1>

        <section class="carte">
            <h2>Informations du client</h2>

            <p>
                <strong>Nom complet :</strong>
                {{ $client->nom_complet ?: 'Non renseigné' }}
            </p>

            <p>
                <strong>Surnom :</strong>
                {{ $client->surnom ?: 'Non renseigné' }}
            </p>

            <p>
                <strong>Nombre d'objets loués :</strong>
                {{ $nombreObjetsLoues }}
            </p>

            @if ($coordonneesVisibles)
                <p>
                    <strong>Email :</strong>
                    {{ $client->email ?: 'Non renseigné' }}
                </p>

                <p>
                    <strong>Téléphone :</strong>
                    {{ $client->telephone ?: 'Non renseigné' }}
                </p>

                <p>
                    <strong>Adresse :</strong>
                    {{ $client->adresse ?: 'Non renseignée' }}
                </p>
            @else
                <p role="status">
                    Les coordonnées du client seront accessibles lorsqu'une
                    réservation sera confirmée, en cours ou terminée.
                </p>
            @endif
        </section>

        <section class="carte">
            <h2>Évaluation du client</h2>

            @if ($noteClient)
                <p>
                    <strong>Note moyenne :</strong>
                    {{ number_format((float) $noteClient->note_moyenne, 2, ',', ' ') }}/5
                </p>

                <p>
                    <strong>Nombre d'avis publiés :</strong>
                    {{ $noteClient->nb_avis }}
                </p>
            @else
                <p>Aucun avis publié pour ce client.</p>
            @endif
        </section>

        <section class="carte" aria-labelledby="titre-avis-client">
            <h2 id="titre-avis-client">Avis publiés à propos du client</h2>

            @forelse ($avisClient as $avis)
                <article class="carte">
                    <p><strong>Note :</strong> {{ $avis->note_client }}/5</p>

                    @if ($avis->commentaire)
                        <p>{{ $avis->commentaire }}</p>
                    @else
                        <p>Aucun commentaire écrit.</p>
                    @endif

                    @if ($avis->criteres_client)
                        <ul>
                            @foreach ($avis->criteres_client as $critere => $note)
                                <li>{{ $critere }} : {{ $note }}/5</li>
                            @endforeach
                        </ul>
                    @endif

                    <p>
                        <small>
                            Location : {{ $avis->reservation->annonce->titre ?? 'Annonce indisponible' }}
                            · Publié le {{ \Illuminate\Support\Carbon::parse($avis->date_publication ?? $avis->date_evaluation)->format('d/m/Y') }}
                        </small>
                    </p>
                </article>
            @empty
                <p>Aucun avis publié pour ce client.</p>
            @endforelse
        </section>

        <section class="carte">
            <h2>Historique des réservations</h2>

            @if ($reservations->isEmpty())
                <p>Aucune réservation trouvée.</p>
            @else
                @foreach ($reservations as $reservation)
                    <article class="carte">
                        <h3>
                            {{ $reservation->annonce->titre ?? 'Annonce indisponible' }}
                        </h3>

                        <p>
                            <strong>Réservation :</strong>
                            #{{ $reservation->id_reservation }}
                        </p>

                        <p>
                            <strong>Date de début :</strong>
                            {{ \Illuminate\Support\Carbon::parse($reservation->date_debut)->format('d/m/Y') }}
                        </p>

                        <p>
                            <strong>Date de fin :</strong>
                            {{ \Illuminate\Support\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}
                        </p>

                        <p>
                            <strong>Statut :</strong>
                            <span class="statut statut--{{ \Illuminate\Support\Str::slug($reservation->statut) }}">{{ $reservation->libelleStatut() }}</span>
                        </p>

                        <p>
                            <strong>Prix journalier appliqué :</strong>
                            {{ number_format((float) $reservation->prix_jour_applique, 2, ',', ' ') }}
                        </p>

                        <p>
                            <strong>Livraison :</strong>
                            {{ $reservation->avec_livraison ? 'Oui' : 'Non' }}
                        </p>

                        @if ($reservation->avec_livraison)
                            <p>
                                <strong>Frais de livraison :</strong>
                                {{ number_format((float) $reservation->frais_livraison, 2, ',', ' ') }}
                            </p>
                        @endif

                        @if ($reservation->statut === \App\Models\Reservation::STATUT_TERMINEE)
                            @if ($reservation->evaluationPartenaire)
                                <p><strong>Évaluation envoyée.</strong></p>
                            @else
                                <form id="evaluation-{{ $reservation->id_reservation }}" data-form-evaluation-client data-endpoint="{{ route('api.partenaire.evaluations', [], false) }}">
                                    @csrf
                                    <input type="hidden" name="id_reservation" value="{{ $reservation->id_reservation }}">
                                    <label>Sympathie du client
                                        <select name="note_client" required>
                                            <option value="">Choisir une note</option>
                                            @for ($note = 1; $note <= 5; $note++)
                                                <option value="{{ $note }}">{{ $note }}/5</option>
                                            @endfor
                                        </select>
                                    </label>
                                    @foreach (['Ponctualité', 'Soin du matériel', 'Communication', 'Respect des consignes'] as $critere)
                                        <label>{{ $critere }}
                                            <select name="criteres_client[{{ $critere }}]" required>
                                                <option value="">Choisir une note</option>
                                                @for ($note = 1; $note <= 5; $note++)
                                                    <option value="{{ $note }}">{{ $note }}/5</option>
                                                @endfor
                                            </select>
                                        </label>
                                    @endforeach
                                    <label>Commentaire
                                        <textarea name="commentaire" maxlength="5000" rows="4"></textarea>
                                    </label>
                                    <p data-message role="status"></p>
                                    <button type="submit" class="btn">Envoyer l'évaluation</button>
                                </form>
                            @endif
                        @endif
                    </article>
                @endforeach
            @endif
        </section>

        <p>
            <a href="{{ route('partenaire.demandes') }}">
                Retour aux demandes
            </a>
        </p>
    </div>
@endsection
