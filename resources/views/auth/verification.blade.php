{{-- Vérification en deux étapes — CU3 · BF-04, BF-50 · RG1, RG3 — Propriétaire : Ilyass --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>
    <p class="a-faire">Page à réaliser : CU3 · BF-04, BF-50 · RG1, RG3.</p>
@endsection
