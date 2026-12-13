{{-- Page introuvable — Propriétaire : Lina (mise en page : thème commun) --}}
@extends('layouts.app')
@section('titre', 'Page introuvable')
@section('contenu')
    <section class="page-404" aria-labelledby="titre-404">
        <p class="page-404__code">404</p>
        <h1 id="titre-404">Vous êtes hors sentier.</h1>
        <p>Cette page n'existe pas ou a été déplacée. Revenez sur un chemin balisé :</p>
        <div class="page-404__actions">
            <a class="btn" href="{{ route('accueil') }}">Retour à l'accueil</a>
            <a class="btn btn-secondaire" href="{{ route('recherche') }}">Explorer les annonces</a>
        </div>
        <img class="page-404__crete" src="{{ asset('img/tableau-bord/crete.svg') }}" alt="">
    </section>
@endsection
