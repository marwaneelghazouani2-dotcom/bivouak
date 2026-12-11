{{-- Tableau de bord — CU21 · BF-54 — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@section('contenu')
    <section class="admin-page tableau-bord-admin" aria-labelledby="titre-tableau-bord">
        <h1 id="titre-tableau-bord">{{ $titre }}</h1>

        <div class="statistiques-admin">
            <article class="statistique-admin">
                <h2>Utilisateurs</h2>
                <p>{{ number_format($nombreUtilisateurs, 0, ',', ' ') }}</p>
            </article>
            <article class="statistique-admin">
                <h2>Annonces</h2>
                <p>{{ number_format($nombreAnnonces, 0, ',', ' ') }}</p>
            </article>
            <article class="statistique-admin">
                <h2>Réservations</h2>
                <p>{{ number_format($nombreReservations, 0, ',', ' ') }}</p>
            </article>
            <article class="statistique-admin">
                <h2>Premium actives</h2>
                <p>{{ number_format($nombrePremiumActives, 0, ',', ' ') }}</p>
                <small>En page d’accueil</small>
            </article>
        </div>
    </section>
@endsection
