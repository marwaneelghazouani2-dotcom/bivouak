{{-- Page introuvable — Propriétaire : Lina --}}
@extends('layouts.app')
@section('titre', 'Page introuvable')
@section('contenu')
    <h1>Page introuvable</h1>
    <p><a href="{{ route('accueil') }}">Retour à l'accueil</a></p>
@endsection
