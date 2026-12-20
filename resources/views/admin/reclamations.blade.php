{{-- Réclamations — BF-55 — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin.js') }}"></script>
@endpush

@section('contenu')
    <section class="admin-page reclamations-page" aria-labelledby="titre-reclamations">
        <header class="admin-page__entete reclamations-entete">
            <h1 id="titre-reclamations">{{ $titre }}</h1>
            <span class="admin-compteur">{{ $reclamations->total() }} résultat{{ $reclamations->total() > 1 ? 's' : '' }}</span>
        </header>

        @php
            $nombreTotal = (int) $compteurs->sum();
        @endphp
        <nav class="reclamation-resume" aria-label="Filtrer les réclamations par statut">
            <a class="reclamation-resume__carte {{ $statutSelectionne === '' ? 'reclamation-resume__carte--active' : '' }}"
               href="{{ route('admin.reclamations', $recherche !== '' ? ['recherche' => $recherche] : []) }}">
                <span>Toutes</span><strong>{{ $nombreTotal }}</strong>
            </a>
            @foreach ([
                \App\Models\Reclamation::STATUT_NOUVELLE => 'Nouvelles',
                \App\Models\Reclamation::STATUT_EN_COURS => 'En cours',
                \App\Models\Reclamation::STATUT_TRAITE => 'Traitées',
            ] as $statut => $libelle)
                <a class="reclamation-resume__carte {{ $statutSelectionne === $statut ? 'reclamation-resume__carte--active' : '' }}"
                   href="{{ route('admin.reclamations', array_filter(['statut' => $statut, 'recherche' => $recherche ?: null])) }}">
                    <span>{{ $libelle }}</span><strong>{{ $compteurs[$statut] ?? 0 }}</strong>
                </a>
            @endforeach
        </nav>

        <form class="reclamations-filtres" method="GET" action="{{ route('admin.reclamations') }}">
            <label>
                Rechercher
                <input type="search" name="recherche" value="{{ $recherche }}" placeholder="Nom, e-mail, motif ou conversation">
            </label>
            <label>
                Statut
                <select name="statut">
                    <option value="">Tous les statuts</option>
                    <option value="{{ \App\Models\Reclamation::STATUT_NOUVELLE }}" @selected($statutSelectionne === \App\Models\Reclamation::STATUT_NOUVELLE)>Nouvelle</option>
                    <option value="{{ \App\Models\Reclamation::STATUT_EN_COURS }}" @selected($statutSelectionne === \App\Models\Reclamation::STATUT_EN_COURS)>En cours</option>
                    <option value="{{ \App\Models\Reclamation::STATUT_TRAITE }}" @selected($statutSelectionne === \App\Models\Reclamation::STATUT_TRAITE)>Traitée</option>
                </select>
            </label>
            <button class="btn" type="submit">Appliquer</button>
            @if ($recherche !== '' || $statutSelectionne !== '')
                <a class="reclamations-filtres__effacer" href="{{ route('admin.reclamations') }}">Effacer les filtres</a>
            @endif
        </form>

        <div class="reclamations-liste">
            @forelse ($reclamations as $reclamation)
                @php
                    $deposant = $reclamation->client ?? $reclamation->partenaire;
                    $clientConversation = $reclamation->conversation?->client ?? $reclamation->client;
                    $partenaireConversation = $reclamation->conversation?->annonce?->partenaire ?? $reclamation->partenaire;
                @endphp
                <article class="reclamation-ligne" data-id="{{ $reclamation->id_reclamation }}">
                    <header class="reclamation-ligne__entete">
                        <div>
                            <span class="reclamation-reference">Réclamation #{{ $reclamation->id_reclamation }}</span>
                            <h2>{{ $reclamation->motif }}</h2>
                        </div>
                        <span class="reclamation-badge reclamation-badge--{{ \Illuminate\Support\Str::slug($reclamation->statut) }}">
                            {{ $reclamation->statut === \App\Models\Reclamation::STATUT_TRAITE ? 'Traitée' : $reclamation->statut }}
                        </span>
                    </header>

                    <p class="reclamation-meta">
                        Signalée par {{ $reclamation->client ? 'le client' : 'le partenaire' }}
                        {{ $deposant?->surnom ?? 'Compte indisponible' }}
                        · {{ \Illuminate\Support\Carbon::parse($reclamation->date_reclamation)->format('d/m/Y à H\hi') }}
                    </p>

                    <div class="reclamation-description">
                        <span>Description du problème</span>
                        <p>{{ $reclamation->description }}</p>
                    </div>

                    @if ($reclamation->conversation)
                        <section class="reclamation-conversation" aria-label="Contexte de la conversation">
                            <div>
                                <span>Annonce</span>
                                <strong>{{ $reclamation->conversation->annonce?->titre ?? 'Annonce indisponible' }}</strong>
                            </div>
                            <div>
                                <span>Client</span>
                                <strong>{{ $clientConversation?->surnom ?? 'Compte indisponible' }}</strong>
                            </div>
                            <div>
                                <span>Partenaire</span>
                                <strong>{{ $partenaireConversation?->surnom ?? 'Compte indisponible' }}</strong>
                            </div>
                            <a class="btn btn-secondaire" href="{{ route('admin.conversations.afficher', ['id' => $reclamation->conversation->id_conversation]) }}">
                                Consulter la conversation
                            </a>
                        </section>
                    @else
                        <p class="reclamation-conversation-indisponible">La conversation liée n’est plus disponible.</p>
                    @endif

                    <div class="reclamation-actions">
                        <label>
                            Statut
                            <select class="reclamation-statut">
                                @foreach ([
                                    \App\Models\Reclamation::STATUT_NOUVELLE => 'Nouvelle',
                                    \App\Models\Reclamation::STATUT_EN_COURS => 'En cours',
                                    \App\Models\Reclamation::STATUT_TRAITE => 'Traitée',
                                ] as $statut => $libelle)
                                    <option value="{{ $statut }}" @selected($reclamation->statut === $statut)>{{ $libelle }}</option>
                                @endforeach
                            </select>
                        </label>
                        <button type="button" class="btn btn-reclamation-statut" data-endpoint="{{ route('api.admin.reclamations.statut', ['id' => $reclamation->id_reclamation], false) }}">Mettre à jour</button>
                    </div>
                </article>
            @empty
                <div class="reclamation-vide">
                    <h2>Aucun résultat</h2>
                    <p>Aucune réclamation ne correspond aux filtres choisis.</p>
                    @if ($recherche !== '' || $statutSelectionne !== '')
                        <a href="{{ route('admin.reclamations') }}">Afficher toutes les réclamations</a>
                    @endif
                </div>
            @endforelse
        </div>

        {{ $reclamations->links() }}
    </section>
@endsection
