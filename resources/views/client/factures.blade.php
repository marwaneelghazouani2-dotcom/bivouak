{{-- Factures du client — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@section('contenu')
    <section class="admin-page page-factures" aria-labelledby="titre-factures">
        <h1 id="titre-factures">{{ $titre }}</h1>
        <p class="factures-introduction">Les factures PDF sont générées automatiquement après la fin d’une location.</p>

        <div class="factures-liste">
            @forelse ($factures as $facture)
                <article class="facture-ligne">
                    <div>
                        <h2>Facture {{ $facture->numero }}</h2>
                        <p>
                            {{ $facture->reservation->annonce->titre ?? 'Location' }}
                            · Émise le {{ \Carbon\Carbon::parse($facture->date_emission)->format('d/m/Y') }}
                            · {{ number_format((float) $facture->montant, 2, ',', ' ') }} MAD
                        </p>
                    </div>
                    <a class="btn" href="{{ route('client.factures.telecharger', ['id' => $facture->id_facture]) }}">
                        Télécharger le PDF
                    </a>
                </article>
            @empty
                <p class="factures-vide">Aucune facture n’est disponible pour le moment. Elle apparaîtra ici après sa génération automatique.</p>
            @endforelse
        </div>
    </section>
@endsection
