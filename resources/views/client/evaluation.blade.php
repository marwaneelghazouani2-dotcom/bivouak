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
        <p class="admin-page__eyebrow">Votre retour · CU6</p>
        <h1 id="titre-evaluation">{{ $titre }}</h1>

        <form id="form-evaluation" class="evaluation-formulaire">
            @csrf
            <input type="hidden" name="id_reservation" value="{{ $reservation->id_reservation }}">

            <fieldset>
                <legend>Qualité de l’objet</legend>
                <div class="notation" role="radiogroup" aria-label="Note de l’objet">
                    @for ($note = 1; $note <= 5; $note++)
                        <label>
                            <input type="radio" name="note_objet" value="{{ $note }}" required>
                            <span>{{ $note }}</span>
                        </label>
                    @endfor
                </div>
            </fieldset>

            <fieldset>
                <legend>Relation avec le partenaire</legend>
                <div class="notation" role="radiogroup" aria-label="Note du partenaire">
                    @for ($note = 1; $note <= 5; $note++)
                        <label>
                            <input type="radio" name="note_partenaire" value="{{ $note }}" required>
                            <span>{{ $note }}</span>
                        </label>
                    @endfor
                </div>
            </fieldset>

            <label for="commentaire">Commentaire</label>
            <textarea id="commentaire" name="commentaire" maxlength="2000" rows="6" placeholder="Racontez votre expérience..."></textarea>
            <p id="evaluation-erreur" class="alerte alerte-erreur" hidden></p>
            <button class="btn" type="submit">Publier mon évaluation</button>
        </form>
    </section>
@endsection
