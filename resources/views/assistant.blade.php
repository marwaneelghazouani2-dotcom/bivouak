{{-- Assistant Bivouak (chatbot à règles) — Propriétaire : Ilyass --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/assistant.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/assistant.js') }}"></script>
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>

    <div class="assistant" data-choix="{{ json_encode($question['choix']) }}">
        <div id="assistant-fil" class="assistant-fil">
            <p class="bulle bot">Bonjour ! Je vous aide à trouver le bon matériel. Vous pouvez tout écrire en une phrase,
                par exemple : « camping à Marrakech du 20 au 23 décembre pour 4 personnes, 100 MAD ».</p>
            <p class="bulle bot">Vous avez une question ? Demandez-moi par exemple « comment annuler ? » ou « je n'ai pas reçu le code ».</p>
            <p class="bulle bot">{{ $question['texte'] }}</p>
        </div>

        <div id="assistant-choix" class="assistant-choix"></div>

        <form id="assistant-form" class="assistant-form">
            <input id="assistant-champ" type="text" maxlength="300" autocomplete="off" placeholder="Votre réponse…">
            <button type="submit" class="btn">Envoyer</button>
        </form>
    </div>
@endsection
