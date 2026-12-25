{{-- Détail d'une annonce — CU1 · BF-08 · RG24 — Propriétaire : Lina (mise en page : thème commun) --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/annonce.css') }}?v={{ filemtime(public_path('css/annonce.css')) }}">
    @if ($pointCarte)
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    @endif
@endpush

@push('scripts')
    <script src="{{ asset('js/reservation.js') }}"></script>
    <script src="{{ asset('js/contact-annonce.js') }}"></script>
    <script src="{{ asset('js/favoris.js') }}"></script>
    @if ($pointCarte)
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script src="{{ asset('js/carte.js') }}"></script>
        <script>
            window.dispatchEvent(new CustomEvent('bivouak:annonces', {
                detail: JSON.parse(document.getElementById('carte-interactive').dataset.points)
            }));
        </script>
    @endif
@endpush

@php
    $estClient = auth('client')->check();
    $estFavori = $estClient && \App\Models\Favori::where('id_client', auth('client')->id())
        ->where('id_annonce', $annonce->id_annonce)->exists();
    $debutDispo = \Carbon\Carbon::parse($annonce->date_debut_dispo);
    $finDispo = \Carbon\Carbon::parse($annonce->date_fin_dispo);
    $partenaire = $annonce->partenaire;
@endphp

@section('contenu')
    <article class="fiche fiche-annonce"
             data-annonce-id="{{ $annonce->id_annonce }}"
             data-date-debut="{{ $annonce->date_debut_dispo }}"
             data-date-fin="{{ $annonce->date_fin_dispo }}"
             data-disponibilites-url="{{ route('api.annonces.disponibilites', ['id' => $annonce->id_annonce], false) }}">

        <a class="fiche-retour" href="{{ route('recherche') }}">← Retour aux annonces</a>

        <header class="fiche-entete">
            <p class="fiche-repere">{{ $categorie?->libelle ?? 'Autre catégorie' }} · {{ $annonce->ville }}</p>
            <h1>{{ $titre }}</h1>
        </header>

        <div class="fiche-medias">
            <div class="fiche-galerie {{ $photos->count() > 1 ? 'fiche-galerie--plusieurs' : '' }}">
                @forelse ($photos as $photo)
                    <img src="{{ asset('storage/' . $photo->url) }}" alt="{{ $annonce->titre }}{{ $loop->first ? '' : ' — photo ' . $loop->iteration }}">
                @empty
                    <div class="fiche-sans-photo"><span>Bivouak</span>Pas encore de photo</div>
                @endforelse
            </div>
            <section class="fiche-localisation" aria-labelledby="titre-localisation">
                <h2 id="titre-localisation">Emplacement approximatif</h2>
                @if ($pointCarte)
                    <div
                        id="carte-interactive"
                        class="fiche-carte"
                        data-points="{{ json_encode([$pointCarte], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}"
                        aria-label="Carte indiquant la zone approximative du matériel"
                    ></div>
                @else
                    <p class="fiche-carte-indisponible">La localisation n’est pas disponible.</p>
                @endif
            </section>
        </div>

        <div class="fiche-grille">
            <div class="fiche-contenu">
                <section>
                    <h2>Description</h2>
                    <p class="fiche-description">{!! nl2br(e($annonce->description)) !!}</p>
                </section>

                <section>
                    <h2>Infos pratiques</h2>
                    <dl class="fiche-infos">
                        <div>
                            <dt>Disponibilité</dt>
                            <dd>Du {{ $debutDispo->format('d/m/Y') }} au {{ $finDispo->format('d/m/Y') }}</dd>
                        </div>
                        <div>
                            <dt>Livraison</dt>
                            <dd>
                                @if ($annonce->livraison_possible)
                                    Proposée · {{ $annonce->zone_livraison }} · {{ number_format($annonce->tarif_livraison, 2, ',', ' ') }} MAD
                                @else
                                    Non proposée : retrait chez le partenaire
                                @endif
                            </dd>
                        </div>
                        <div>
                            <dt>Catégorie</dt>
                            <dd>{{ $categorie?->libelle ?? 'Autre catégorie' }}</dd>
                        </div>
                        @if ($categorie?->libelleDuree())
                            <div>
                                <dt>Durée de location</dt>
                                <dd>{{ $categorie->libelleDuree() }}</dd>
                            </div>
                        @endif
                    </dl>
                </section>

                @if ($estClient || (auth('partenaire')->check() && (int) auth('partenaire')->id() !== (int) $annonce->id_partenaire))
                    @include('partials.signaler-annonce-form', [
                        'action' => $estClient
                            ? route('client.annonces.signaler', ['id' => $annonce->id_annonce])
                            : route('partenaire.annonces.signaler', ['id' => $annonce->id_annonce]),
                    ])
                @endif

                <section>
                    <h2>Disponibilités</h2>
                    <div id="calendrier" class="calendrier" aria-live="polite"></div>
                    <p class="calendrier-legende">
                        <span class="pastille pastille--libre"></span> Libre
                        <span class="pastille pastille--pris"></span> Déjà réservé ou bloqué
                    </p>
                    <p id="message-disponibilites" aria-live="polite"></p>
                </section>

                <section class="fiche-partenaire">
                    <a class="fiche-partenaire__profil"
                       href="{{ route('client.partenaires.avis', ['id' => $partenaire->id_partenaire]) }}">
                        <span class="fiche-partenaire__avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($partenaire->surnom ?? $partenaire->nom_complet, 0, 1)) }}</span>
                        <span>
                            <span class="fiche-partenaire__nom">Proposé par {{ $partenaire->nom_complet }}</span>
                            <span class="fiche-partenaire__avis-lien">Voir sa note et ses avis</span>
                            @if ($partenaire->date_inscription)
                                <span class="fiche-partenaire__depuis">Membre depuis {{ \Carbon\Carbon::parse($partenaire->date_inscription)->locale('fr')->isoFormat('MMMM YYYY') }}</span>
                            @endif
                        </span>
                    </a>
                    @if ($estClient)
                        <button type="button" class="btn btn-secondaire" data-contacter="{{ $annonce->id_annonce }}">Contacter</button>
                    @else
                        <a class="btn btn-secondaire" href="{{ route('connexion') }}">Contacter</a>
                    @endif
                </section>
                <p id="message-contact" class="fiche-message" aria-live="polite"></p>
            </div>

            <aside class="fiche-resa" aria-label="Réserver">
                <p class="fiche-prix"><strong>{{ number_format($annonce->prix_jour, 2, ',', ' ') }} MAD</strong> / jour</p>
                @if ($categorie?->libelleDuree())
                    <p class="fiche-aide">Durée de location : {{ mb_strtolower($categorie->libelleDuree()) }}</p>
                @endif

                @if ($estClient)
                    <form id="form-fiche-resa" class="fiche-resa__form"
                          data-livraison="{{ $annonce->livraison_possible ? 1 : 0 }}">
                        <div class="fiche-resa__dates">
                            <label>Du <input type="date" name="date_debut" required></label>
                            <label>Au <input type="date" name="date_fin" required></label>
                        </div>
                        @if ($annonce->livraison_possible)
                            <label class="fiche-resa__livraison">
                                <input type="checkbox" name="avec_livraison">
                                Livraison (+{{ number_format($annonce->tarif_livraison, 2, ',', ' ') }} MAD)
                            </label>
                        @endif
                        <div id="fiche-montant" class="fiche-montant" hidden></div>
                        <button type="submit" class="btn">Demander à réserver</button>
                        <p id="fiche-resa-message" class="fiche-message" role="status"></p>
                    </form>
                    <p class="fiche-aide">La demande est envoyée au partenaire, qui répond sous 24 h. Les coordonnées sont échangées après sa confirmation.</p>

                    <button type="button"
                            class="btn btn-secondaire favori-toggle fiche-favori"
                            data-url="{{ route('api.client.favoris.basculer', ['id' => $annonce->id_annonce], false) }}"
                            data-annonce="{{ $annonce->id_annonce }}"
                            data-favori="{{ $estFavori ? 1 : 0 }}"
                            aria-pressed="{{ $estFavori ? 'true' : 'false' }}">
                        {{ $estFavori ? 'Retirer des favoris' : 'Ajouter aux favoris' }}
                    </button>
                    <p id="message-favoris" class="fiche-message" aria-live="polite"></p>
                @elseif (auth('partenaire')->check() || auth('admin')->check())
                    <p class="fiche-aide">Connectez-vous avec un compte client pour réserver cet objet.</p>
                @else
                    <a class="btn fiche-resa__connexion" href="{{ route('connexion') }}">Se connecter pour réserver</a>
                    <p class="fiche-aide">Pas encore de compte ? <a href="{{ route('inscription') }}">Créer un compte client</a></p>
                @endif
            </aside>
        </div>
    </article>
@endsection
