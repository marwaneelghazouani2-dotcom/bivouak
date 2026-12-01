@extends('layouts.app')
@section('titre', $titre)

@section('contenu')
<h1>{{ $titre }}</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $erreur)
            <li>{{ $erreur }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ $type === 'partenaire' ? route('inscription.partenaire.enregistrer') : route('inscription.enregistrer') }}">
    @csrf
    <input type="text" name="surnom" value="{{ old('surnom') }}" placeholder="Surnom" required>
    <input type="text" name="nom_complet" value="{{ old('nom_complet') }}" placeholder="Nom complet" required>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    <input type="text" name="telephone" value="{{ old('telephone') }}" placeholder="Téléphone">
    <input type="text" name="adresse" value="{{ old('adresse') }}" placeholder="Adresse">
    <input type="password" name="mot_de_passe" placeholder="Mot de passe (8 caractères min.)" required>
    <input type="password" name="mot_de_passe_confirmation" placeholder="Confirmer le mot de passe" required>
    <button type="submit">Créer mon compte</button>
</form>

@if ($type === 'client')
    <p>Vous êtes partenaire ? <a href="{{ route('inscription.partenaire') }}">Créer un compte partenaire</a></p>
@else
    <p>Vous êtes client ? <a href="{{ route('inscription') }}">Créer un compte client</a></p>
@endif
@endsection