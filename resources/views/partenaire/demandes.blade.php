{{-- Demandes de réservation — CU13 · BF-29 · RG14 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partenaire.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/partenaire-demandes.js') }}" defer></script>
@endpush

@section('contenu')
    <div class="page-partenaire">
        <h1>{{ $titre }}</h1>

        <div
            data-live-demandes
            data-url="{{ route('api.partenaire.demandes.actualiser', [], false) }}"
            data-revision="{{ $revision }}"
        >
            @include('partenaire.partials.liste-demandes', ['demandes' => $demandes])
        </div>
        <p data-live-feedback role="status" aria-live="polite"></p>
    </div>
@endsection
