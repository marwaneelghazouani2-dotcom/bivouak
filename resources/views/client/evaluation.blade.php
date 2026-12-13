{{-- Évaluer la location — CU6 · BF-12 · RG19, RG20 — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/evaluation.js') }}"></script>
@endpush

@section('contenu')
    <section class="evaluation-page" aria-labelledby="titre-evaluation">
        <h1 id="titre-evaluation">{{ $titre }}</h1>
        <p>Votre location : <strong>{{ $reservation->annonce->titre }}</strong> · {{ $reservation->date_debut }} au {{ $reservation->date_fin }}</p>
        <p id="evaluation-message" role="status" aria-live="polite" hidden></p>

        <form id="form-evaluation-client" data-endpoint="{{ route('api.client.evaluations', [], false) }}">
            @csrf
            <input type="hidden" name="id_reservation" value="{{ $reservation->id_reservation }}">

            <label for="note-objet">État de l’objet (1 à 5)</label>
            <select id="note-objet" name="note_objet" required>
                <option value="">Choisir une note</option>
                @for ($note = 1; $note <= 5; $note++)
                    <option value="{{ $note }}">{{ $note }}/5</option>
                @endfor
            </select>

            <fieldset>
                <legend>Critères propres à cet objet</legend>
                @foreach ($criteresObjet as $index => $critere)
                    <label for="critere-objet-{{ $index }}">{{ $critere }} (1 à 5)</label>
                    <select id="critere-objet-{{ $index }}" name="criteres_objet[{{ $critere }}]" required>
                        <option value="">Choisir une note</option>
                        @for ($note = 1; $note <= 5; $note++)
                            <option value="{{ $note }}">{{ $note }}/5</option>
                        @endfor
                    </select>
                @endforeach
            </fieldset>

            <label for="note-partenaire">Sympathie du partenaire (1 à 5)</label>
            <select id="note-partenaire" name="note_partenaire" required>
                <option value="">Choisir une note</option>
                @for ($note = 1; $note <= 5; $note++)
                    <option value="{{ $note }}">{{ $note }}/5</option>
                @endfor
            </select>

            <fieldset>
                <legend>Critères d’évaluation du partenaire</legend>
                @foreach (['Ponctualité', 'Communication', 'Conseils fournis', 'Respect du matériel'] as $index => $critere)
                    <label for="critere-partenaire-{{ $index }}">{{ $critere }} (1 à 5)</label>
                    <select id="critere-partenaire-{{ $index }}" name="criteres_partenaire[{{ $critere }}]" required>
                        <option value="">Choisir une note</option>
                        @for ($note = 1; $note <= 5; $note++)
                            <option value="{{ $note }}">{{ $note }}/5</option>
                        @endfor
                    </select>
                @endforeach
            </fieldset>

            <label for="commentaire-evaluation">Commentaire (facultatif)</label>
            <textarea id="commentaire-evaluation" name="commentaire" rows="6" maxlength="5000"></textarea>

            <button class="btn" type="submit" id="envoyer-evaluation">Envoyer mon avis</button>
        </form>
    </section>
@endsection
