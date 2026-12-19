{{-- Évaluations des clients — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@section('contenu')
    <section class="admin-page" aria-labelledby="titre-evaluations-clients">
        <h1 id="titre-evaluations-clients">{{ $titre }}</h1>
        <p>Les clients de vos locations terminées et qui n’ont pas encore été évalués apparaissent ici.</p>

        @forelse ($reservations as $reservation)
            <article class="moderation-ligne">
                <div>
                    <h2>{{ $reservation->client->surnom }}</h2>
                    <p>{{ $reservation->annonce->titre }}</p>
                    <p>
                        Location du {{ \Illuminate\Support\Carbon::parse($reservation->date_debut)->format('d/m/Y') }}
                        au {{ \Illuminate\Support\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}
                    </p>
                </div>
                <a class="btn" href="{{ route('partenaire.fiche-client', ['id' => $reservation->id_client]) }}#evaluation-{{ $reservation->id_reservation }}">
                    Évaluer ce client
                </a>
            </article>
        @empty
            <p class="reclamation-vide">Aucune location terminée n’attend l’évaluation d’un client.</p>
        @endforelse
    </section>
@endsection
