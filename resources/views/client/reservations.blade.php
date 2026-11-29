{{-- Mes réservations — CU4 · BF-09, BF-10, BF-14 · RG9 à RG14 — Propriétaire : Ilyass --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/reservation.js') }}"></script>
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>
    <p class="a-faire">Page à réaliser : CU4 · BF-09, BF-10, BF-14 · RG9 à RG14.</p>
@endsection
