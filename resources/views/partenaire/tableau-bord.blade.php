{{-- Espace partenaire — BF-26 — Propriétaire : Lina --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@section('contenu')
    <div class="page-partenaire">
        <h1>{{ $titre }}</h1>

        <section class="grille" aria-label="Chiffres du partenaire">
            <article class="carte"><strong>{{ $chiffres['annonces'] }}</strong><br>Annonces</article>
            <article class="carte"><strong>{{ $chiffres['annonces_actives'] }}</strong><br>Annonces actives</article>
            <article class="carte"><strong>{{ $chiffres['reservations'] }}</strong><br>Réservations</article>
            <a class="carte" href="{{ route('partenaire.demandes') }}">
                <strong>{{ $chiffres['reservations_attente'] }}</strong><br>Demandes en attente
            </a>
            <article class="carte"><strong>{{ $chiffres['reservations_terminees'] }}</strong><br>Locations terminées</article>
        </section>

        <section aria-labelledby="titre-gains">
            <h2 id="titre-gains">Mes gains</h2>
            <div class="grille">
                <article class="carte">
                    <strong>{{ number_format($gains['total'], 2, ',', ' ') }} MAD</strong>
                    <br>Total gagné
                </article>
                <article class="carte">
                    <strong>{{ $gains['locations'] }}</strong>
                    <br>Locations comptées
                </article>
            </div>

            <h3>Gains par mois</h3>
            @forelse ($gains['par_mois'] as $mois => $montant)
                <article class="carte">
                    <strong>{{ \Carbon\Carbon::createFromFormat('Y-m', $mois)->locale('fr')->isoFormat('MMMM YYYY') }}</strong>
                    · {{ number_format($montant, 2, ',', ' ') }} MAD
                </article>
            @empty
                <p>Aucun gain enregistré pour le moment.</p>
            @endforelse
        </section>

        <h2>Mes annonces</h2>
        @forelse ($annonces as $annonce)
            <article class="carte">
                <strong>{{ $annonce->titre }}</strong>
                · {{ $annonce->ville }}
                · <span class="statut statut--{{ \Illuminate\Support\Str::slug($annonce->statut) }}">{{ $annonce->libelleStatut() }}</span>
            </article>
        @empty
            <p>Vous n'avez pas encore publié d'annonce.</p>
        @endforelse

        <h2>Dernières réservations</h2>
        @forelse ($reservations as $reservation)
            <article class="carte">
                Réservation #{{ $reservation->id_reservation }}
                · du {{ \Carbon\Carbon::parse($reservation->date_debut)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}
                · <span class="statut statut--{{ \Illuminate\Support\Str::slug($reservation->statut) }}">{{ $reservation->libelleStatut() }}</span>
                @if ($reservation->statut === 'Terminee')
                    · <a href="{{ route('factures.telecharger', $reservation->id_reservation) }}" target="_blank" rel="noopener">Facture (PDF)</a>
                @endif
            </article>
        @empty
            <p>Aucune réservation pour le moment.</p>
        @endforelse
    </div>
@endsection
