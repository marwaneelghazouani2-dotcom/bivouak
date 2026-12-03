{{-- Mes annonces — CU8, CU9 · BF-20 à BF-24, BF-31 · RG4 à RG6, RG13 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partenaire.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/partenaire-annonces.js') }}"></script>
@endpush

<div class="page-partenaire">
    <h1>{{ $titre }}</h1>

    @foreach ($annonces as $annonce)
        <div class="carte">
            <strong>{{ $annonce->titre }}</strong><br>
            {{ $annonce->ville }} · {{ $annonce->prix_jour }} MAD/jour
         </div>
    @endforeach
</div>

    @foreach ($annonces as $annonce)
        <p>{{ $annonce->titre }} - {{ $annonce->ville }} - {{ $annonce->prix_jour }} MAD/jour</p>
    @endforeach
@endsection
