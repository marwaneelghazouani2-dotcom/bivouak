{{-- Accueil — CU1 · BF-01, BF-02 — Propriétaire : Lina (mise en forme : thème commun) --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/accueil.css') }}?v={{ filemtime(public_path('css/accueil.css')) }}">
@endpush

@section('contenu')
    <section class="accueil-hero" aria-labelledby="accueil-titre">
        <p class="accueil-hero__repere">Location de matériel de plein air · entre particuliers</p>
        <h1 id="accueil-titre">Partez équipé,<br>sans tout acheter.</h1>
        <p class="accueil-hero__texte">
            Tentes, sacs à dos, kayaks, vélos… Louez le matériel des passionnés près de chez vous,
            ou mettez le vôtre en location quand il dort au placard.
        </p>
        {{-- Barre de recherche : envoie vers /recherche avec les filtres déjà remplis --}}
        <form class="accueil-recherche" action="{{ route('recherche') }}" method="GET" role="search">
            <label><span>Où ?</span><input type="text" name="ville" placeholder="Marrakech, Imlil, Agadir…"></label>
            <label><span>Du</span><input type="date" name="date_debut"></label>
            <label><span>Au</span><input type="date" name="date_fin"></label>
            <button class="btn" type="submit">Rechercher</button>
        </form>
        <p class="accueil-hero__partenaire">Vous avez du matériel qui dort ?
            <a href="{{ route('inscription.partenaire') }}">Proposez-le en location →</a></p>
        <img class="accueil-hero__crete" src="{{ asset('img/tableau-bord/crete.svg') }}" alt="">
    </section>

    <section class="accueil-etapes" aria-label="Comment ça marche">
        <article>
            <span>01</span>
            <h2>Cherchez</h2>
            <p>Filtrez par ville, dates, catégorie et prix. Seul le matériel vraiment disponible s'affiche.</p>
        </article>
        <article>
            <span>02</span>
            <h2>Réservez</h2>
            <p>Le montant est calculé tout de suite. Le partenaire confirme votre demande sous 24 h.</p>
        </article>
        <article>
            <span>03</span>
            <h2>Partez</h2>
            <p>Échangez par la messagerie sécurisée, récupérez le matériel et profitez de votre sortie.</p>
        </article>
    </section>

    <section class="accueil-premium" aria-labelledby="titre-premium">
        <div class="accueil-premium__entete">
            <h2 id="titre-premium">Annonces premium</h2>
            <a href="{{ route('recherche') }}">Voir toutes les annonces →</a>
        </div>

        @if ($annonces->isEmpty())
            <p class="accueil-vide">Aucune annonce premium pour le moment.
                <a href="{{ route('recherche') }}">Parcourez toutes les annonces</a>.</p>
        @else
            <div class="grille">
                @foreach ($annonces as $annonce)
                    <article class="carte-annonce">
                        @if ($annonce->photos->isNotEmpty())
                            <img src="{{ asset('storage/' . $annonce->photos->first()->url) }}" alt="{{ $annonce->titre }}">
                        @else
                            <div class="photo-vide">Bivouak</div>
                        @endif
                        <div class="carte-corps">
                            <span class="badge">Premium</span>
                            <h3><a href="{{ route('annonces.afficher', ['id' => $annonce->id_annonce]) }}">{{ $annonce->titre }}</a></h3>
                            <p class="carte-ville">{{ $annonce->ville }}</p>
                            <p class="carte-prix">{{ number_format($annonce->prix_jour, 2, ',', ' ') }} MAD / jour</p>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
@endsection
