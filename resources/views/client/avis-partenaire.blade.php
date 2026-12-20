{{-- Avis publiés sur un partenaire — accès client connecté --}}
@extends('layouts.app')

@section('titre', 'Avis de ' . ($partenaire->surnom ?? $partenaire->nom_complet))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@section('contenu')
    <section class="client-page client-page--avis" aria-labelledby="titre-avis-partenaire">
        <header class="client-page-entete">
            <h1 id="titre-avis-partenaire">Avis sur {{ $partenaire->surnom ?? $partenaire->nom_complet }}</h1>
            <p>Les retours des clients après leur location avec ce partenaire.</p>
        </header>

        <section class="avis-partenaire-resume" aria-label="Note moyenne du partenaire">
            @if ($noteMoyenne !== null)
                <span class="avis-partenaire-resume__etoile" aria-hidden="true">★</span>
                <div>
                    <strong>{{ number_format((float) $noteMoyenne, 2, ',', ' ') }}<small>/5</small></strong>
                    <span>Note moyenne basée sur {{ $nombreAvis }} avis publié{{ $nombreAvis > 1 ? 's' : '' }}</span>
                </div>
            @else
                <span class="avis-partenaire-resume__etoile" aria-hidden="true">★</span>
                <div>
                    <strong>Pas encore d’avis</strong>
                    <span>Les évaluations apparaîtront ici après leur publication.</span>
                </div>
            @endif
        </section>

        <div class="avis-partenaire-liste">
            @forelse ($avis as $evaluation)
                <article class="avis-partenaire-ligne">
                    <header class="avis-partenaire-ligne__entete">
                        <span class="avis-partenaire-ligne__badge" aria-label="Note {{ $evaluation->note_partenaire }} sur 5">
                            <span aria-hidden="true">★</span> {{ $evaluation->note_partenaire }}/5
                        </span>
                        <span class="avis-partenaire-ligne__annonce">{{ $evaluation->reservation->annonce->titre ?? 'Annonce indisponible' }}</span>
                    </header>
                    <p class="avis-partenaire-ligne__commentaire">{{ $evaluation->commentaire ?: 'Aucun commentaire écrit.' }}</p>
                    @if ($evaluation->criteres_partenaire)
                        <ul class="avis-partenaire-criteres">
                                @foreach ($evaluation->criteres_partenaire as $critere => $note)
                                    <li><span>{{ $critere }}</span><strong>{{ $note }}/5</strong></li>
                                @endforeach
                        </ul>
                    @endif
                    <p class="avis-partenaire-meta">
                        <span aria-hidden="true">✓</span>
                        Avis publié le {{ \Illuminate\Support\Carbon::parse($evaluation->date_publication ?? $evaluation->date_evaluation)->format('d/m/Y') }}
                    </p>
                    @if ((int) $evaluation->reservation?->id_client !== (int) auth('client')->id())
                        @include('partials.signaler-avis-form', [
                            'action' => route('client.avis-client.signaler', ['id' => $evaluation->id_eval_client]),
                        ])
                    @endif
                </article>
            @empty
                <div class="client-etat-vide avis-partenaire-vide">
                    <span class="client-etat-vide__icone" aria-hidden="true">★</span>
                    <h2>Aucun avis pour le moment</h2>
                    <p>Les avis publiés par les clients apparaîtront ici.</p>
                </div>
            @endforelse
        </div>

        {{ $avis->links() }}
    </section>
@endsection
