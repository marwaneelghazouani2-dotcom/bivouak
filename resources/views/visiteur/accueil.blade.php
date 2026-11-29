{{-- Accueil — CU1 · BF-01, BF-02 — Propriétaire : Lina --}}
@extends('layouts.app')

@section('titre', $titre)

@section('contenu')
    <h1>{{ $titre }}</h1>
    <p class="a-faire">Page à réaliser : CU1 · BF-01, BF-02.</p>
    {{-- Test de la chaîne AJAX : à supprimer ensuite --}}
    <button type="button" id="btn-ping" class="btn">Tester l'AJAX</button>
    <p id="ping-result"></p>
@endsection
