{{-- Recherche — CU1 · BF-05 à BF-07 · RG10, RG24 — Propriétaire : Lina --}}
@extends('layouts.app')

@section('titre', $titre)

@push('scripts')
    <script src="{{ asset('js/recherche.js') }}"></script>
    <script src="{{ asset('js/carte.js') }}"></script>
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>
    <p class="a-faire">Page à réaliser : CU1 · BF-05 à BF-07 · RG10, RG24.</p>
@endsection
