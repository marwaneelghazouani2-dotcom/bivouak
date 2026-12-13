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
    <section class="admin-page moderation-page" aria-labelledby="titre-moderation">
        <h1 id="titre-moderation">{{ $titre }}</h1>
        <p>Les annonces sont retirées en passant leur statut à « Supprimée » ; les avis restent conservés mais masqués.</p>
        <p id="admin-action-erreur" class="categorie-erreur" role="alert" aria-live="polite" hidden></p>

        <section class="moderation-section" aria-labelledby="titre-annonces">
            <h2 id="titre-annonces">Annonces</h2>
            <div class="moderation-liste">
                @forelse ($annonces as $annonce)
                    <article class="moderation-ligne">
                        <div>
                            <h3>{{ $annonce->titre }}</h3>
                            <p>{{ $annonce->partenaire?->surnom }} · {{ $annonce->ville }} · <span class="statut statut--{{ \Illuminate\Support\Str::slug($annonce->statut) }}">{{ $annonce->libelleStatut() }}</span></p>
                        </div>
                        <button
                            class="btn btn-danger"
                            type="button"
                            data-admin-action
                            data-endpoint="{{ route('api.admin.annonces.supprimer', ['id' => $annonce->id_annonce], false) }}"
                            data-motif="Suppression administrative"
                            data-confirm="Marquer cette annonce comme supprimée ? Elle sera retirée du site."
                        >Supprimer l’annonce</button>
                    </article>
                @empty
                    <p>Aucune annonce à modérer.</p>
                @endforelse
            </div>
        </section>

        <section class="moderation-section" aria-labelledby="titre-avis-clients">
            <h2 id="titre-avis-clients">Avis des clients</h2>
            <div class="moderation-liste">
                @forelse ($evaluationsClient as $evaluation)
                    <article class="moderation-ligne">
                        <div>
                            <h3>{{ $evaluation->reservation?->annonce?->titre }} · {{ $evaluation->reservation?->client?->surnom }}</h3>
                            <p>État : {{ $evaluation->note_objet }}/5 · Partenaire : {{ $evaluation->note_partenaire }}/5</p>
                            <p>{{ $evaluation->commentaire ?: 'Aucun commentaire.' }}</p>
                        </div>
                        <button
                            class="btn btn-danger"
                            type="button"
                            data-admin-action
                            data-endpoint="{{ route('api.admin.avis.masquer', ['type' => 'evaluation_client', 'id' => $evaluation->id_eval_client], false) }}"
                            data-motif="Masquage administratif"
                            data-confirm="Masquer cet avis ?"
                        >Masquer l’avis</button>
                    </article>
                @empty
                    <p>Aucun avis client à modérer.</p>
                @endforelse
            </div>
        </section>

        <section class="moderation-section" aria-labelledby="titre-avis-partenaires">
            <h2 id="titre-avis-partenaires">Avis des partenaires</h2>
            <div class="moderation-liste">
                @forelse ($evaluationsPartenaire as $evaluation)
                    <article class="moderation-ligne">
                        <div>
                            <h3>{{ $evaluation->reservation?->client?->surnom }} · {{ $evaluation->reservation?->annonce?->titre }}</h3>
                            <p>Client : {{ $evaluation->note_client }}/5</p>
                            <p>{{ $evaluation->commentaire ?: 'Aucun commentaire.' }}</p>
                        </div>
                        <button
                            class="btn btn-danger"
                            type="button"
                            data-admin-action
                            data-endpoint="{{ route('api.admin.avis.masquer', ['type' => 'evaluation_partenaire', 'id' => $evaluation->id_eval_partenaire], false) }}"
                            data-motif="Masquage administratif"
                            data-confirm="Masquer cet avis ?"
                        >Masquer l’avis</button>
                    </article>
                @empty
                    <p>Aucun avis partenaire à modérer.</p>
                @endforelse
            </div>
        </section>
    </section>
@endsection
