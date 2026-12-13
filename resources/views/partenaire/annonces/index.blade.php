{{-- Mes annonces — CU8, CU9 · BF-20 à BF-24, BF-31 · RG4 à RG6, RG13 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partenaire.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/partenaire-annonces.js') }}" defer></script>
@endpush

@section('contenu')
    <div class="page-partenaire">
        <h1>{{ $titre }}</h1>

        @foreach ($annonces as $annonce)
            <div class="carte" data-annonce-card>
                <strong>{{ $annonce->titre }}</strong><br>

                {{ $annonce->ville }} · {{ $annonce->prix_jour }} MAD/jour

                <p>
                    Statut :
                    <span class="statut statut--{{ \Illuminate\Support\Str::slug($annonce->statut) }}" data-annonce-statut>{{ $annonce->libelleStatut() }}</span>
                </p>

                <div class="actions">
                    <a href="{{ route('partenaire.annonces.modifier', $annonce->id_annonce) }}">
                        Modifier
                    </a>

                    @if ($annonce->statut === 'Active')
                        <button
                            type="button"
                            data-annonce-action="archiver"
                            data-url="{{ route('api.partenaire.annonces.archiver', $annonce->id_annonce) }}"
                        >
                            Archiver
                        </button>

                        <label>
                            Durée Premium :
                            <select data-premium-duree>
                                <option value="7">7 jours</option>
                                <option value="15">15 jours</option>
                                <option value="30">30 jours</option>
                            </select>
                        </label>

                        <button
                            type="button"
                            data-annonce-action="premium"
                            data-url="{{ route('api.partenaire.premium', $annonce->id_annonce) }}"
                        >
                            Activer Premium
                        </button>
                    @elseif ($annonce->statut === 'Archivee')
                        <button
                            type="button"
                            data-annonce-action="reactiver"
                            data-url="{{ route('api.partenaire.annonces.reactiver', $annonce->id_annonce) }}"
                        >
                            Réactiver
                        </button>
                    @endif
                </div>

                <p data-annonce-message role="status" aria-live="polite"></p>
            </div>
        @endforeach
    </div>
@endsection
