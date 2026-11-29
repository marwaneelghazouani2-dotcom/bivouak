{{-- Créer un compte — CU2 · BF-03 · RG2 — Propriétaire : Ilyass --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>
    <p class="a-faire">Page à réaliser : CU2 · BF-03 · RG2.</p>
@endsection
