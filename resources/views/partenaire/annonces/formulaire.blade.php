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

    <label>Titre</label>
    <input type="text" name="titre"><br>

    <label>Description</label>
    <textarea name="description"></textarea><br>

    <label>Prix par jour</label>
    <input type="number" step="0.01" name="prix_jour"><br>

    <label>Ville</label>
    <input type="text" name="ville"><br>

    <label>Latitude</label>
    <input type="number" step="any" name="latitude"><br>

    <label>Longitude</label>
    <input type="number" step="any" name="longitude"><br>

    <label>Disponible à partir du</label>
    <input type="date" name="date_debut_dispo"><br>

    <label>Disponible jusqu'au</label>
    <input type="date" name="date_fin_dispo"><br>

    <input type="checkbox" value="1" name="livraison_possible"> <label>Livraison possible</label><br>

    <label>Zone de livraison</label>
    <input type="text" name="zone_livraison"><br>

    <label>Tarif de livraison</label>
    <input type="number" step="0.01" name="tarif_livraison"><br>

    <label>Photos</label>
    <input type="file" name="photos[]" multiple><br>

    <label>Catégorie</label>
    <select name="id_categorie">
    @foreach ($categories as $categorie)
        <option value="{{ $categorie->id_categorie }}">{{ $categorie->libelle }}</option>
    @endforeach
    </select><br>

    <button type="submit">Déposer</button>
</form>
@endsection
