{{-- Évaluer la location — CU6 · BF-12 · RG19, RG20 — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/evaluation.js') }}"></script>
@endpush

@section('contenu')
    <section class="evaluation-page" aria-labelledby="titre-evaluation">
        <header class="evaluation-page__entete">
            <h1 id="titre-evaluation">{{ $titre }}</h1>
            <div class="evaluation-reservation">
                <span class="evaluation-reservation__icone" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M3 19 12 4l9 15M8.5 19 12 13l3.5 6M3 19h18" />
                    </svg>
                </span>
                <div>
                    <small>LOCATION À ÉVALUER</small>
                    <p><strong>{{ $reservation->annonce->titre }}</strong><span>{{ $reservation->date_debut }} au {{ $reservation->date_fin }}</span></p>
                </div>
            </div>
        </header>
        <p id="evaluation-message" class="evaluation-message" role="status" aria-live="polite" hidden></p>

        <form id="form-evaluation-client" class="evaluation-form" data-endpoint="{{ route('api.client.evaluations', [], false) }}">
            @csrf
            <input type="hidden" name="id_reservation" value="{{ $reservation->id_reservation }}">

            <section class="evaluation-bloc" aria-labelledby="evaluation-note-generale">
                <header class="evaluation-bloc__entete">
                    <span>01</span>
                    <div>
                        <h2 id="evaluation-note-generale">Votre note générale</h2>
                        <p>Attribuez une note au matériel et à votre expérience.</p>
                    </div>
                </header>
                <div class="evaluation-notation-grille">
                    <div class="evaluation-notation-carte">
                        <p>État de l’objet</p>
                        <div class="evaluation-etoiles" role="radiogroup" aria-label="État de l’objet, note sur 5">
                            @for ($note = 5; $note >= 1; $note--)
                                <input id="note-objet-{{ $note }}" type="radio" name="note_objet" value="{{ $note }}" aria-label="{{ $note }} sur 5" required>
                                <label for="note-objet-{{ $note }}" title="{{ $note }} sur 5" aria-hidden="true">★</label>
                            @endfor
                        </div>
                    </div>
                    <div class="evaluation-notation-carte">
                        <p>Sympathie du partenaire</p>
                        <div class="evaluation-etoiles" role="radiogroup" aria-label="Sympathie du partenaire, note sur 5">
                            @for ($note = 5; $note >= 1; $note--)
                                <input id="note-partenaire-{{ $note }}" type="radio" name="note_partenaire" value="{{ $note }}" aria-label="{{ $note }} sur 5" required>
                                <label for="note-partenaire-{{ $note }}" title="{{ $note }} sur 5" aria-hidden="true">★</label>
                            @endfor
                        </div>
                    </div>
                </div>
            </section>

            <section class="evaluation-bloc" aria-labelledby="evaluation-objet">
                <header class="evaluation-bloc__entete">
                    <span>02</span>
                    <div>
                        <h2 id="evaluation-objet">Le matériel</h2>
                        <p>Évaluez les différents aspects de l’objet loué.</p>
                    </div>
                </header>
                <div class="evaluation-criteres-grille">
                    @foreach ($criteresObjet as $index => $critere)
                        <div class="evaluation-critere-carte">
                            <p>{{ $critere }}</p>
                            <div class="evaluation-etoiles" role="radiogroup" aria-label="{{ $critere }}, note sur 5">
                                @for ($note = 5; $note >= 1; $note--)
                                    <input id="critere-objet-{{ $index }}-{{ $note }}" type="radio" name="criteres_objet[{{ $critere }}]" value="{{ $note }}" aria-label="{{ $note }} sur 5" required>
                                    <label for="critere-objet-{{ $index }}-{{ $note }}" title="{{ $note }} sur 5" aria-hidden="true">★</label>
                                @endfor
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="evaluation-bloc" aria-labelledby="evaluation-partenaire">
                <header class="evaluation-bloc__entete">
                    <span>03</span>
                    <div>
                        <h2 id="evaluation-partenaire">Le partenaire</h2>
                        <p>Partagez votre appréciation de l’accompagnement.</p>
                    </div>
                </header>
                <div class="evaluation-criteres-grille">
                    @foreach (['Ponctualité', 'Communication', 'Conseils fournis', 'Respect du matériel'] as $index => $critere)
                        <div class="evaluation-critere-carte">
                            <p>{{ $critere }}</p>
                            <div class="evaluation-etoiles" role="radiogroup" aria-label="{{ $critere }}, note sur 5">
                                @for ($note = 5; $note >= 1; $note--)
                                    <input id="critere-partenaire-{{ $index }}-{{ $note }}" type="radio" name="criteres_partenaire[{{ $critere }}]" value="{{ $note }}" aria-label="{{ $note }} sur 5" required>
                                    <label for="critere-partenaire-{{ $index }}-{{ $note }}" title="{{ $note }} sur 5" aria-hidden="true">★</label>
                                @endfor
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <div class="evaluation-commentaire">
                <label for="commentaire-evaluation">Votre commentaire <span>(facultatif)</span></label>
                <textarea id="commentaire-evaluation" name="commentaire" rows="4" maxlength="5000" placeholder="Racontez brièvement votre expérience…"></textarea>
            </div>

            <button class="btn evaluation-envoyer" type="submit" id="envoyer-evaluation">
                Envoyer mon avis
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" />
                </svg>
            </button>
        </form>
    </section>
@endsection
