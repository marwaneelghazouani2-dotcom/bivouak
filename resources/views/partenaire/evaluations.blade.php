{{-- Évaluations des clients — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/partenaire.css') }}?v={{ filemtime(public_path('css/partenaire.css')) }}">
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-form-evaluation-client]').forEach((form) => {
                form.addEventListener('submit', (event) => {
                    event.preventDefault();
                    const donnees = new FormData(form);
                    const body = {
                        id_reservation: Number(donnees.get('id_reservation')),
                        note_client: Number(donnees.get('note_client')),
                        commentaire: donnees.get('commentaire') || null,
                        criteres_client: {}
                    };
                    donnees.forEach((value, key) => {
                        const correspondance = key.match(/^criteres_client\[(.+)\]$/);
                        if (correspondance) body.criteres_client[correspondance[1]] = Number(value);
                    });
                    const message = form.querySelector('[data-message]');
                    const bouton = form.querySelector('[type="submit"]');
                    bouton.disabled = true;
                    api('POST', form.dataset.endpoint, body)
                        .then((result) => {
                            message.textContent = result.message;
                            form.querySelectorAll('input, select, textarea').forEach((champ) => champ.disabled = true);
                        })
                        .catch((result) => {
                            const erreurs = result.data?.errors;
                            message.textContent = erreurs
                                ? Object.values(erreurs).flat().join(' ')
                                : result.data?.message || 'Impossible d’enregistrer l’évaluation.';
                            bouton.disabled = false;
                        });
                });
            });
        });
    </script>
@endpush

@section('contenu')
    <section class="page-partenaire page-partenaire--evaluations" aria-labelledby="titre-evaluations-clients">
        <header class="evaluations-entete">
            <h1 id="titre-evaluations-clients">{{ $titre }}</h1>
            <p>Évaluez les clients après la fin de leur location.</p>
        </header>

        @forelse ($reservations as $reservation)
            <article class="carte evaluation-a-faire" id="evaluation-{{ $reservation->id_reservation }}">
                <header class="evaluation-client-entete">
                    <span class="evaluation-client-avatar" aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($reservation->client->surnom ?: $reservation->client->nom_complet ?: 'C', 0, 1)) }}</span>
                    <div class="evaluation-client-identite">
                        <span>Client à évaluer</span>
                        <h2>{{ $reservation->client->surnom ?: $reservation->client->nom_complet }}</h2>
                        <p>{{ $reservation->annonce->titre }}</p>
                    </div>
                    <a class="evaluation-profil-lien" href="{{ route('partenaire.fiche-client', ['id' => $reservation->id_client]) }}">
                        Consulter le profil
                    </a>
                </header>

                <div class="evaluation-location-meta">
                    <span>
                        Location du {{ \Illuminate\Support\Carbon::parse($reservation->date_debut)->format('d/m/Y') }}
                        au {{ \Illuminate\Support\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}
                    </span>
                    <span>Terminée</span>
                </div>

                <form class="evaluation-client-form" data-form-evaluation-client data-endpoint="{{ route('api.partenaire.evaluations', [], false) }}">
                    @csrf
                    <input type="hidden" name="id_reservation" value="{{ $reservation->id_reservation }}">
                    <section class="evaluation-bloc" aria-labelledby="evaluation-note-client-{{ $reservation->id_reservation }}">
                        <header class="evaluation-bloc__entete">
                            <span>01</span>
                            <div>
                                <h3 id="evaluation-note-client-{{ $reservation->id_reservation }}">Votre note générale</h3>
                                <p>Évaluez votre expérience avec ce client.</p>
                            </div>
                        </header>
                        <div class="evaluation-notation-grille evaluation-client-note-grille">
                            <div class="evaluation-notation-carte">
                                <p>Sympathie du client</p>
                                <div class="evaluation-etoiles" role="radiogroup" aria-label="Sympathie du client, note sur 5">
                                    @for ($note = 5; $note >= 1; $note--)
                                        <input id="note-client-{{ $reservation->id_reservation }}-{{ $note }}" type="radio" name="note_client" value="{{ $note }}" aria-label="{{ $note }} sur 5" required>
                                        <label for="note-client-{{ $reservation->id_reservation }}-{{ $note }}" title="{{ $note }} sur 5" aria-hidden="true">★</label>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </section>

                    <section class="evaluation-bloc" aria-labelledby="evaluation-criteres-client-{{ $reservation->id_reservation }}">
                        <header class="evaluation-bloc__entete">
                            <span>02</span>
                            <div>
                                <h3 id="evaluation-criteres-client-{{ $reservation->id_reservation }}">La location</h3>
                                <p>Quelques critères pour détailler votre évaluation.</p>
                            </div>
                        </header>
                        <div class="evaluation-criteres-grille">
                            @foreach (['Ponctualité', 'Soin du matériel', 'Communication', 'Respect des consignes'] as $index => $critere)
                                <div class="evaluation-critere-carte">
                                    <p>{{ $critere }}</p>
                                    <div class="evaluation-etoiles" role="radiogroup" aria-label="{{ $critere }}, note sur 5">
                                        @for ($note = 5; $note >= 1; $note--)
                                            <input id="critere-client-{{ $reservation->id_reservation }}-{{ $index }}-{{ $note }}" type="radio" name="criteres_client[{{ $critere }}]" value="{{ $note }}" aria-label="{{ $note }} sur 5" required>
                                            <label for="critere-client-{{ $reservation->id_reservation }}-{{ $index }}-{{ $note }}" title="{{ $note }} sur 5" aria-hidden="true">★</label>
                                        @endfor
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    <div class="evaluation-commentaire evaluation-client-commentaire">
                        <label for="commentaire-client-{{ $reservation->id_reservation }}">Votre commentaire <span>(facultatif)</span></label>
                        <textarea id="commentaire-client-{{ $reservation->id_reservation }}" name="commentaire" maxlength="5000" rows="3" placeholder="Partagez votre expérience avec ce client…"></textarea>
                    </div>
                    <p class="evaluation-client-message" data-message role="status" aria-live="polite"></p>
                    <button class="btn evaluation-envoyer" type="submit">Envoyer l’évaluation</button>
                </form>
            </article>
        @empty
            <div class="evaluations-aucune">
                <h2>Tout est à jour</h2>
                <p>Aucune location terminée n’attend l’évaluation d’un client.</p>
            </div>
        @endforelse
    </section>
@endsection
