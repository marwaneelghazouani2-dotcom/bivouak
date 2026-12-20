{{-- Vérification en deux étapes — CU3 · BF-04, BF-50 · RG1, RG3 — Propriétaire : Ilyass --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>
    <p>Un code à 6 chiffres vient de vous être envoyé par email{{ $email ? ' à ' . $email : '' }}. Il est valable 10 minutes.</p>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('connexion.code.verifier') }}">
        @csrf
        <input type="text" name="code" inputmode="numeric" maxlength="6" placeholder="Code à 6 chiffres" required autofocus>
        <button type="submit">Valider</button>
    </form>

    {{-- Code non reçu ou expiré : un nouveau code remplace l'ancien (3 envois par minute au plus) --}}
    <form method="POST" action="{{ route('connexion.code.renvoyer') }}" class="form-renvoyer-code">
        @csrf
        <p>Vous n'avez rien reçu ? Pensez à regarder dans les spams.</p>
        <button type="submit" class="btn btn-secondaire">Renvoyer le code</button>
    </form>
@endsection