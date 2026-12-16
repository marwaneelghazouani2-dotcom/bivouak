{{-- Recherche — CU1 · BF-05 à BF-07 · RG10, RG24 — Propriétaire : Lina --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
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
        <label for="note-min">Note minimale de l’objet</label>
        <select id="note-min" name="note_min">
            <option value="">Toutes les notes de l’objet</option>
            @for ($note = 1; $note <= 5; $note++)
                <option value="{{ $note }}">{{ $note }}/5 et plus</option>
            @endfor
        </select>
        <label for="note-partenaire-min">Note minimale du partenaire</label>
        <select id="note-partenaire-min" name="note_partenaire_min">
            <option value="">Toutes les notes des partenaires</option>
            @for ($note = 1; $note <= 5; $note++)
                <option value="{{ $note }}">{{ $note }}/5 et plus</option>
            @endfor
        </select>
        <button class="btn" type="submit">Rechercher</button>
    </form>

    <p id="message-recherche" class="message-recherche"></p>

    <section class="zone-carte" aria-labelledby="titre-carte">
        <h2 id="titre-carte">Carte des annonces</h2>
        <p>Les points sont volontairement approximatifs afin de protéger la localisation exacte.</p>
        <div id="carte-interactive" class="carte-interactive" aria-label="Carte des annonces correspondantes"></div>
    </section>

    <div id="resultats" class="grille"></div>

    <nav id="pagination" class="pagination">
        <button type="button" id="page-precedente" class="btn btn-secondaire">Précédent</button>
        <span id="page-info"></span>
        <button type="button" id="page-suivante" class="btn btn-secondaire">Suivant</button>
    </nav>
@endsection