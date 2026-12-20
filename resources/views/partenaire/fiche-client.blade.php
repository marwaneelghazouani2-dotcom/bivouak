{{-- Fiche client — CU11 · BF-27 · RG22 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/partenaire.css') }}?v={{ filemtime(public_path('css/partenaire.css')) }}">
@endpush

@section('contenu')
    <div class="page-partenaire page-partenaire--fiche-client">
        <header class="fiche-client-hero">
            <span class="fiche-client-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($client->surnom ?: $client->nom_complet ?: 'C', 0, 1)) }}</span>
            <div class="fiche-client-hero__identite">
                <p>PROFIL CLIENT</p>
                <h1>{{ $client->surnom ?: $titre }}</h1>
                <span>{{ $client->nom_complet ?: 'Nom complet non renseigné' }}</span>
            </div>
            <span class="fiche-client-hero__badge">Membre Bivouak</span>
        </header>

        <div class="fiche-client-resume">
            <section class="carte fiche-client-informations">
                <h2>Coordonnées du client</h2>
                <dl class="fiche-client-coordonnees">
                    <div>
                        <dt>Nom complet</dt>
                        <dd>{{ $client->nom_complet ?: 'Non renseigné' }}</dd>
                    </div>
                    @if ($coordonneesVisibles)
                        <div>
                            <dt>Email</dt>
                            <dd>{{ $client->email ?: 'Non renseigné' }}</dd>
                        </div>
                        <div>
                            <dt>Téléphone</dt>
                            <dd>{{ $client->telephone ?: 'Non renseigné' }}</dd>
                        </div>
                        <div class="fiche-client-coordonnees__adresse">
                            <dt>Adresse</dt>
                            <dd>{{ $client->adresse ?: 'Non renseignée' }}</dd>
                        </div>
                    @endif
                </dl>
                @unless ($coordonneesVisibles)
                    <p class="fiche-client-note-privee" role="status">
                        Les coordonnées seront accessibles lorsqu'une réservation sera confirmée, en cours ou terminée.
                    </p>
                @endunless
            </section>

            <section class="carte fiche-client-evaluation-resume">
                <h2>Résumé du client</h2>
                <div class="fiche-client-statistiques">
                    <div class="fiche-client-statistique fiche-client-statistique--note">
                        <strong>{{ $noteClient ? number_format((float) $noteClient->note_moyenne, 2, ',', ' ') : '—' }}<span>/5</span></strong>
                        <span>Note moyenne</span>
                    </div>
                    <div class="fiche-client-statistique">
                        <strong>{{ $noteClient->nb_avis ?? $avisClient->count() }}</strong>
                        <span>Avis publiés</span>
                    </div>
                    <div class="fiche-client-statistique">
                        <strong>{{ $nombreObjetsLoues }}</strong>
                        <span>Nombre d'objets loués :</span>
                    </div>
                </div>
            </section>
        </div>

        <section class="carte fiche-client-avis" aria-labelledby="titre-avis-client">
            <div class="fiche-client-section-entete">
                <div>
                    <h2 id="titre-avis-client">Avis publiés à propos du client</h2>
                    <p>Seuls les avis visibles par les utilisateurs sont affichés ici.</p>
                </div>
                <span class="fiche-client-compteur">{{ $avisClient->count() }} avis</span>
            </div>

            @forelse ($avisClient as $avis)
                <article class="fiche-client-avis-ligne">
                    <div class="fiche-client-avis-entete">
                        <strong>{{ $avis->note_client }}/5</strong>
                        <span>{{ $avis->reservation->annonce->titre ?? 'Annonce indisponible' }}</span>
                    </div>
                    <p>{{ $avis->commentaire ?: 'Aucun commentaire écrit.' }}</p>
                    @if ($avis->criteres_client)
                        <ul class="fiche-client-criteres">
                            @foreach ($avis->criteres_client as $critere => $note)
                                <li><span>{{ $critere }}</span><strong>{{ $note }}/5</strong></li>
                            @endforeach
                        </ul>
                    @endif
                    <small>
                        Publié le {{ \Illuminate\Support\Carbon::parse($avis->date_publication ?? $avis->date_evaluation)->format('d/m/Y') }}
                    </small>
                </article>
            @empty
                <p class="fiche-client-vide">Aucun avis publié pour le moment.</p>
            @endforelse
        </section>

        <a class="fiche-client-retour" href="{{ route('partenaire.demandes') }}">Retour aux demandes</a>
    </div>
@endsection
