{{-- Avis publiés sur les annonces du partenaire --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@section('contenu')
    <section class="client-page avis-partenaire-page" aria-labelledby="titre-avis-recus">
        <header class="client-page-entete">
            <h1 id="titre-avis-recus">{{ $titre }}</h1>
            <p>Consultez les avis publiés par les clients après leur location.</p>
        </header>

        <div class="avis-partenaire-liste">
            @forelse ($avis as $evaluation)
                <article class="avis-partenaire-ligne">
                    <header class="avis-partenaire-ligne__entete">
                        <span class="avis-partenaire-ligne__badge" aria-label="Note {{ $evaluation->note_partenaire }} sur 5">
                            <span aria-hidden="true">★</span> {{ $evaluation->note_partenaire }}/5
                        </span>
                        <span class="avis-partenaire-ligne__annonce">{{ $evaluation->reservation?->annonce?->titre ?? 'Annonce indisponible' }}</span>
                    </header>
                    <p class="avis-partenaire-ligne__commentaire">{{ $evaluation->commentaire ?: 'Aucun commentaire écrit.' }}</p>
                    <p class="avis-partenaire-meta">
                        Avis publié le {{ \Illuminate\Support\Carbon::parse($evaluation->date_publication ?? $evaluation->date_evaluation)->format('d/m/Y') }}
                    </p>
                    @include('partials.signaler-avis-form', [
                        'action' => route('partenaire.avis.signaler', ['id' => $evaluation->id_eval_client]),
                    ])
                </article>
            @empty
                <div class="client-etat-vide avis-partenaire-vide">
                    <span class="client-etat-vide__icone" aria-hidden="true">★</span>
                    <h2>Aucun avis publié</h2>
                    <p>Les avis des clients apparaîtront ici après leur publication.</p>
                </div>
            @endforelse
        </div>

        {{ $avis->links() }}
    </section>
@endsection
