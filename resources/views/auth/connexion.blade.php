@extends('layouts.app')
@section('titre', $titre)

@section('contenu')
<h1>{{ $titre }}</h1>

@if (session('succes'))
    <p>{{ session('succes') }}</p>
@endif

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $erreur)
            <li>{{ $erreur }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('connexion.verifier') }}">
    @csrf
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    <input type="password" name="mot_de_passe" placeholder="Mot de passe" required>
    <button type="submit">Se connecter</button>
</form>
@endsection