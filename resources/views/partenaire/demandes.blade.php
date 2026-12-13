{{-- Demandes de réservation — CU13 · BF-29 · RG14 — Propriétaire : Taha --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
    <link rel="stylesheet" href="{{ asset('css/partenaire.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/partenaire-demandes.js') }}" defer></script>
@endpush

@section('contenu')
    <div class="page-partenaire">
        <h1>{{ $titre }}</h1>

        @if (session('succes'))
            <p role="status">{{ session('succes') }}</p>
        @endif

        @if ($demandes->isEmpty())
            <p>Aucune demande de réservation en attente.</p>
        @else
            <div class="liste-demandes">
                @foreach ($demandes as $demande)
                    <article
                        class="carte-demande"
                        data-demande-card
                        data-demande-id="{{ $demande->id_reservation }}"
                    >
                        <h2>
                            Réservation n°{{ $demande->id_reservation }}
                        </h2>

                        <p>
                            <strong>Annonce :</strong>
                            {{ $demande->annonce->titre }}
                        </p>

                        <p>
                            <strong>Client :</strong>
                            {{ $demande->client->nom_complet }}
                            ({{ $demande->client->surnom }})
                        </p>

                        <p>
                            <strong>Période :</strong>
                            Du {{ \Carbon\Carbon::parse($demande->date_debut)->format('d/m/Y') }}
                            au {{ \Carbon\Carbon::parse($demande->date_fin)->format('d/m/Y') }}
                            ({{ $demande->nbJours() }} jour(s))
                        </p>

                        <p>
                            <strong>Prix par jour :</strong>
                            {{ number_format((float) $demande->prix_jour_applique, 2, ',', ' ') }} MAD
                        </p>

                        <p>
                            <strong>Livraison :</strong>
                            {{ $demande->avec_livraison ? 'Oui' : 'Non' }}
                        </p>

                        @if ($demande->avec_livraison)
                            <p>
                                <strong>Frais de livraison :</strong>
                                {{ number_format((float) $demande->frais_livraison, 2, ',', ' ') }} MAD
                            </p>
                        @endif

                        <p>
                            <strong>Montant total :</strong>
                            {{ number_format($demande->montantTotal(), 2, ',', ' ') }} MAD
                        </p>

                        <p>
                            <strong>Date de demande :</strong>
                            {{ \Carbon\Carbon::parse($demande->date_demande)->format('d/m/Y à H\hi') }}
                            @if ($demande->statut === 'En attente')
                                · <strong>à traiter avant le {{ $demande->limiteReponse()->format('d/m à H\hi') }}</strong>
                                (sinon la demande est refusée automatiquement)
                            @endif
                        </p>

                        <p>
                            <strong>Statut :</strong>
                            <span class="statut statut--{{ \Illuminate\Support\Str::slug($demande->statut) }}" data-demande-statut>{{ $demande->libelleStatut() }}</span>
                        </p>

                        <div class="actions-demande">
                            <button
                                type="button"
                                data-demande-action="accepter"
                                data-url="{{ route('api.partenaire.demandes.accepter', ['id' => $demande->id_reservation]) }}"
                            >
                                Accepter
                            </button>

                            <button
                                type="button"
                                data-demande-action="refuser"
                                data-url="{{ route('api.partenaire.demandes.refuser', ['id' => $demande->id_reservation]) }}"
                            >
                                Refuser
                            </button>
                        </div>

                        <p
                            data-demande-message
                            role="status"
                            aria-live="polite"
                        ></p>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
@endsection
