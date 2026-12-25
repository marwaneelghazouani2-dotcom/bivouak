{{-- Catégories — CU18 · BF-51 — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin.js') }}"></script>
@endpush

@section('contenu')
    <section class="admin-page categorie-page" aria-labelledby="titre-categories">
        <div class="categorie-entete">
            <div class="categorie-entete__texte">
                <h1 id="titre-categories">{{ $titre }}</h1>
            </div>
            <div class="categorie-entete__actions">
                <span class="admin-compteur">{{ $categories->count() }} catégorie{{ $categories->count() > 1 ? 's' : '' }}</span>
                <button class="btn" type="button" id="bouton-ajouter-categorie">Ajouter une catégorie</button>
            </div>
        </div>

        <p id="categorie-erreur" class="categorie-erreur" role="alert" aria-live="polite" hidden></p>

        <div class="categorie-layout">
            <aside class="categorie-formulaire" id="categorie-formulaire" hidden>
                <h2 id="categorie-formulaire-titre">Nouvelle catégorie</h2>
                <form id="form-categorie">
                    @csrf
                    <input type="hidden" id="categorie-id" value="">

                    <label for="categorie-libelle">Libellé</label>
                    <input id="categorie-libelle" name="libelle" type="text" maxlength="100" required>

                    <label for="categorie-description">Description</label>
                    <textarea id="categorie-description" name="description" rows="5"></textarea>

                    <label for="categorie-duree-min">Durée de location minimale (jours)</label>
                    <input id="categorie-duree-min" name="duree_min" type="number" min="1" max="365" placeholder="Pas de minimum">

                    <label for="categorie-duree-max">Durée de location maximale (jours)</label>
                    <input id="categorie-duree-max" name="duree_max" type="number" min="1" max="365" placeholder="Pas de maximum">

                    <div class="categorie-formulaire__actions">
                        <button class="btn" type="submit" id="categorie-enregistrer">Enregistrer</button>
                        <button class="btn btn-secondaire" type="button" id="categorie-annuler">Annuler</button>
                    </div>
                </form>
            </aside>

            <div class="categorie-liste" id="liste-categories" aria-label="Catégories enregistrées">
                @forelse ($categories as $categorie)
                    <article class="categorie-ligne" data-id="{{ $categorie->id_categorie }}"
                             data-duree-min="{{ $categorie->duree_min }}" data-duree-max="{{ $categorie->duree_max }}">
                        <div class="categorie-ligne__contenu">
                            <h2 class="categorie-libelle">{{ $categorie->libelle }}</h2>
                            @if ($categorie->description)
                                <p class="categorie-description">{{ $categorie->description }}</p>
                            @endif
                            <p class="categorie-duree">Durée de location : {{ $categorie->libelleDuree() ?? 'libre' }}</p>
                        </div>
                        <div class="categorie-actions">
                            <button class="btn btn-secondaire bouton-modifier" type="button" data-id="{{ $categorie->id_categorie }}">Modifier</button>
                            <button class="btn btn-danger bouton-supprimer" type="button" data-id="{{ $categorie->id_categorie }}">Supprimer</button>
                        </div>
                    </article>
                @empty
                    <p class="categorie-vide">Aucune catégorie enregistrée. Ajoutez-en une pour organiser les annonces.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
