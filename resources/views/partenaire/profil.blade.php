{{-- Mon profil et historique — BF-26 — Propriétaire : Lina --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>
    <p class="a-faire">Page à réaliser : BF-26.</p>
@endsection
