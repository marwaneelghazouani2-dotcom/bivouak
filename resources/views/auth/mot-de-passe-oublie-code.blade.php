@extends('layouts.app')
@section('titre', $titre)

@section('contenu')
<h1>{{ $titre }}</h1>
<p>Si cette adresse correspond à un compte, un code a été envoyé à <strong>{{ $email }}</strong>. Il est valable 10 minutes.</p>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $erreur)
            <li>{{ $erreur }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('mot-de-passe-oublie.code.verifier') }}">
    @csrf
    <input
        type="text"
        name="code"
        inputmode="numeric"
        autocomplete="one-time-code"
        pattern="[0-9]{6}"
        minlength="6"
        maxlength="6"
        placeholder="Code à 6 chiffres"
        required
    >
    <button type="submit">Vérifier le code</button>
</form>

<p class="auth-secondary-link"><a href="{{ route('mot-de-passe-oublie') }}">Demander un autre code</a></p>
@endsection
