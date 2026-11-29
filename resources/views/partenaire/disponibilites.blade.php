{{-- Disponibilités — BF-30 · RG9, RG10 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/partenaire-demandes.js') }}"></script>
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>
    <p class="a-faire">Page à réaliser : BF-30 · RG9, RG10.</p>
@endsection
