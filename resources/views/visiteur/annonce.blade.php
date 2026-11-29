{{-- Détail d'une annonce — CU1 · BF-08 · RG24 — Propriétaire : Lina --}}
@extends('layouts.app')

@section('titre', $titre)

@push('scripts')
    <script src="{{ asset('js/reservation.js') }}"></script>
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>
    <p class="a-faire">Page à réaliser : CU1 · BF-08 · RG24.</p>
@endsection
