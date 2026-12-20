@extends('layouts.app')
@section('titre', $titre)

@section('contenu')
<h1>{{ $titre }}</h1>
<p>Indiquez l’adresse e-mail associée à votre compte. Nous vous enverrons un code de vérification.</p>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $erreur)
            <li>{{ $erreur }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('mot-de-passe-oublie.envoyer') }}">
    @csrf
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Votre adresse e-mail" autocomplete="email" required>
    <button type="submit">Envoyer le code</button>
</form>
@endsection
