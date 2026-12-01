{{-- Réclamations — BF-55 (priorité basse, pas encore de table) — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@section('contenu')
    <section class="admin-page" aria-labelledby="titre-reclamations">
        <p class="admin-page__eyebrow">Administration · BF-55</p>
        <h1 id="titre-reclamations">{{ $titre }}</h1>
        @if (count($reclamations) === 0)
            <p class="etat-vide">Aucune réclamation enregistrée pour le moment.</p>
        @else
            <div class="reclamation-liste">
                @foreach ($reclamations as $reclamation)
                    <article class="reclamation-ligne">
                        <div>
                            <strong>{{ $reclamation->objet }}</strong>
                            <span>{{ $reclamation->statut }} · {{ $reclamation->date_creation }}</span>
                            <p>{{ $reclamation->description }}</p>
                        </div>
                        @if ($reclamation->statut !== 'traitee')
                            <button class="btn bouton-traiter-reclamation" type="button" data-id="{{ $reclamation->id_reclamation }}">Traiter</button>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
