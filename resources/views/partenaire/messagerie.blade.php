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
        <p>Aucun client ne vous a encore écrit.</p>
    @else
        <div class="messagerie" data-espace="partenaire" data-ouvrir="{{ request('conversation') }}">
            <ul class="conversations">
                @foreach ($conversations as $conversation)
                    <li>
                        <button type="button" class="conversation" data-id="{{ $conversation->id_conversation }}">
                            <strong>{{ $conversation->client->surnom }}</strong>
                            <span>{{ $conversation->annonce->titre }}</span>
                        </button>
                    </li>
                @endforeach
            </ul>

            <section class="fil">
                <div id="messages" class="messages">
                    <p class="vide">Choisissez une conversation.</p>
                </div>
                <form id="form-message" hidden>
                                        <textarea id="message-contenu" name="contenu" maxlength="1000" required placeholder="Votre réponse"></textarea>
                    <p id="erreur-message" class="erreur" hidden></p>
                    <button type="submit" class="btn">Envoyer</button>
                </form>
            </section>
        </div>
    @endif
@endsection
