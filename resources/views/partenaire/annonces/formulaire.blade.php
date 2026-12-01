{{-- Déposer une annonce — CU8, CU9 · BF-20 à BF-24, BF-31 · RG4 à RG6, RG13 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/partenaire-annonces.js') }}"></script>
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>
    <form method="POST" action="{{ route('partenaire.annonces.enregistrer') }}" enctype="multipart/form-data">
    @csrf

    <input type="text" name="titre">

    <select name="id_categorie">
        @foreach ($categories as $categorie)
            <option value="{{ $categorie->id_categorie }}">{{ $categorie->libelle }}</option>
        @endforeach
    </select>

    <button type="submit">Déposer</button>
</form>
@endsection
