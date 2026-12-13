{{-- Fiche client — CU11 · BF-27 · RG22 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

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
