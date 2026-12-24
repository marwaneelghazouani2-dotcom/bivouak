{{-- Modification administrative d’une annonce --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@section('contenu')
    <section class="admin-page admin-annonce-edition" aria-labelledby="titre-edition-annonce">
        <header class="admin-page__entete">
            <h1 id="titre-edition-annonce">{{ $titre }}</h1>
            <p class="admin-introduction">{{ $annonce->titre }} · annonce de {{ $annonce->partenaire?->surnom }}</p>
        </header>

        @if ($errors->any())
            <div class="categorie-erreur" role="alert">
                <strong>Vérifiez les informations ci-dessous.</strong>
                <ul>
                    @foreach ($errors->all() as $erreur)
                        <li>{{ $erreur }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form class="admin-annonce-formulaire" method="POST" action="{{ route('admin.annonces.mettre-a-jour', ['id' => $annonce->id_annonce]) }}">
            @csrf
            @method('PUT')

            <div class="admin-annonce-formulaire__grille">
                <label>Titre
                    <input name="titre" value="{{ old('titre', $annonce->titre) }}" maxlength="150" required>
                </label>
                <label>Catégorie
                    <select name="id_categorie" required>
                        @foreach ($categories as $categorie)
                            <option value="{{ $categorie->id_categorie }}" @selected((int) old('id_categorie', $annonce->id_categorie) === $categorie->id_categorie)>
                                {{ $categorie->libelle }}
                            </option>
                        @endforeach
                    </select>
                </label>
                <label>Prix par jour (MAD)
                    <input type="number" name="prix_jour" min="0.01" step="0.01" value="{{ old('prix_jour', $annonce->prix_jour) }}" required>
                </label>
                <label>Ville
                    <input name="ville" value="{{ old('ville', $annonce->ville) }}" maxlength="100" required>
                </label>
                <label>Latitude
                    <input type="number" name="latitude" min="-90" max="90" step="any" value="{{ old('latitude', $annonce->latitude) }}" required>
                </label>
                <label>Longitude
                    <input type="number" name="longitude" min="-180" max="180" step="any" value="{{ old('longitude', $annonce->longitude) }}" required>
                </label>
                <label>Date de début de disponibilité
                    <input type="date" name="date_debut_dispo" value="{{ old('date_debut_dispo', $annonce->date_debut_dispo->format('Y-m-d')) }}" required>
                </label>
                <label>Date de fin de disponibilité
                    <input type="date" name="date_fin_dispo" value="{{ old('date_fin_dispo', $annonce->date_fin_dispo->format('Y-m-d')) }}" required>
                </label>
            </div>

            <label>Description
                <textarea name="description" rows="5" required>{{ old('description', $annonce->description) }}</textarea>
            </label>

            <label class="admin-annonce-livraison">
                <input type="checkbox" name="livraison_possible" value="1" @checked(old('livraison_possible', $annonce->livraison_possible))>
                Livraison possible
            </label>

            <div class="admin-annonce-formulaire__grille">
                <label>Zone de livraison
                    <input name="zone_livraison" value="{{ old('zone_livraison', $annonce->zone_livraison) }}" maxlength="255">
                </label>
                <label>Tarif de livraison (MAD)
                    <input type="number" name="tarif_livraison" min="0" step="0.01" value="{{ old('tarif_livraison', $annonce->tarif_livraison) }}">
                </label>
            </div>

            <footer class="admin-annonce-formulaire__actions">
                <a class="btn btn-secondaire" href="{{ route('admin.moderation') }}">Annuler</a>
                <button class="btn" type="submit">Enregistrer les modifications</button>
            </footer>
        </form>
    </section>
@endsection
