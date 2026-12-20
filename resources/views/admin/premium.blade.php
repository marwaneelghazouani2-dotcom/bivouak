{{-- Suivi des annonces Premium — Administration --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@section('contenu')
    <section class="admin-page" aria-labelledby="titre-premium">
        <header class="admin-page__entete">
            <h1 id="titre-premium">{{ $titre }}</h1>
        </header>

        <div class="admin-premium-statistiques" aria-label="Résumé des périodes Premium">
            <article><span>Actives aujourd’hui</span><strong>{{ $nombreActives }}</strong></article>
            <article><span>À venir</span><strong>{{ $nombreAvenir }}</strong></article>
            <article><span>Terminées</span><strong>{{ $nombreExpirees }}</strong></article>
        </div>

        <div class="admin-premium-liste">
            @forelse ($periodes as $periode)
                @php
                    $etat = $periode->date_debut->gt(today())
                        ? 'À venir'
                        : ($periode->date_fin->lt(today()) ? 'Terminée' : 'Active');
                @endphp
                <article class="admin-premium-ligne">
                    <div class="admin-premium-ligne__principal">
                        <span class="admin-premium-etoile" aria-hidden="true">★</span>
                        <div>
                            <h2>{{ $periode->annonce?->titre ?? 'Annonce indisponible' }}</h2>
                            <p>{{ $periode->annonce?->partenaire?->surnom ?? 'Partenaire indisponible' }}</p>
                        </div>
                    </div>
                    <div class="admin-premium-ligne__details">
                        <span>{{ $periode->duree_jours }} jours</span>
                        <span>Du {{ $periode->date_debut->format('d/m/Y') }} au {{ $periode->date_fin->format('d/m/Y') }}</span>
                        <strong class="admin-premium-etat admin-premium-etat--{{ \Illuminate\Support\Str::slug($etat) }}">{{ $etat }}</strong>
                    </div>
                </article>
            @empty
                <div class="client-etat-vide">
                    <span class="client-etat-vide__icone" aria-hidden="true">★</span>
                    <h2>Aucune période Premium</h2>
                    <p>Les annonces mises en avant apparaîtront ici.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
