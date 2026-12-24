{{-- Mes favoris — BF-15 — Propriétaire : Lina --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/favoris.js') }}"></script>
@endpush

@section('contenu')
    <h1>{{ $titre }}</h1>
    <p id="message-favoris" aria-live="polite"></p>

    @if ($favoris->isEmpty())
        <p>Vous n'avez aucune annonce dans vos favoris.</p>
    @else
        <div class="grille" id="liste-favoris">
            @foreach ($favoris as $annonce)
                <article class="carte" data-carte-annonce="{{ $annonce->id_annonce }}">
                    @if ($annonce->photos->isNotEmpty())
                        <img src="{{ asset('storage/' . $annonce->photos->first()->url) }}"
                             alt="{{ $annonce->titre }}">
                    @endif
                    <h2>
                        <a href="{{ route('annonces.afficher', ['id' => $annonce->id_annonce]) }}">
                            {{ $annonce->titre }}
                        </a>
                    </h2>
                    <p>{{ $annonce->ville }} · {{ number_format($annonce->prix_jour, 2, ',', ' ') }} MAD/jour</p>
                    <button type="button"
                            class="btn btn-secondaire favori-toggle"
                            data-url="{{ route('api.client.favoris.basculer', ['id' => $annonce->id_annonce], false) }}"
                            data-annonce="{{ $annonce->id_annonce }}"
                            data-favori="1"
                            aria-pressed="true">
                        Retirer des favoris
                    </button>
                </article>
            @endforeach
        </div>
    @endif
@endsection
