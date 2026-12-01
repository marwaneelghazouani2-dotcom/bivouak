{{-- Tableau de bord — CU21 · BF-54 — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@section('contenu')
    <section class="admin-page" aria-labelledby="titre-dashboard">
        <p class="admin-page__eyebrow">Administration · CU21</p>
        <h1 id="titre-dashboard">{{ $titre }}</h1>

        <div class="dashboard-cartes">
            @foreach ($statistiques as $libelle => $valeur)
                <article class="dashboard-carte">
                    <strong>{{ $valeur }}</strong>
                    <span>{{ ucfirst($libelle) }}</span>
                </article>
            @endforeach
        </div>

        <nav class="admin-raccourcis" aria-label="Accès rapides">
            <a class="btn" href="{{ route('admin.categories') }}">Gérer les catégories</a>
            <a class="btn" href="{{ route('admin.utilisateurs') }}">Gérer les utilisateurs</a>
            <a class="btn" href="{{ route('admin.moderation') }}">Modérer</a>
        </nav>
    </section>
@endsection
