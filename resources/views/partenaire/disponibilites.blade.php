{{-- Gestion des disponibilités — BF-30 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partenaire.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/partenaire-disponibilites.js') }}" defer></script>
@endpush

@section('contenu')
    <div class="page-partenaire">
        <h1>{{ $titre }}</h1>

        @if ($annonces->isEmpty())
            <p>Vous n'avez pas encore d'annonce.</p>
        @else
            <div class="liste-annonces">
                @foreach ($annonces as $annonce)
                    <article class="carte" data-disponibilite-card>
                        <h2>{{ $annonce->titre }}</h2>

                        <h3>Bloquer une période</h3>

                        <form
                            data-blocage-form
                            data-url="{{ route('api.partenaire.disponibilites') }}"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="id_annonce"
                                value="{{ $annonce->id_annonce }}"
                            >

                            <label>
                                Date de début
                                <input
                                    type="date"
                                    name="date_debut"
                                    required
                                >
                            </label>

                            <label>
                                Date de fin
                                <input
                                    type="date"
                                    name="date_fin"
                                    required
                                >
                            </label>

                            <label>
                                Motif (facultatif)
                                <input
                                    type="text"
                                    name="motif"
                                    maxlength="255"
                                >
                            </label>

                            <button type="submit">
                                Bloquer ces dates
                            </button>
                        </form>

                        <p
                            data-disponibilite-message
                            role="status"
                            aria-live="polite"
                        ></p>

                        <h3>Périodes bloquées</h3>

                        @if ($annonce->periodesIndisponibles->isEmpty())
                            <p>Aucune période bloquée.</p>
                        @else
                            <ul>
                                @foreach ($annonce->periodesIndisponibles as $periode)
                                    <li data-periode-item>
                                        Du {{ $periode->date_debut->format('d/m/Y') }}
                                        au {{ $periode->date_fin->format('d/m/Y') }}

                                        @if ($periode->motif)
                                            — {{ $periode->motif }}
                                        @endif

                                        <button
                                            type="button"
                                            data-liberer-periode
                                            data-id-periode="{{ $periode->id_periode }}"
                                        >
                                            Libérer
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
