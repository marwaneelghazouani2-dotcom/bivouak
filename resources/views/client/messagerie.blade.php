{{-- Messages — CU5 · BF-11, BF-40 · RG15 — Propriétaire : Marouane --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
    <link rel="stylesheet" href="{{ asset('css/messagerie.css') }}">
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
            <ul class="conversations">
                @foreach ($conversations as $conversation)
                    <li>
                        <button type="button" class="conversation" data-id="{{ $conversation->id_conversation }}">
                            {{ $conversation->annonce->titre }}
                        </button>
                    </li>
                @endforeach
            </ul>

            <section class="fil">
                <div id="messages" class="messages">
                    <p class="vide">Choisissez une conversation.</p>
                </div>
                <form id="form-message" hidden>
                    <textarea id="message-contenu" name="contenu"hp-ext-install pdo_mysql intl zip opcache \ maxlength="1000" required placeholder="Votre message"></textarea>
                    <p id="erreur-message" class="erreur" hidden></p>
                    <button type="submit" class="btn">Envoyer</button>
                </form>
            </section>
        </div>
    @endif
@endsection
