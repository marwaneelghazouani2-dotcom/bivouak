{{-- Gestion des disponibilités — BF-30 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/partenaire.css') }}?v={{ filemtime(public_path('css/partenaire.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/partenaire-disponibilites.js') }}" defer></script>
@endpush

@section('contenu')
    <div class="page-partenaire page-partenaire--disponibilites">
        <header class="disponibilites-entete">
            <h1>{{ $titre }}</h1>
            <p>Choisissez l’objet concerné avant de bloquer ses dates de disponibilité.</p>
        </header>

        @if ($annonces->isEmpty())
            <div class="disponibilites-vide">
                <h2>Aucun objet à gérer</h2>
                <p>Déposez d’abord une annonce pour pouvoir gérer ses disponibilités.</p>
                <a class="btn" href="{{ route('partenaire.annonces.creer') }}">Déposer une annonce</a>
            </div>
        @else
            <div class="liste-annonces">
                @foreach ($annonces as $annonce)
                    <article class="carte disponibilite-carte" data-disponibilite-card>
                        <header class="disponibilite-carte__entete">
                            @if ($annonce->photos->isNotEmpty())
                                <img class="disponibilite-carte__photo"
                                    src="{{ asset('storage/' . $annonce->photos->first()->url) }}"
                                    alt="{{ $annonce->titre }}"
                                    loading="lazy"
                                    decoding="async">
                            @else
                                <div class="disponibilite-carte__photo disponibilite-carte__photo--vide" role="img" aria-label="Aucune photo disponible pour {{ $annonce->titre }}">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="m3 17 5.5-6 3.5 4 3-3 6 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="8.5" cy="7.5" r="1.5" stroke="currentColor" stroke-width="1.7"/>
                                        <rect x="2.5" y="3.5" width="19" height="17" rx="2.5" stroke="currentColor" stroke-width="1.7"/>
                                    </svg>
                                    <span>Photo indisponible</span>
                                </div>
                            @endif
                            <div class="disponibilite-carte__identite">
                                <span class="disponibilite-carte__repere">Objet concerné</span>
                                <h2>{{ $annonce->titre }}</h2>
                                <p>{{ $annonce->ville }} · {{ number_format((float) $annonce->prix_jour, 2, ',', ' ') }} MAD/jour</p>
                                <span class="statut statut--{{ \Illuminate\Support\Str::slug($annonce->statut) }}">{{ $annonce->libelleStatut() }}</span>
                            </div>
                        </header>

                        <section class="disponibilite-section">
                            <h3>Bloquer des dates</h3>
                            <p>Indiquez la période pendant laquelle cet objet ne peut pas être réservé.</p>

                            <form class="disponibilite-form"
                                data-blocage-form
                                data-url="{{ route('api.partenaire.disponibilites') }}"
                            >
                                @csrf
                                <input type="hidden" name="id_annonce" value="{{ $annonce->id_annonce }}">

                                <label>
                                    Date de début
                                    <input type="date" name="date_debut" required>
                                </label>

                                <label>
                                    Date de fin
                                    <input type="date" name="date_fin" required>
                                </label>

                                <label>
                                    Motif (facultatif)
                                    <input type="text" name="motif" maxlength="255" placeholder="Ex. Entretien du matériel">
                                </label>

                                <button class="disponibilite-blocage-submit" type="submit">Bloquer ces dates</button>
                            </form>
                        </section>

                        <p
                            class="disponibilite-message"
                            data-disponibilite-message
                            role="status"
                            aria-live="polite"
                        ></p>

                        <section class="disponibilite-periodes">
                            <div class="disponibilite-periodes__entete">
                                <h3>Périodes bloquées</h3>
                                <span>{{ $annonce->periodesIndisponibles->count() }}</span>
                            </div>

                            @if ($annonce->periodesIndisponibles->isEmpty())
                                <p class="disponibilite-periodes__vide">Aucune période bloquée pour cet objet.</p>
                            @else
                                <ul class="disponibilite-periodes__liste">
                                    @foreach ($annonce->periodesIndisponibles as $periode)
                                        <li data-periode-item>
                                            <div>
                                                <strong>Du {{ $periode->date_debut->format('d/m/Y') }} au {{ $periode->date_fin->format('d/m/Y') }}</strong>
                                                @if ($periode->motif)
                                                    <span>{{ $periode->motif }}</span>
                                                @endif
                                            </div>
                                            <button
                                                type="button"
                                                class="disponibilite-liberer"
                                                data-liberer-periode
                                                data-id-periode="{{ $periode->id_periode }}"
                                            >
                                                Libérer ces dates
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </section>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
