{{-- Tableau de bord — CU21 · BF-54 — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@section('contenu')
    <section class="admin-page tableau-bord-admin" aria-labelledby="titre-tableau-bord">
        <header class="admin-page__entete">
            <h1 id="titre-tableau-bord">{{ $titre }}</h1>
        </header>

        <div class="statistiques-admin">
            <a class="statistique-admin statistique-admin--utilisateurs" href="{{ route('admin.utilisateurs') }}">
                <span class="statistique-admin__icone" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0m2-15.5a3 3 0 0 1 0 6m1 3a5 5 0 0 1 3 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </span>
                <h2>Utilisateurs</h2>
                <p>{{ number_format($nombreUtilisateurs, 0, ',', ' ') }}</p>
                <small>Clients et partenaires</small>
                <span class="statistique-admin__lien">Gérer les comptes <span aria-hidden="true">→</span></span>
            </a>
            <a class="statistique-admin statistique-admin--annonces" href="{{ route('admin.moderation') }}">
                <span class="statistique-admin__icone" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M4 10.5 12 4l8 6.5V20H4v-9.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 20v-6h6v6" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                </span>
                <h2>Annonces</h2>
                <p>{{ number_format($nombreAnnonces, 0, ',', ' ') }}</p>
                <small>Catalogue publié et archivé</small>
                <span class="statistique-admin__lien">Gérer les annonces <span aria-hidden="true">→</span></span>
            </a>
            <a class="statistique-admin statistique-admin--reservations" href="{{ route('admin.reservations') }}">
                <span class="statistique-admin__icone" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><rect x="4" y="5.5" width="16" height="15" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 3.5v4M16 3.5v4M4 10h16m-11 4h2m3 0h2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </span>
                <h2>Réservations</h2>
                <p>{{ number_format($nombreReservations, 0, ',', ' ') }}</p>
                <small>Demandes et locations suivies</small>
                <span class="statistique-admin__lien">Voir les réservations <span aria-hidden="true">→</span></span>
            </a>
            <a class="statistique-admin statistique-admin--premium" href="{{ route('admin.premium') }}">
                <span class="statistique-admin__icone" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="m12 3 2.2 5.1 5.5.5-4.2 3.6 1.3 5.4-4.8-2.9-4.8 2.9 1.3-5.4-4.2-3.6 5.5-.5L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                </span>
                <h2>Premium actives</h2>
                <p>{{ number_format($nombrePremiumActives, 0, ',', ' ') }}</p>
                <small>Annonces mises en avant</small>
                <span class="statistique-admin__lien">Suivre le Premium <span aria-hidden="true">→</span></span>
            </a>
        </div>

        <section class="admin-raccourcis" aria-labelledby="titre-raccourcis-admin">
            <header class="admin-raccourcis__entete">
                <div>
                    <h2 id="titre-raccourcis-admin">Gestion rapide</h2>
                    <p>Accédez directement aux outils d’administration.</p>
                </div>
            </header>
            <div class="admin-raccourcis__grille">
                <a class="admin-raccourci" href="{{ route('admin.utilisateurs') }}">
                    <span class="admin-raccourci__icone admin-raccourci__icone--comptes" aria-hidden="true">01</span>
                    <span class="admin-raccourci__texte"><strong>Comptes</strong><small>Activer ou suspendre des accès</small></span>
                    <span class="admin-raccourci__fleche" aria-hidden="true">↗</span>
                </a>
                <a class="admin-raccourci" href="{{ route('admin.categories') }}">
                    <span class="admin-raccourci__icone admin-raccourci__icone--categories" aria-hidden="true">02</span>
                    <span class="admin-raccourci__texte"><strong>Catégories</strong><small>Organiser le catalogue</small></span>
                    <span class="admin-raccourci__fleche" aria-hidden="true">↗</span>
                </a>
                <a class="admin-raccourci" href="{{ route('admin.moderation') }}">
                    <span class="admin-raccourci__icone admin-raccourci__icone--moderation" aria-hidden="true">03</span>
                    <span class="admin-raccourci__texte"><strong>Modération</strong><small>Examiner annonces et avis signalés</small></span>
                    <span class="admin-raccourci__fleche" aria-hidden="true">↗</span>
                </a>
                <a class="admin-raccourci" href="{{ route('admin.reservations') }}">
                    <span class="admin-raccourci__icone admin-raccourci__icone--reservations" aria-hidden="true">04</span>
                    <span class="admin-raccourci__texte"><strong>Réservations</strong><small>Suivre les locations</small></span>
                    <span class="admin-raccourci__fleche" aria-hidden="true">↗</span>
                </a>
                <a class="admin-raccourci" href="{{ route('admin.premium') }}">
                    <span class="admin-raccourci__icone admin-raccourci__icone--premium" aria-hidden="true">05</span>
                    <span class="admin-raccourci__texte"><strong>Annonces Premium</strong><small>Consulter les périodes en cours</small></span>
                    <span class="admin-raccourci__fleche" aria-hidden="true">↗</span>
                </a>
                <a class="admin-raccourci" href="{{ route('admin.reclamations') }}">
                    <span class="admin-raccourci__icone admin-raccourci__icone--reclamations" aria-hidden="true">06</span>
                    <span class="admin-raccourci__texte"><strong>Réclamations</strong><small>Traiter les demandes reçues</small></span>
                    <span class="admin-raccourci__fleche" aria-hidden="true">↗</span>
                </a>
            </div>
        </section>
    </section>
@endsection
