{{-- Modération — CU20 · BF-53 · RG7 — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin.js') }}"></script>
@endpush

@section('contenu')
    <section class="admin-page moderation-page" aria-labelledby="titre-moderation">
        <header class="admin-page__entete">
            <h1 id="titre-moderation">{{ $titre }}</h1>
        </header>
        <p id="admin-action-erreur" class="categorie-erreur" role="alert" aria-live="polite" hidden></p>

        <section class="moderation-section" aria-labelledby="titre-annonces">
            <div class="moderation-section__entete">
                <h2 id="titre-annonces">Annonces</h2>
                <span class="admin-compteur">{{ $annonces->count() }}</span>
            </div>
            <div class="moderation-liste">
                @forelse ($annonces as $annonce)
                    <article class="moderation-ligne">
                        <div class="moderation-ligne__contenu">
                            <h3>{{ $annonce->titre }}</h3>
                            <p class="moderation-meta">{{ $annonce->partenaire?->surnom }} <span aria-hidden="true">·</span> {{ $annonce->ville }}</p>
                            <span class="statut statut--{{ \Illuminate\Support\Str::slug($annonce->statut) }}">{{ $annonce->libelleStatut() }}</span>
                        </div>
                        <div class="moderation-ligne__actions">
                            <a class="btn btn-secondaire" href="{{ route('admin.annonces.modifier', ['id' => $annonce->id_annonce]) }}">Modifier</a>
                            <button
                                class="btn btn-danger"
                                type="button"
                                data-admin-action
                                data-endpoint="{{ route('api.admin.annonces.supprimer', ['id' => $annonce->id_annonce], false) }}"
                                data-motif="Suppression administrative"
                                data-confirm="Marquer cette annonce comme supprimée ? Elle sera retirée du site."
                            >Retirer du site</button>
                        </div>
                    </article>
                @empty
                    <p>Aucune annonce à modérer.</p>
                @endforelse
            </div>
        </section>

        <section class="moderation-section" aria-labelledby="titre-signalements-annonces">
            <div class="moderation-section__entete">
                <h2 id="titre-signalements-annonces">Annonces signalées</h2>
                <span class="admin-compteur">{{ $signalementsAnnonces->where('statut', '!=', \App\Models\SignalementAnnonce::STATUT_TRAITE)->count() }} à traiter</span>
            </div>
            <div class="reclamations-liste">
                @forelse ($signalementsAnnonces as $signalement)
                    <article class="reclamation-ligne" data-id="{{ $signalement->id_signalement }}">
                        <header class="reclamation-ligne__entete">
                            <div>
                                <h2>{{ $signalement->annonce?->titre ?? 'Annonce indisponible' }} · {{ $signalement->motif }}</h2>
                                <p class="reclamation-meta">
                                    Signalée par {{ $signalement->client?->surnom ?? $signalement->partenaire?->surnom ?? 'Compte indisponible' }}
                                    · {{ $signalement->date_signalement->format('d/m/Y à H\hi') }}
                                </p>
                            </div>
                            <span class="reclamation-badge reclamation-badge--{{ \Illuminate\Support\Str::slug($signalement->statut) }}">{{ $signalement->statut }}</span>
                        </header>
                        @if ($signalement->description)
                            <div class="reclamation-description">
                                <span>Précisions</span>
                                <p>{{ $signalement->description }}</p>
                            </div>
                        @endif
                        <p class="moderation-meta">
                            Partenaire : {{ $signalement->annonce?->partenaire?->surnom ?? 'Compte indisponible' }}
                            · Ville : {{ $signalement->annonce?->ville ?? 'Non renseignée' }}
                        </p>
                        <div class="moderation-ligne__actions">
                            @if ($signalement->annonce && $signalement->annonce->statut !== \App\Models\Annonce::STATUT_SUPPRIMEE)
                                <a class="btn btn-secondaire" href="{{ route('admin.annonces.modifier', ['id' => $signalement->annonce->id_annonce]) }}">Examiner / modifier</a>
                                <button
                                    class="btn btn-danger"
                                    type="button"
                                    data-admin-action
                                    data-endpoint="{{ route('api.admin.annonces.supprimer', ['id' => $signalement->annonce->id_annonce], false) }}"
                                    data-motif="Retrait après signalement"
                                    data-confirm="Retirer cette annonce du site ? Les signalements liés seront marqués comme traités."
                                >Retirer du site</button>
                            @else
                                <span class="reclamation-badge reclamation-badge--traitee">Annonce déjà retirée</span>
                            @endif
                        </div>
                        <div class="reclamation-actions">
                            <label>État du signalement
                                <select class="reclamation-statut">
                                    @foreach (['Nouvelle', 'En cours', 'Traitee'] as $statut)
                                        <option value="{{ $statut }}" @selected($signalement->statut === $statut)>{{ $statut }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <button
                                class="btn btn-secondaire btn-reclamation-statut"
                                type="button"
                                data-endpoint="{{ route('api.admin.signalements-annonces.statut', ['id' => $signalement->id_signalement], false) }}"
                            >Mettre à jour</button>
                        </div>
                    </article>
                @empty
                    <p class="reclamation-vide">Aucune annonce signalée pour le moment.</p>
                @endforelse
            </div>
        </section>

        <section class="moderation-section" aria-labelledby="titre-signalements-avis">
            <div class="moderation-section__entete">
                <h2 id="titre-signalements-avis">Signalements d’avis</h2>
                <span class="admin-compteur">{{ $signalementsAvis->where('statut', '!=', \App\Models\SignalementAvis::STATUT_TRAITE)->count() }} à traiter</span>
            </div>
            <div class="reclamations-liste">
                @forelse ($signalementsAvis as $signalement)
                    @php
                        $avisSignale = $signalement->evaluationClient ?? $signalement->evaluationPartenaire;
                        $typeAvisSignale = $signalement->id_eval_client ? 'evaluation_client' : 'evaluation_partenaire';
                        $idAvisSignale = $signalement->id_eval_client ?? $signalement->id_eval_partenaire;
                    @endphp
                    <article class="reclamation-ligne" data-id="{{ $signalement->id_signalement }}">
                        <header class="reclamation-ligne__entete">
                            <div>
                                <h2>{{ $signalement->motif }}</h2>
                                <p class="reclamation-meta">
                                    Signalé par {{ $signalement->client?->surnom ?? $signalement->partenaire?->surnom ?? 'Compte indisponible' }}
                                    · {{ $signalement->date_signalement->format('d/m/Y à H\hi') }}
                                </p>
                            </div>
                            <span class="reclamation-badge reclamation-badge--{{ \Illuminate\Support\Str::slug($signalement->statut) }}">{{ $signalement->statut }}</span>
                        </header>
                        @if ($signalement->description)
                            <div class="reclamation-description">
                                <span>Précisions</span>
                                <p>{{ $signalement->description }}</p>
                            </div>
                        @endif
                        <div class="moderation-ligne">
                            <div class="moderation-ligne__contenu">
                                <h3>{{ $avisSignale?->reservation?->annonce?->titre ?? 'Annonce indisponible' }} · {{ $avisSignale?->reservation?->client?->surnom ?? 'Client indisponible' }}</h3>
                                @if ($signalement->evaluationClient)
                                    <p class="moderation-meta">Matériel : {{ $signalement->evaluationClient->note_objet }}/5 · Partenaire : {{ $signalement->evaluationClient->note_partenaire }}/5</p>
                                @elseif ($signalement->evaluationPartenaire)
                                    <p class="moderation-meta">Évaluation du client : {{ $signalement->evaluationPartenaire->note_client }}/5</p>
                                @endif
                                <p class="moderation-commentaire">{{ $avisSignale?->commentaire ?: 'Aucun commentaire écrit.' }}</p>
                            </div>
                            @if ($avisSignale && $avisSignale->statut_publication !== \App\Models\EvaluationClient::PUBLICATION_MASQUE)
                                <button
                                    class="btn btn-danger"
                                    type="button"
                                    data-admin-action
                                    data-endpoint="{{ route('api.admin.avis.masquer', ['type' => $typeAvisSignale, 'id' => $idAvisSignale], false) }}"
                                    data-motif="Masquage après signalement"
                                    data-confirm="Masquer cet avis ? Tous les signalements liés seront marqués comme traités."
                                >Masquer l’avis</button>
                            @else
                                <span class="reclamation-badge reclamation-badge--traitee">Avis déjà masqué</span>
                            @endif
                        </div>
                        <div class="reclamation-actions">
                            <label>État du signalement
                                <select class="reclamation-statut">
                                    @foreach (['Nouvelle', 'En cours', 'Traitee'] as $statut)
                                        <option value="{{ $statut }}" @selected($signalement->statut === $statut)>{{ $statut }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <button
                                class="btn btn-secondaire btn-reclamation-statut"
                                type="button"
                                data-endpoint="{{ route('api.admin.signalements-avis.statut', ['id' => $signalement->id_signalement], false) }}"
                            >Mettre à jour</button>
                        </div>
                    </article>
                @empty
                    <p class="reclamation-vide">Aucun avis signalé pour le moment.</p>
                @endforelse
            </div>
        </section>

        <section class="moderation-section" aria-labelledby="titre-avis-clients">
            <div class="moderation-section__entete">
                <h2 id="titre-avis-clients">Avis des clients</h2>
                <span class="admin-compteur">{{ $evaluationsClient->count() }}</span>
            </div>
            <div class="moderation-liste">
                @forelse ($evaluationsClient as $evaluation)
                    <article class="moderation-ligne">
                        <div class="moderation-ligne__contenu">
                            <h3>{{ $evaluation->reservation?->annonce?->titre }} · {{ $evaluation->reservation?->client?->surnom }}</h3>
                            <p class="moderation-meta">Matériel : {{ $evaluation->note_objet }}/5 <span aria-hidden="true">·</span> Partenaire : {{ $evaluation->note_partenaire }}/5</p>
                            <p class="moderation-commentaire">{{ $evaluation->commentaire ?: 'Aucun commentaire écrit.' }}</p>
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
            <div class="moderation-section__entete">
                <h2 id="titre-avis-partenaires">Avis des partenaires</h2>
                <span class="admin-compteur">{{ $evaluationsPartenaire->count() }}</span>
            </div>
            <div class="moderation-liste">
                @forelse ($evaluationsPartenaire as $evaluation)
                    <article class="moderation-ligne">
                        <div class="moderation-ligne__contenu">
                            <h3>{{ $evaluation->reservation?->client?->surnom }} · {{ $evaluation->reservation?->annonce?->titre }}</h3>
                            <p class="moderation-meta">Évaluation du client : {{ $evaluation->note_client }}/5</p>
                            <p class="moderation-commentaire">{{ $evaluation->commentaire ?: 'Aucun commentaire écrit.' }}</p>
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
