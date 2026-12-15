{{-- Réclamations — BF-55 (priorité basse, pas encore de table) — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin.js') }}"></script>
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>
    @forelse ($reclamations as $reclamation)
        <article class="categorie" data-id="{{ $reclamation->id_reclamation }}">
            <h2>{{ $reclamation->motif }}</h2>
            <p>
                @if ($reclamation->client)
                    Client : {{ $reclamation->client->surnom }}
                @elseif ($reclamation->partenaire)
                    Partenaire : {{ $reclamation->partenaire->surnom }}
                @endif
                · Conversation #{{ $reclamation->id_conversation }}
            </p>
            <p>{{ $reclamation->description }}</p>
            <label>Statut
                <select class="reclamation-statut">
                    @foreach (['Nouvelle', 'En cours', 'Traitee'] as $statut)
                        <option value="{{ $statut }}" @selected($reclamation->statut === $statut)>
                            {{ $statut }}
                        </option>
                    @endforeach
                </select>
            </label>
            <button type="button" class="btn btn-reclamation-statut" data-endpoint="{{ route('api.admin.reclamations.statut', ['id' => $reclamation->id_reclamation], false) }}">Mettre à jour</button>
        </article>
    @empty
        <p>Aucune réclamation.</p>
    @endforelse
@endsection
