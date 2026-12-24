{{-- Suivi des réservations — Administration --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@section('contenu')
    <section class="admin-page" aria-labelledby="titre-reservations-admin">
        <header class="admin-page__entete">
            <h1 id="titre-reservations-admin">{{ $titre }}</h1>
        </header>

        <div class="admin-reservation-statistiques" aria-label="Réservations par statut">
            @foreach (\App\Models\Reservation::LIBELLES as $statut => $libelle)
                <article>
                    <span>{{ $libelle }}</span>
                    <strong>{{ $statistiques[$statut] ?? 0 }}</strong>
                </article>
            @endforeach
        </div>

        <form class="admin-reservation-filtre" method="GET" action="{{ route('admin.reservations') }}">
            <label for="filtre-statut-reservation">Filtrer par statut</label>
            <select id="filtre-statut-reservation" name="statut">
                <option value="">Toutes les réservations</option>
                @foreach (\App\Models\Reservation::LIBELLES as $statut => $libelle)
                    <option value="{{ $statut }}" @selected($statutSelectionne === $statut)>{{ $libelle }}</option>
                @endforeach
            </select>
            <button class="btn" type="submit">Filtrer</button>
        </form>

        <div class="admin-reservations-liste">
            @forelse ($reservations as $reservation)
                <article class="admin-reservation-ligne">
                    <header>
                        <div>
                            <span class="admin-reservation-reference">Réservation #{{ $reservation->id_reservation }}</span>
                            <h2>{{ $reservation->annonce?->titre ?? 'Annonce indisponible' }}</h2>
                        </div>
                        <span class="statut statut--{{ \Illuminate\Support\Str::slug($reservation->statut) }}">
                            {{ $reservation->libelleStatut() }}
                        </span>
                    </header>
                    <div class="admin-reservation-infos">
                        <p><span>Client</span>{{ $reservation->client?->surnom ?? 'Compte indisponible' }}</p>
                        <p><span>Partenaire</span>{{ $reservation->annonce?->partenaire?->surnom ?? 'Compte indisponible' }}</p>
                        <p><span>Période</span>{{ \Illuminate\Support\Carbon::parse($reservation->date_debut)->format('d/m/Y') }} – {{ \Illuminate\Support\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}</p>
                        <p><span>Montant</span>{{ number_format($reservation->montantTotal(), 2, ',', ' ') }} MAD</p>
                    </div>
                    <p class="admin-reservation-date">Demande reçue le {{ \Illuminate\Support\Carbon::parse($reservation->date_demande)->format('d/m/Y à H\hi') }}</p>
                </article>
            @empty
                <div class="client-etat-vide">
                    <h2>Aucune réservation</h2>
                    <p>Aucune réservation ne correspond à ce filtre.</p>
                </div>
            @endforelse
        </div>

        {{ $reservations->links() }}
    </section>
@endsection
