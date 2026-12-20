{{-- Messages — CU5 · BF-11, BF-40 · RG15 — Propriétaire : Marouane --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/messagerie.css') }}?v={{ filemtime(public_path('css/messagerie.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/messagerie.js') }}"></script>
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>

    @if ($conversations->isEmpty())
        <p>Aucune conversation pour l'instant. Contactez un partenaire depuis la fiche d'une annonce.</p>
    @else
        {{-- data-espace sert au JavaScript à construire l'URL : api/client/conversations/{id}/messages --}}
        <div class="messagerie" data-espace="client" data-ouvrir="{{ request('conversation') }}">
            <section class="messagerie__conversations" aria-label="Liste des conversations">
                <h2 class="messagerie__titre">Conversations</h2>
                <ul class="conversations">
                    @foreach ($conversations as $conversation)
                        <li>
                            <button type="button" class="conversation"
                                    data-id="{{ $conversation->id_conversation }}"
                                    data-avec="{{ $conversation->annonce->partenaire->surnom }}"
                                    data-titre="{{ $conversation->annonce->titre }}"
                                    data-lien="{{ route('annonces.afficher', $conversation->id_annonce) }}">
                                <strong>{{ $conversation->annonce->partenaire->surnom }}</strong>
                                <span>{{ $conversation->annonce->titre }}</span>
                                @if ($conversation->non_lus > 0)
                                    <span class="badge-non-lus">{{ $conversation->non_lus }}</span>
                                @endif
                            </button>
                        </li>
                    @endforeach
                </ul>
            </section>

            @include('messagerie.fil', ['placeholder' => 'Votre message'])
        </div>
    @endif
@endsection