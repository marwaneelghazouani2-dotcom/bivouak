{{-- Évaluations à donner — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@section('contenu')
    <section class="admin-page" aria-labelledby="titre-evaluations">
        <h1 id="titre-evaluations">{{ $titre }}</h1>
        <p>Les réservations terminées et qui n’ont pas encore été évaluées apparaissent ici.</p>

        @forelse ($reservations as $reservation)
            <article class="moderation-ligne">
                <div>
                    <h2>{{ $reservation->annonce->titre ?? 'Annonce indisponible' }}</h2>
                    <p>
                        Du {{ \Illuminate\Support\Carbon::parse($reservation->date_debut)->format('d/m/Y') }}
                        au {{ \Illuminate\Support\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}
                    </p>
                </div>
                <a class="btn" href="{{ route('client.evaluations', ['reservationId' => $reservation->id_reservation]) }}">
                    Évaluer cette location
                </a>
            </article>
        @empty
            <p class="reclamation-vide">Aucune réservation terminée n’attend votre évaluation.</p>
        @endforelse
    </section>
@endsection
