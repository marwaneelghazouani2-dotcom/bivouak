{{-- Détail d'une annonce — CU1 · BF-08 · RG24 — Propriétaire : Lina --}}
@extends('layouts.app')

@section('titre', $titre)

@push('scripts')
    <script src="{{ asset('js/reservation.js') }}"></script>
@endpush

@section('contenu')
    <article class="fiche-annonce"
             data-annonce-id="{{ $annonce->id_annonce }}"
             data-date-debut="{{ $annonce->date_debut_dispo }}"
             data-date-fin="{{ $annonce->date_fin_dispo }}"
             data-disponibilites-url="{{ route('api.annonces.disponibilites', ['id' => $annonce->id_annonce], false) }}">
        <h1>{{ $titre }}</h1>

        @if ($photos->isNotEmpty())
            <div class="galerie">
                @foreach ($photos as $photo)
                    <img src="{{ asset('storage/' . $photo->url) }}" alt="{{ $annonce->titre }}">
                @endforeach
            </div>
        @endif

        <p class="prix">{{ number_format($annonce->prix_jour, 2, ',', ' ') }} MAD / jour</p>
        <p>{{ $annonce->ville }} · {{ $categorie?->libelle ?? 'Autre catégorie' }}</p>
        <p>{{ $annonce->description }}</p>

        <dl>
            <dt>Disponibilité</dt>
            <dd>Du {{ $annonce->date_debut_dispo }} au {{ $annonce->date_fin_dispo }}</dd>
            <dt>Livraison</dt>
            <dd>
                @if ($annonce->livraison_possible)
                    Proposée · {{ $annonce->zone_livraison }} · {{ number_format($annonce->tarif_livraison, 2, ',', ' ') }} MAD
                @else
                    Non proposée
                @endif
            </dd>
            <dt>Proposé par</dt>
            <dd>{{ $annonce->partenaire->nom_complet }}</dd>
        </dl>

        <p id="message-disponibilites" aria-live="polite"></p>
    </article>
@endsection
