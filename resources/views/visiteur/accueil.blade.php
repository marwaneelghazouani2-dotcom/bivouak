{{-- Accueil — CU1 · BF-01, BF-02 — Propriétaire : Lina --}}
@extends('layouts.app')

@section('titre', $titre)

@section('contenu')
    <section class="hero">
        <h1>{{ $titre }}</h1>
        <p>Découvrez du matériel de loisirs près de chez vous.</p>
        <a class="btn" href="{{ route('recherche') }}">Explorer les annonces</a>
    </section>

    <section aria-labelledby="titre-premium">
        <h2 id="titre-premium">Annonces premium</h2>
        @if ($annonces->isEmpty())
            <p>Aucune annonce premium pour le moment.</p>
        @else
            <div class="grille">
                @foreach ($annonces as $annonce)
                    <article class="carte">
                        @if ($annonce->photos->isNotEmpty())
                            <img src="{{ asset('storage/' . $annonce->photos->first()->url) }}"
                                 alt="{{ $annonce->titre }}">
                        @endif
                        <h3><a href="{{ route('annonces.afficher', ['id' => $annonce->id_annonce]) }}">{{ $annonce->titre }}</a></h3>
                        <p>{{ $annonce->ville }} · {{ number_format($annonce->prix_jour, 2, ',', ' ') }} MAD/jour</p>
                        <span class="badge">Premium jusqu'au {{ $annonce->premium_jusqu_au }}</span>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
