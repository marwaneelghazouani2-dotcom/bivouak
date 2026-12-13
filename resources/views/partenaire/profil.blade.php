{{-- Mon profil et historique — BF-26 — Propriétaire : Lina --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@section('contenu')
    <div class="page-partenaire">
        <h1>{{ $titre }}</h1>

        <section class="carte">
            <h2>{{ $partenaire->nom_complet }}</h2>
            <p>{{ $partenaire->email }}</p>
            @if ($partenaire->telephone)
                <p>{{ $partenaire->telephone }}</p>
            @endif
            @if ($partenaire->adresse)
                <p>{{ $partenaire->adresse }}</p>
            @endif
        </section>

        <h2>Historique des locations</h2>
        @forelse ($historique as $reservation)
            <article class="carte">
                <strong>{{ $reservation->annonce->titre }}</strong>
                · du {{ \Carbon\Carbon::parse($reservation->date_debut)->format('d/m/Y') }} au {{ \Carbon\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}
                · <span class="statut statut--{{ \Illuminate\Support\Str::slug($reservation->statut) }}">{{ $reservation->libelleStatut() }}</span>
                @if ($reservation->client)
                    · Client : {{ $reservation->client->nom_complet }}
                @endif
            </article>
        @empty
            <p>Aucun historique de location.</p>
        @endforelse
    </div>
@endsection
