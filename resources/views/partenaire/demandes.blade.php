{{-- Demandes de réservation — CU13 · BF-29 · RG14 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/partenaire.css') }}?v={{ filemtime(public_path('css/partenaire.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/partenaire-demandes.js') }}" defer></script>
@endpush

@section('contenu')
    <div class="page-partenaire page-partenaire--demandes">
        <header class="demandes-entete">
            <div>
                <h1>{{ $titre }}</h1>
                <p>Consultez les demandes reçues et répondez avant leur échéance.</p>
            </div>
        </header>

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
