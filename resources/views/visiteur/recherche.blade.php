{{-- Recherche — CU1 · BF-05 à BF-07 · RG10, RG24 — Propriétaire : Lina --}}
@extends('layouts.app')

@section('titre', $titre)

@push('scripts')
    <script src="{{ asset('js/recherche.js') }}"></script>
    <script src="{{ asset('js/carte.js') }}"></script>
@endpush

@section('contenu')
    <h1>Trouver du matériel</h1>

    <form id="form-recherche" class="filtres">
        <label>Du <input type="date" name="date_debut"></label>
        <label>Au <input type="date" name="date_fin"></label>
        <input type="text" name="ville" placeholder="Ville">
        <select name="categorie">
            <option value="">Toutes les catégories</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id_categorie }}">{{ $c->libelle }}</option>
            @endforeach
        </select>
        <input type="number" name="prix_min" min="0" placeholder="Prix min / jour">
        <input type="number" name="prix_max" min="0" placeholder="Prix max / jour">
        <button class="btn" type="submit">Rechercher</button>
    </form>

    <p id="message-recherche" class="message-recherche"></p>
    <div id="resultats" class="grille"></div>

    <nav id="pagination" class="pagination">
        <button type="button" id="page-precedente" class="btn btn-secondaire">Précédent</button>
        <span id="page-info"></span>
        <button type="button" id="page-suivante" class="btn btn-secondaire">Suivant</button>
    </nav>
@endsection