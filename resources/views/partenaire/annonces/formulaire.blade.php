{{-- Déposer une annonce — CU8, CU9 · BF-20 à BF-24, BF-31 · RG4 à RG6, RG13 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partenaire.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/partenaire-annonces.js') }}" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const livraison = document.getElementById('livraison_possible');
            const zone = document.getElementById('zone_livraison');
            const tarif = document.getElementById('tarif_livraison');

            function actualiserChampsLivraison() {
                const active = livraison.checked;

                zone.disabled = !active;
                tarif.disabled = !active;

                zone.required = active;
                tarif.required = active;
            }

            livraison.addEventListener('change', actualiserChampsLivraison);
            actualiserChampsLivraison();
        });
    </script>
@endpush

@section('contenu')
    <div class="page-partenaire">
        <h1>{{ $titre }}</h1>

        <form method="POST"
            action="{{ isset($annonce) ? route('partenaire.annonces.mettre-a-jour', $annonce->id_annonce) : route('partenaire.annonces.enregistrer') }}"
            enctype="multipart/form-data">
            @csrf

            <div class="champ">
                <label for="titre">Titre</label>
                <input type="text" id="titre" name="titre"
                    value="{{ old('titre', $annonce->titre ?? '') }}"
                    maxlength="150" required>
                @error('titre') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="description">Description</label>
                <textarea id="description" name="description" required>{{ old('description', $annonce->description ?? '') }}</textarea>
                @error('description') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="prix_jour">Prix par jour</label>
                <input type="number" step="0.01" min="0.01"
                    id="prix_jour" name="prix_jour"
                    value="{{ old('prix_jour', $annonce->prix_jour ?? '') }}"
                    required>
                <small id="prix-conseille"
                    data-url="{{ route('api.partenaire.prix-conseille') }}"></small>
                @error('prix_jour') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="ville">Ville</label>
                <input type="text" id="ville" name="ville"
                    value="{{ old('ville', $annonce->ville ?? '') }}"
                    maxlength="100" required>
                @error('ville') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="latitude">Latitude</label>
                <input type="number" step="any" min="-90" max="90"
                    id="latitude" name="latitude"
                    value="{{ old('latitude', $annonce->latitude ?? '') }}"
                    required>
                @error('latitude') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="longitude">Longitude</label>
                <input type="number" step="any" min="-180" max="180"
                    id="longitude" name="longitude"
                    value="{{ old('longitude', $annonce->longitude ?? '') }}"
                    required>
                @error('longitude') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="date_debut_dispo">Disponible à partir du</label>
                <input type="date" id="date_debut_dispo" name="date_debut_dispo"
                    value="{{ old('date_debut_dispo', isset($annonce->date_debut_dispo) ? \Illuminate\Support\Carbon::parse($annonce->date_debut_dispo)->format('Y-m-d') : '') }}"
                    required>
                @error('date_debut_dispo') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="date_fin_dispo">Disponible jusqu'au</label>
                <input type="date" id="date_fin_dispo" name="date_fin_dispo"
                    value="{{ old('date_fin_dispo', isset($annonce->date_fin_dispo) ? \Illuminate\Support\Carbon::parse($annonce->date_fin_dispo)->format('Y-m-d') : '') }}"
                    required>
                @error('date_fin_dispo') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ case">
                <input type="checkbox" id="livraison_possible"
                    value="1" name="livraison_possible"
                    {{ old('livraison_possible', $annonce->livraison_possible ?? false) ? 'checked' : '' }}>
                <label for="livraison_possible">Livraison possible</label>
            </div>

            <div class="champ">
                <label for="zone_livraison">Zone de livraison</label>
                <input type="text" id="zone_livraison" name="zone_livraison"
                    value="{{ old('zone_livraison', $annonce->zone_livraison ?? '') }}"
                    maxlength="255">
                @error('zone_livraison') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="tarif_livraison">Tarif de livraison</label>
                <input type="number" step="0.01" min="0"
                    id="tarif_livraison" name="tarif_livraison"
                    value="{{ old('tarif_livraison', $annonce->tarif_livraison ?? '') }}">
                @error('tarif_livraison') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="photos">Photos</label>
                <input type="file" id="photos" name="photos[]"
                    accept=".jpg,.jpeg,.png,.webp" multiple>
                @error('photos') <div class="erreur">{{ $message }}</div> @enderror
                @error('photos.*') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <div class="champ">
                <label for="id_categorie">Catégorie</label>
                <select id="id_categorie" name="id_categorie" required>
                    <option value="">Choisir une catégorie</option>
                    @foreach ($categories as $categorie)
                        <option value="{{ $categorie->id_categorie }}"
                            {{ old('id_categorie', $annonce->id_categorie ?? '') == $categorie->id_categorie ? 'selected' : '' }}>
                            {{ $categorie->libelle }}
                        </option>
                    @endforeach
                </select>
                @error('id_categorie') <div class="erreur">{{ $message }}</div> @enderror
            </div>

            <button type="submit">
                {{ isset($annonce) ? 'Enregistrer les modifications' : 'Déposer' }}
            </button>
        </form>
    </div>
@endsection
