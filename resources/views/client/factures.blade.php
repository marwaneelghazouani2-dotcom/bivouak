{{-- Factures du client — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@section('contenu')
    <section class="client-page client-page--factures" aria-labelledby="titre-factures">
        <header class="client-page-entete">
            <h1 id="titre-factures">{{ $titre }}</h1>
            <p>Retrouvez et téléchargez les justificatifs de vos locations.</p>
        </header>

        <div class="factures-liste">
            @forelse ($factures as $facture)
                <article class="facture-ligne">
                    <span class="facture-icone" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M6 3.5h8l4 4V20a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                            <path d="M14 3.8v4h4M8 12h8m-8 3.5h8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div class="facture-infos">
                        <span class="facture-reference">FACTURE {{ $facture->numero }}</span>
                        <h2>{{ $facture->reservation->annonce->titre ?? 'Location' }}</h2>
                        <p>Émise le {{ \Carbon\Carbon::parse($facture->date_emission)->format('d/m/Y') }}</p>
                    </div>
                    <div class="facture-montant">
                        <span>Montant</span>
                        <strong>{{ number_format((float) $facture->montant, 2, ',', ' ') }} <small>MAD</small></strong>
                    </div>
                    <a class="btn facture-telecharger" href="{{ route('client.factures.telecharger', ['id' => $facture->id_facture]) }}">
                        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <path d="M12 3.5v11m0 0 4-4m-4 4-4-4M5 16v3.5A1.5 1.5 0 0 0 6.5 21h11a1.5 1.5 0 0 0 1.5-1.5V16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Télécharger
                    </a>
                </article>
            @empty
                <div class="client-etat-vide factures-vide">
                    <span class="client-etat-vide__icone" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path d="M6 3.5h8l4 4V20a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                            <path d="M14 3.8v4h4M8 12h8m-8 3.5h8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <h2>Vos factures apparaîtront ici</h2>
                    <p>Elles seront disponibles automatiquement après la fin de vos locations.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
