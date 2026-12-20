{{-- Évaluations à donner — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@section('contenu')
    <section class="client-page client-page--evaluations" aria-labelledby="titre-evaluations">
        <header class="client-page-entete">
            <h1 id="titre-evaluations">{{ $titre }}</h1>
            <p>Votre avis aide la communauté à louer en toute confiance.</p>
        </header>

        @forelse ($reservations as $reservation)
            <article class="evaluation-a-donner">
                <span class="evaluation-a-donner__icone" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                    </svg>
                </span>
                <div class="evaluation-a-donner__infos">
                    <span class="evaluation-a-donner__repere">Location terminée</span>
                    <h2>{{ $reservation->annonce->titre ?? 'Annonce indisponible' }}</h2>
                    <p>
                        Du {{ \Illuminate\Support\Carbon::parse($reservation->date_debut)->format('d/m/Y') }}
                        au {{ \Illuminate\Support\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}
                    </p>
                </div>
                <a class="btn evaluation-a-donner__action" href="{{ route('client.evaluations', ['reservationId' => $reservation->id_reservation]) }}">
                    Donner mon avis
                </a>
            </article>
        @empty
            <div class="client-etat-vide evaluations-vide">
                <span class="client-etat-vide__icone" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                    </svg>
                </span>
                <h2>Aucun avis à donner pour le moment</h2>
                <p>Quand une location sera terminée, vous pourrez partager votre expérience ici.</p>
            </div>
        @endforelse
    </section>
@endsection
