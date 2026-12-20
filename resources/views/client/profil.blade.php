{{-- Profil du client --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@section('contenu')
    <section class="client-page profil-compte-page" aria-labelledby="titre-profil">
        <header class="client-page-entete">
            <p class="client-page-sur-titre">VOTRE COMPTE</p>
            <h1 id="titre-profil">{{ $titre }}</h1>
            <p>Gardez vos coordonnées à jour pour simplifier vos locations.</p>
        </header>

        <form class="profil-formulaire" method="POST" action="{{ route('client.profil.mettre-a-jour') }}">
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
                    <input name="surnom" value="{{ old('surnom', $client->surnom) }}" maxlength="50" autocomplete="nickname" required>
                </label>
                <label>
                    Nom complet
                    <input name="nom_complet" value="{{ old('nom_complet', $client->nom_complet) }}" maxlength="100" autocomplete="name" required>
                </label>
                <label>
                    Adresse e-mail
                    <input type="email" name="email" value="{{ old('email', $client->email) }}" maxlength="150" autocomplete="email" required>
                </label>
                <label>
                    Téléphone
                    <input type="tel" name="telephone" value="{{ old('telephone', $client->telephone) }}" maxlength="20" autocomplete="tel">
                </label>
            </div>

            <label>
                Adresse
                <textarea name="adresse" rows="3" autocomplete="street-address">{{ old('adresse', $client->adresse) }}</textarea>
            </label>

            <footer class="profil-formulaire__actions">
                <p>Votre adresse e-mail sert également à vous connecter.</p>
                <button class="btn" type="submit">Enregistrer les modifications</button>
            </footer>
        </form>
    </section>
@endsection
