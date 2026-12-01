{{-- Catégories — CU18 · BF-51 — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin.js') }}"></script>
@endpush

@section('contenu')
    <section class="admin-page" aria-labelledby="titre-categories">
        <div class="admin-page__header">
            <div>
                <p class="admin-page__eyebrow">Administration · CU18</p>
                <h1 id="titre-categories">{{ $titre }}</h1>
            </div>
            <button class="btn" type="button" id="bouton-ajouter-categorie">Ajouter une catégorie</button>
        </div>

        <p id="categorie-erreur" class="alerte alerte-erreur" hidden></p>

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

                    <div class="categorie-formulaire__actions">
                        <button class="btn" type="submit" id="categorie-enregistrer">Enregistrer</button>
                        <button class="btn btn-secondaire" type="button" id="categorie-annuler">Annuler</button>
                    </div>
                </form>
            </aside>

            <div class="categorie-tableau">
                <div class="categorie-tableau__entete">
                    <span>Catégorie</span>
                    <span>Actions</span>
                </div>
                <div id="liste-categories">
                    @forelse ($categories as $categorie)
                        <article class="categorie-ligne" data-id="{{ $categorie->id_categorie }}">
                            <div>
                                <strong class="categorie-libelle">{{ $categorie->libelle }}</strong>
                                @if ($categorie->description)
                                    <p class="categorie-description">{{ $categorie->description }}</p>
                                @endif
                            </div>
                            <div class="categorie-actions">
                                <button class="btn btn-secondaire bouton-modifier" type="button" data-id="{{ $categorie->id_categorie }}">Modifier</button>
                                <button class="btn btn-danger bouton-supprimer" type="button" data-id="{{ $categorie->id_categorie }}">Supprimer</button>
                            </div>
                        </article>
                    @empty
                        <p class="categorie-vide">Aucune catégorie enregistrée.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </section>
@endsection
