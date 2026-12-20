{{-- Mon espace (tableau de bord du client) — Propriétaire : Marouane --}}
@extends('layouts.app')

@section('titre', $titre)

{{-- classe sur <body> (prévue par le gabarit de Lina) : sert seulement à tableau-bord-client.css --}}
@section('body_class', 'page-tdb')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/tableau-bord-client.css') }}?v={{ filemtime(public_path('css/tableau-bord-client.css')) }}">
@endpush

@section('contenu')
<div class="tdb">

    {{-- La carte : bonjour et prochaine sortie --}}
    <section class="tdb-carte" aria-labelledby="tdb-titre">
        <p class="tdb-coordonnees">Espace client · {{ $coordonnees }}</p>
        <h1 id="tdb-titre">Bonjour, {{ $client->surnom }}</h1>
        <p class="tdb-sous-titre">Votre carte de route : la prochaine sortie, vos messages et vos alertes en un coup d'œil.</p>

        @if ($prochaine)
                        <article class="tdb-prochaine tdb-prochaine--vide">
                <span class="tdb-etiquette">Prochaine sortie</span>
                <h2>{{ $prochaine->annonce->titre }}</h2>
                <p>{{ $prochaine->annonce->ville }} · du {{ \Carbon\Carbon::parse($prochaine->date_debut)->format('d/m') }}
                    au {{ \Carbon\Carbon::parse($prochaine->date_fin)->format('d/m/Y') }}</p>
                <p class="tdb-decompte">
                    @if ($joursRestants > 0)
                        J-{{ $joursRestants }}<small>avant le départ</small>
                    @else
                        En route<small>sortie en cours</small>
                    @endif
                </p>
                <div class="tdb-prochaine__bas">
                    <span class="statut statut--{{ \Illuminate\Support\Str::slug($prochaine->statut) }}">
                        {{ $libelles[$prochaine->statut] ?? $prochaine->statut }}
                    </span>
                    <a class="tdb-lien-clair" href="{{ route('client.reservations') }}">Voir mes réservations</a>
                </div>
            </article>
        @else
                        <article class="tdb-prochaine tdb-prochaine--vide">
                <span class="tdb-etiquette">Prochaine sortie</span>
                <h2>Aucune sortie prévue</h2>
                <p>Tente, sac à dos, kayak… trouvez le matériel près de chez vous.</p>
                <div class="tdb-prochaine__bas">
                    <a class="btn" href="{{ route('recherche') }}">Explorer les annonces</a>
                </div>
            </article>
        @endif

        <img class="tdb-crete" src="{{ asset('img/tableau-bord/crete.svg') }}" alt="">
    </section>

    {{-- Les relevés : compteurs --}}
    <section class="tdb-releves" aria-labelledby="tdb-releves-titre">
        <h2 id="tdb-releves-titre">Vos relevés</h2>
        <div class="tdb-balises">
            <a class="balise" href="{{ route('client.reservations') }}">
                <span class="balise__repere">PT 01</span>
                <span class="balise__valeur">{{ $compteurs['confirmees'] }}</span>
                <span class="balise__libelle">Sorties confirmées</span>
            </a>
            <a class="balise" href="{{ route('client.reservations') }}">
                <span class="balise__repere">PT 02</span>
                <span class="balise__valeur">{{ $compteurs['en_attente'] }}</span>
                <span class="balise__libelle">Demandes en attente</span>
            </a>
            <a class="balise {{ $compteurs['messages'] > 0 ? 'balise--alerte' : '' }}" href="{{ route('client.messages') }}">
                <span class="balise__repere">PT 03</span>
                <span class="balise__valeur">{{ $compteurs['messages'] }}</span>
                <span class="balise__libelle">Messages non lus</span>
            </a>
            <a class="balise {{ $compteurs['notifications'] > 0 ? 'balise--alerte' : '' }}" href="{{ route('client.notifications') }}">
                <span class="balise__repere">PT 04</span>
                <span class="balise__valeur">{{ $compteurs['notifications'] }}</span>
                <span class="balise__libelle">Notifications</span>
            </a>
            <a class="balise" href="{{ route('client.favoris') }}">
                <span class="balise__repere">PT 05</span>
                <span class="balise__valeur">{{ $compteurs['favoris'] }}</span>
                <span class="balise__libelle">Favoris</span>
            </a>
        </div>
    </section>

    {{-- Prochaines sorties et raccourcis --}}
    <div class="tdb-grille">
        <section class="tdb-panneau" aria-labelledby="tdb-sorties-titre">
            <h2 id="tdb-sorties-titre">Mes prochaines sorties</h2>
            @if ($sorties->isEmpty())
                <p class="tdb-vide">Aucune réservation à venir pour le moment.</p>
            @else
                <ul class="tdb-sorties">
                    @foreach ($sorties as $sortie)
                        @php($debut = \Carbon\Carbon::parse($sortie->date_debut))
                        <li class="tdb-sortie">
                            <span class="tdb-sortie__date">{{ $debut->format('d') }}<small>{{ $debut->locale('fr')->isoFormat('MMM') }}</small></span>
                            <div>
                                <strong>{{ $sortie->annonce->titre }}</strong>
                                <span>{{ $sortie->annonce->ville }} · jusqu'au {{ \Carbon\Carbon::parse($sortie->date_fin)->format('d/m') }}</span>
                            </div>
                            <span class="statut statut--{{ \Illuminate\Support\Str::slug($sortie->statut) }}">
                                {{ $libelles[$sortie->statut] ?? $sortie->statut }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="tdb-panneau" aria-labelledby="tdb-raccourcis-titre">
            <h2 id="tdb-raccourcis-titre">Raccourcis</h2>
            <nav class="tdb-raccourcis">
                <a class="tdb-raccourci" href="{{ route('recherche') }}">Explorer les annonces</a>
                <a class="tdb-raccourci" href="{{ route('client.reservations') }}">Mes réservations</a>
                <a class="tdb-raccourci" href="{{ route('client.messages') }}">Messages</a>
                <a class="tdb-raccourci" href="{{ route('client.notifications') }}">Notifications</a>
                <a class="tdb-raccourci" href="{{ route('client.favoris') }}">Favoris</a>
            </nav>
        </section>
    </div>
</div>
@endsection
