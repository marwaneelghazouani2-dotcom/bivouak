{{-- Espace partenaire — BF-26 — Propriétaire : Lina --}}
@extends('layouts.app')

@section('titre', $titre)

@section('body_class', 'page-tdb-partenaire')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/tableau-bord-partenaire.css') }}?v={{ filemtime(public_path('css/tableau-bord-partenaire.css')) }}">
@endpush

@section('contenu')
<div class="tdbp">
    <section class="tdbp-carte" aria-labelledby="tdbp-titre">
        <p class="tdbp-coordonnees">Espace partenaire · {{ $coordonnees }}</p>
        <h1 id="tdbp-titre">Bonjour, {{ $partenaire->surnom ?: $partenaire->nom_complet }}</h1>
        <p class="tdbp-sous-titre">Vos annonces, vos demandes de location et vos gains en un coup d'œil.</p>

        <article class="tdbp-prochaine">
            <span class="tdbp-etiquette">Activité principale</span>
            <h2>{{ $chiffres['reservations_attente'] }} demande(s) en attente</h2>
            <p>{{ $chiffres['annonces_actives'] }} annonce(s) active(s) sur {{ $chiffres['annonces'] }}</p>
            <div class="tdbp-prochaine__bas">
                <a class="btn" href="{{ route('partenaire.demandes') }}">Voir les demandes</a>
            </div>
        </article>
        <img class="tdbp-crete" src="{{ asset('img/tableau-bord/crete.svg') }}" alt="">
    </section>

    <section class="tdbp-releves" aria-labelledby="tdbp-releves-titre">
        <h2 id="tdbp-releves-titre">Vos relevés</h2>
        <div class="tdbp-balises">
            <a class="tdbp-balise" href="{{ route('partenaire.annonces') }}">
                <span class="tdbp-repere">PT 01</span>
                <span class="tdbp-valeur">{{ $chiffres['annonces'] }}</span>
                <span class="tdbp-libelle">Annonces</span>
            </a>
            <a class="tdbp-balise" href="{{ route('partenaire.annonces') }}">
                <span class="tdbp-repere">PT 02</span>
                <span class="tdbp-valeur">{{ $chiffres['annonces_actives'] }}</span>
                <span class="tdbp-libelle">Annonces actives</span>
            </a>
            <a class="tdbp-balise" href="{{ route('partenaire.demandes') }}">
                <span class="tdbp-repere">PT 03</span>
                <span class="tdbp-valeur">{{ $chiffres['reservations_attente'] }}</span>
                <span class="tdbp-libelle">Demandes en attente</span>
            </a>
            <a class="tdbp-balise" href="{{ route('partenaire.demandes') }}">
                <span class="tdbp-repere">PT 04</span>
                <span class="tdbp-valeur">{{ $chiffres['reservations'] }}</span>
                <span class="tdbp-libelle">Réservations</span>
            </a>
            <a class="tdbp-balise" href="{{ route('partenaire.demandes') }}">
                <span class="tdbp-repere">PT 05</span>
                <span class="tdbp-valeur">{{ $chiffres['reservations_terminees'] }}</span>
                <span class="tdbp-libelle">Locations terminées</span>
            </a>
        </div>
    </section>

    <div class="tdbp-grille">
        <section class="tdbp-panneau" aria-labelledby="tdbp-reservations-titre">
            <h2 id="tdbp-reservations-titre">Dernières réservations</h2>
            <div class="tdbp-defilement" tabindex="0" role="region" aria-labelledby="tdbp-reservations-titre">
            @forelse ($reservations as $reservation)
                <article class="tdbp-reservation">
                    <span class="tdbp-reservation__date">
                        {{ \Carbon\Carbon::parse($reservation->date_debut)->format('d') }}
                        <small>{{ \Carbon\Carbon::parse($reservation->date_debut)->locale('fr')->isoFormat('MMM') }}</small>
                    </span>
                    <div>
                        <strong>{{ $reservation->annonce->titre ?? 'Annonce indisponible' }}</strong>
                        <span>Du {{ \Carbon\Carbon::parse($reservation->date_debut)->format('d/m') }} au {{ \Carbon\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}</span>
                        {{-- Facture PDF : seulement si la route existe (ajoutée par la branche de Lamiae) --}}
                        @if ($reservation->statut === 'Terminee' && \Illuminate\Support\Facades\Route::has('factures.telecharger'))
                            <a href="{{ route('factures.telecharger', $reservation->id_reservation) }}" target="_blank" rel="noopener">Facture (PDF)</a>
                        @endif
                    </div>
                    <span class="statut statut--{{ \Illuminate\Support\Str::slug($reservation->statut) }}">{{ $reservation->libelleStatut() }}</span>
                </article>
            @empty
                <p class="tdbp-vide">Aucune réservation pour le moment.</p>
            @endforelse
            </div>
        </section>

        <aside class="tdbp-panneau" aria-labelledby="tdbp-gains-titre">
            <h2 id="tdbp-gains-titre">Mes gains</h2>
            <div class="tdbp-gains">
                <div>
                    <strong>{{ number_format($gains['total'], 2, ',', ' ') }} MAD</strong>
                    <span>Total gagné</span>
                </div>
                <div>
                    <strong>{{ $gains['locations'] }}</strong>
                    <span>Locations comptées</span>
                </div>
            </div>
            <h3 class="tdbp-sous-section">Gains par mois</h3>
            <ul class="tdbp-liste">
                @forelse ($gains['par_mois'] as $mois => $montant)
                    <li>
                        <span>{{ \Carbon\Carbon::createFromFormat('!Y-m', $mois)->locale('fr')->isoFormat('MMMM YYYY') }}</span>
                        <strong>{{ number_format($montant, 2, ',', ' ') }} MAD</strong>
                    </li>
                @empty
                    <li class="tdbp-vide">Aucun gain enregistré pour le moment.</li>
                @endforelse
            </ul>
        </aside>
    </div>

    <section class="tdbp-panneau" aria-labelledby="tdbp-annonces-titre">
        <h2 id="tdbp-annonces-titre">Mes annonces</h2>
        <ul class="tdbp-liste">
            @forelse ($annonces as $annonce)
                <li>
                    <span><strong>{{ $annonce->titre }}</strong> · {{ $annonce->ville }}</span>
                    <span class="statut statut--{{ \Illuminate\Support\Str::slug($annonce->statut) }}">{{ $annonce->libelleStatut() }}</span>
                </li>
            @empty
                <li class="tdbp-vide">Vous n'avez pas encore publié d'annonce.</li>
            @endforelse
        </ul>
    </section>
</div>
@endsection
