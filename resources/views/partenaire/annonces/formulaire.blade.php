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
    <input type="text" name="titre" value="{{ old('titre') }}"><br>
    @error('titre') <div>{{ $message }}</div> @enderror

    <label>Description</label>
    <textarea name="description">{{ old('description') }}</textarea><br>
    @error('description') <div>{{ $message }}</div> @enderror

    <label>Prix par jour</label>
    <input type="number" step="0.01" name="prix_jour" value="{{ old('prix_jour') }}"><br>
    @error('prix_jour') <div>{{ $message }}</div> @enderror

    <label>Ville</label>
    <input type="text" name="ville" value="{{ old('ville') }}"><br>
    @error('ville') <div>{{ $message }}</div> @enderror

    <label>Latitude</label>
    <input type="number" step="any" name="latitude" value="{{ old('latitude') }}"><br>
    @error('latitude') <div>{{ $message }}</div> @enderror

    <label>Longitude</label>
    <input type="number" step="any" name="longitude" value="{{ old('longitude') }}"><br>
    @error('longitude') <div>{{ $message }}</div> @enderror

    <label>Disponible à partir du</label>
    <input type="date" name="date_debut_dispo" value="{{ old('date_debut_dispo') }}"><br>
    @error('date_debut_dispo') <div>{{ $message }}</div> @enderror

    <label>Disponible jusqu'au</label>
    <input type="date" name="date_fin_dispo" value="{{ old('date_fin_dispo') }}"><br>
    @error('date_fin_dispo') <div>{{ $message }}</div> @enderror

    <input type="checkbox" value="1" name="livraison_possible" {{ old('livraison_possible') ? 'checked' : '' }}> <label>Livraison possible</label><br>

    <label>Zone de livraison</label>
    <input type="text" name="zone_livraison" value="{{ old('zone_livraison') }}"><br>
    @error('zone_livraison') <div>{{ $message }}</div> @enderror

    <label>Tarif de livraison</label>
    <input type="number" step="0.01" name="tarif_livraison" value="{{ old('tarif_livraison') }}"><br>
    @error('tarif_livraison') <div>{{ $message }}</div> @enderror

    <label>Photos</label>
    <input type="file" name="photos[]" multiple><br>
    @error('photos') <div>{{ $message }}</div> @enderror
    @error('photos.*') <div>{{ $message }}</div> @enderror

    <label>Catégorie</label>
    <select name="id_categorie">
    @foreach ($categories as $categorie)
        <option value="{{ $categorie->id_categorie }}" {{ old('id_categorie') == $categorie->id_categorie ? 'selected' : '' }}>{{ $categorie->libelle }}</option>
    @endforeach
    </select><br>
    @error('id_categorie') <div>{{ $message }}</div> @enderror

    <button type="submit">Déposer</button>
</form>
@endsection
