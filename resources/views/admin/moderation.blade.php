{{-- Modération — CU20 · BF-53 · RG7 — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin.js') }}"></script>
@endpush

@section('contenu')
    <section class="admin-page" aria-labelledby="titre-moderation">
        <p class="admin-page__eyebrow">Administration · CU20</p>
        <h1 id="titre-moderation">{{ $titre }}</h1>
        <p id="moderation-erreur" class="alerte alerte-erreur" hidden></p>

        <div class="moderation-grille">
            <section>
                <h2>Annonces actives</h2>
                @forelse ($annonces as $annonce)
                    <article class="moderation-ligne">
                        <div>
                            <strong>{{ $annonce->titre }}</strong>
                            <span>{{ $annonce->ville }}</span>
                        </div>
                        <button class="btn btn-danger bouton-supprimer-annonce" type="button" data-id="{{ $annonce->id_annonce }}">Supprimer</button>
                    </article>
                @empty
                    <p>Aucune annonce active.</p>
                @endforelse
            </section>

            <section>
                <h2>Avis visibles</h2>
                @forelse ($avisClients as $avis)
                    <article class="moderation-ligne">
                        <div>
                            <strong>Client · {{ $avis->note_objet }}/5</strong>
                            <span>{{ $avis->commentaire ?: 'Sans commentaire' }}</span>
                        </div>
                        <button class="btn btn-secondaire bouton-masquer-avis" type="button" data-type="client" data-id="{{ $avis->id_eval_client }}">Masquer</button>
                    </article>
                @empty
                    <p>Aucun avis client visible.</p>
                @endforelse
            </section>
        </div>
    </section>
@endsection
