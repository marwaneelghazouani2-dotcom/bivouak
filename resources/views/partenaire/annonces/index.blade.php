{{-- Mes annonces — CU8, CU9 · BF-20 à BF-24, BF-31 · RG4 à RG6, RG13 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/partenaire.css') }}?v={{ filemtime(public_path('css/partenaire.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/partenaire-annonces.js') }}" defer></script>
@endpush

@section('contenu')
    <div class="page-partenaire">
        <h1>{{ $titre }}</h1>

        <div class="liste-annonces">
            @foreach ($annonces as $annonce)
                <article class="carte carte-annonce-partenaire" data-annonce-card>
                    <div class="annonce-resume">
                        @if ($annonce->photos->isNotEmpty())
                            <img
                                class="annonce-vignette"
                                src="{{ asset('storage/' . $annonce->photos->first()->url) }}"
                                alt="{{ $annonce->titre }}"
                            >
                        @else
                            <div class="annonce-vignette annonce-vignette--vide" aria-hidden="true">
                                Bivouak
                            </div>
                        @endif

                        <div class="annonce-resume-infos">
                            <h2 class="annonce-titre">{{ $annonce->titre }}</h2>

                            <p class="annonce-details">
                                {{ $annonce->ville }} · {{ number_format((float) $annonce->prix_jour, 2, ',', ' ') }} MAD/jour
                            </p>

                            <p class="annonce-statut">
                                <strong>Statut :</strong>
                                <span class="statut statut--{{ \Illuminate\Support\Str::slug($annonce->statut) }}" data-annonce-statut>{{ $annonce->libelleStatut() }}</span>
                            </p>
                        </div>
                    </div>

                    <div class="actions-annonce">
                        <a
                            class="annonce-action"
                            href="{{ route('partenaire.annonces.modifier', $annonce->id_annonce) }}"
                        >
                        Modifier
                        </a>

                        @if ($annonce->statut === 'Active')
                            <button
                                type="button"
                                class="annonce-action"
                                data-annonce-action="archiver"
                                data-url="{{ route('api.partenaire.annonces.archiver', $annonce->id_annonce) }}"
                            >
                                Archiver
                            </button>

                            <label class="annonce-premium">
                                <span>Durée Premium</span>
                                <select data-premium-duree>
                                    <option value="7">7 jours</option>
                                    <option value="15">15 jours</option>
                                    <option value="30">30 jours</option>
                                </select>
                            </label>

                            <button
                                type="button"
                                class="annonce-action"
                                data-annonce-action="premium"
                                data-url="{{ route('api.partenaire.premium', $annonce->id_annonce) }}"
                            >
                                Activer Premium
                            </button>
                        @elseif ($annonce->statut === 'Archivee')
                            <button
                                type="button"
                                class="annonce-action"
                                data-annonce-action="reactiver"
                                data-url="{{ route('api.partenaire.annonces.reactiver', $annonce->id_annonce) }}"
                            >
                                Réactiver
                            </button>
                        @endif
                    </div>

                    <p data-annonce-message role="status" aria-live="polite"></p>
                </article>
            @endforeach
        </div>
    </div>
@endsection
