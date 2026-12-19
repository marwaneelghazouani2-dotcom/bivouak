{{-- Réclamations — BF-55 — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin.js') }}"></script>
@endpush

@section('contenu')
    <section class="admin-page reclamations-page" aria-labelledby="titre-reclamations">
        <h1 id="titre-reclamations">{{ $titre }}</h1>
        <p class="reclamations-introduction">Consulte les signalements reçus et mets à jour leur état de traitement.</p>

        <div class="reclamations-liste">
            @forelse ($reclamations as $reclamation)
                <article class="reclamation-ligne" data-id="{{ $reclamation->id_reclamation }}">
                    <h2>{{ $reclamation->motif }}</h2>
                    <p class="reclamation-meta">
                        @if ($reclamation->client)
                            Client : {{ $reclamation->client->surnom }}
                        @elseif ($reclamation->partenaire)
                            Partenaire : {{ $reclamation->partenaire->surnom }}
                        @endif
                        · Conversation #{{ $reclamation->id_conversation }}
                        · Reçue le {{ \Illuminate\Support\Carbon::parse($reclamation->date_reclamation)->format('d/m/Y à H\hi') }}
                    </p>
                    <p class="reclamation-description">{{ $reclamation->description }}</p>
                    <div class="reclamation-actions">
                        <label>
                            Statut
                            <select class="reclamation-statut">
                                @foreach (['Nouvelle' => 'Nouvelle', 'En cours' => 'En cours', 'Traitee' => 'Traitée'] as $statut => $libelle)
                                    <option value="{{ $statut }}" @selected($reclamation->statut === $statut)>
                                        {{ $libelle }}
                                    </option>
                                @endforeach
                            </select>
                        </label>
                        <button type="button" class="btn btn-reclamation-statut" data-endpoint="{{ route('api.admin.reclamations.statut', ['id' => $reclamation->id_reclamation], false) }}">Mettre à jour</button>
                    </div>
                </article>
            @empty
                <p class="reclamation-vide">Aucune réclamation à traiter pour le moment.</p>
            @endforelse
        </div>
    </section>
@endsection
