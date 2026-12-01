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
        @endif
    </section>
@endsection
