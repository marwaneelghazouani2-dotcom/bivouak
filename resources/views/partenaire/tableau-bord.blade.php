{{-- Espace partenaire — BF-26 — Propriétaire : Lina --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@section('contenu')
    <div class="page-partenaire">
        <h1>{{ $titre }}</h1>

        <section class="grille" aria-label="Chiffres du partenaire">
            <article class="carte"><strong>{{ $chiffres['annonces'] }}</strong><br>Annonces</article>
            <article class="carte"><strong>{{ $chiffres['annonces_actives'] }}</strong><br>Annonces actives</article>
            <article class="carte"><strong>{{ $chiffres['reservations'] }}</strong><br>Réservations</article>
            <article class="carte"><strong>{{ $chiffres['reservations_attente'] }}</strong><br>Demandes en attente</article>
            <article class="carte"><strong>{{ $chiffres['reservations_terminees'] }}</strong><br>Locations terminées</article>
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
            </article>
        @empty
            <p>Aucune réservation pour le moment.</p>
        @endforelse
    </div>
@endsection
