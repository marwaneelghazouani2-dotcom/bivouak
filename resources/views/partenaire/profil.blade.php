{{-- Mon profil et historique — BF-26 — Propriétaire : Lina --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@section('contenu')
    <div class="page-partenaire">
        <header class="profil-compte-entete">
            <h1>{{ $titre }}</h1>
            <p>Modifiez vos coordonnées et consultez l’historique de vos locations.</p>
        </header>

        <form class="profil-formulaire" method="POST" action="{{ route('partenaire.profil.mettre-a-jour') }}">
            @csrf
            @method('PUT')

            @if ($errors->any())
                <div class="profil-erreurs" role="alert">
                    <strong>Vérifiez les informations ci-dessous.</strong>
                    <ul>
                        @foreach ($errors->all() as $erreur)
                            <li>{{ $erreur }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="profil-formulaire__grille">
                <label>
                    Nom d’utilisateur
                    <input name="surnom" value="{{ old('surnom', $partenaire->surnom) }}" maxlength="50" autocomplete="nickname" required>
                </label>
                <label>
                    Nom complet
                    <input name="nom_complet" value="{{ old('nom_complet', $partenaire->nom_complet) }}" maxlength="100" autocomplete="name" required>
                </label>
                <label>
                    Adresse e-mail
                    <input type="email" name="email" value="{{ old('email', $partenaire->email) }}" maxlength="150" autocomplete="email" required>
                </label>
                <label>
                    Téléphone
                    <input type="tel" name="telephone" value="{{ old('telephone', $partenaire->telephone) }}" maxlength="20" autocomplete="tel">
                </label>
            </div>

            <label>
                Adresse
                <textarea name="adresse" rows="3" autocomplete="street-address">{{ old('adresse', $partenaire->adresse) }}</textarea>
            </label>

            <footer class="profil-formulaire__actions">
                <p>Votre adresse e-mail sert également à vous connecter.</p>
                <button class="btn" type="submit">Enregistrer les modifications</button>
            </footer>
        </form>

        <section class="profil-historique" aria-labelledby="titre-historique">
            <h2 id="titre-historique">Historique des locations</h2>
        @forelse ($historique as $reservation)
            <article class="carte profil-historique__ligne">
                <strong>{{ $reservation->annonce->titre }}</strong>
                · du {{ \Carbon\Carbon::parse($reservation->date_debut)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}
                · <span class="statut statut--{{ \Illuminate\Support\Str::slug($reservation->statut) }}">{{ $reservation->libelleStatut() }}</span>
                @if ($reservation->client)
                    · Client : {{ $reservation->client->nom_complet }}
                @endif
            </article>
        @empty
            <p>Aucun historique de location.</p>
        @endforelse
        </section>
    </div>
@endsection
