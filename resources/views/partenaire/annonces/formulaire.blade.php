{{-- Déposer une annonce — CU8, CU9 · BF-20 à BF-24, BF-31 · RG4 à RG6, RG13 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partenaire.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/partenaire-annonces.js') }}"></script>
@endpush

@section('contenu')
    <div class="page-partenaire">
        <h1>{{ $titre }}</h1>

        <form method="POST" action="{{ route('partenaire.annonces.enregistrer') }}" enctype="multipart/form-data">
            @csrf

            <div class="champ">
                <label for="titre">Titre</label>
                <input type="text" id="titre" name="titre" value="{{ old('titre') }}">
                @error('titre') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description') }}</textarea>
                @error('description') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="prix_jour">Prix par jour</label>
                <input type="number" step="0.01" id="prix_jour" name="prix_jour" value="{{ old('prix_jour') }}">
                @error('prix_jour') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="ville">Ville</label>
                <input type="text" id="ville" name="ville" value="{{ old('ville') }}">
                @error('ville') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="latitude">Latitude</label>
                <input type="number" step="any" id="latitude" name="latitude" value="{{ old('latitude') }}">
                @error('latitude') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="longitude">Longitude</label>
                <input type="number" step="any" id="longitude" name="longitude" value="{{ old('longitude') }}">
                @error('longitude') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="date_debut_dispo">Disponible à partir du</label>
                <input type="date" id="date_debut_dispo" name="date_debut_dispo" value="{{ old('date_debut_dispo') }}">
                @error('date_debut_dispo') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="date_fin_dispo">Disponible jusqu'au</label>
                <input type="date" id="date_fin_dispo" name="date_fin_dispo" value="{{ old('date_fin_dispo') }}">
                @error('date_fin_dispo') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ case">
                <input type="checkbox" id="livraison_possible" value="1" name="livraison_possible" {{ old('livraison_possible') ? 'checked' : '' }}>
                <label for="livraison_possible">Livraison possible</label>
            </div>

            <div class="champ">
                <label for="zone_livraison">Zone de livraison</label>
                <input type="text" id="zone_livraison" name="zone_livraison" value="{{ old('zone_livraison') }}">
                @error('zone_livraison') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="tarif_livraison">Tarif de livraison</label>
                <input type="number" step="0.01" id="tarif_livraison" name="tarif_livraison" value="{{ old('tarif_livraison') }}">
                @error('tarif_livraison') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="photos">Photos</label>
                <input type="file" id="photos" name="photos[]" multiple>
                @error('photos') <div class="erreur">{{ $message }}</div> @enderror
                @error('photos.*') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="id_categorie">Catégorie</label>
                <select id="id_categorie" name="id_categorie">
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie->id_categorie }}" {{ old('id_categorie') == $categorie->id_categorie ? 'selected' : '' }}>{{ $categorie->libelle }}</option>
                    @endforeach
                </select>
                @error('id_categorie') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <button type="submit">Déposer</button>
        </form>
    </div>
@endsection