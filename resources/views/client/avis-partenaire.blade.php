{{-- Avis publiés sur un partenaire — accès client connecté --}}
@extends('layouts.app')

@section('titre', 'Avis de ' . ($partenaire->surnom ?? $partenaire->nom_complet))

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@section('contenu')
    <section class="admin-page avis-partenaire-page" aria-labelledby="titre-avis-partenaire">
        <h1 id="titre-avis-partenaire">Avis sur {{ $partenaire->surnom ?? $partenaire->nom_complet }}</h1>
        <p class="avis-partenaire-introduction">Consultez les évaluations publiées par les clients après leur location.</p>

        <section class="avis-partenaire-resume" aria-label="Note moyenne du partenaire">
            @if ($noteMoyenne !== null)
                <strong>{{ number_format((float) $noteMoyenne, 2, ',', ' ') }}/5</strong>
                <span>Note moyenne · {{ $nombreAvis }} avis publié{{ $nombreAvis > 1 ? 's' : '' }}</span>
            @else
                <strong>Pas encore d’avis publiés</strong>
                <span>Il n’y a pas encore assez d’évaluations visibles pour donner une note à ce partenaire.</span>
            @endif
        </section>

        <div class="avis-partenaire-liste">
            @forelse ($avis as $evaluation)
                <article class="moderation-ligne avis-partenaire-ligne">
                    <div>
                        <h2>{{ $evaluation->note_partenaire }}/5</h2>
                        <p>{{ $evaluation->commentaire ?: 'Aucun commentaire écrit.' }}</p>

                        @if ($evaluation->criteres_partenaire)
                            <ul>
                                @foreach ($evaluation->criteres_partenaire as $critere => $note)
                                    <li>{{ $critere }} : {{ $note }}/5</li>
                                @endforeach
                            </ul>
                        @endif

                        <p class="avis-partenaire-meta">
                            Location : {{ $evaluation->reservation->annonce->titre ?? 'Annonce indisponible' }}
                            · Publié le {{ \Illuminate\Support\Carbon::parse($evaluation->date_publication ?? $evaluation->date_evaluation)->format('d/m/Y') }}
                        </p>
                    </div>
                </article>
            @empty
                <p class="avis-partenaire-vide">Aucun avis publié pour ce partenaire pour le moment.</p>
            @endforelse
        </div>

        {{ $avis->links() }}
    </section>
@endsection
