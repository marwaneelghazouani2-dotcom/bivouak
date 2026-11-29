{{-- Réclamations — BF-55 (priorité basse, pas encore de table) — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>
    <p class="a-faire">Page à réaliser : BF-55 (priorité basse, pas encore de table).</p>
@endsection
