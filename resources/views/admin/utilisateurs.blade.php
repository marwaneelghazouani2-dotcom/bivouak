{{-- Utilisateurs — CU19 · BF-52 · RG3 — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin.js') }}"></script>
@endpush

@section('contenu')
    <section class="admin-page" aria-labelledby="titre-utilisateurs">
        <div class="admin-page__header">
            <div>
                <p class="admin-page__eyebrow">Administration · CU19</p>
                <h1 id="titre-utilisateurs">{{ $titre }}</h1>
            </div>
        </div>
        <p id="utilisateur-erreur" class="alerte alerte-erreur" hidden></p>

        <div class="compte-groupes">
            @foreach (['Clients' => $clients, 'Partenaires' => $partenaires] as $titreGroupe => $comptes)
                <section class="compte-groupe">
                    <h2>{{ $titreGroupe }}</h2>
                    <div class="compte-liste">
                        @forelse ($comptes as $compte)
                            @php $type = strtolower(rtrim($titreGroupe, 's')); @endphp
                            <article class="compte-ligne" data-type="{{ $type }}" data-id="{{ $compte->getKey() }}">
                                <div>
                                    <strong>{{ $compte->nom_complet }}</strong>
                                    <span>{{ $compte->email }}</span>
                                </div>
                                <span class="statut-compte statut-{{ $compte->statut_compte }}">{{ $compte->statut_compte }}</span>
                                @if ($compte->statut_compte === 'actif')
                                    <button class="btn btn-danger bouton-bloquer-compte" type="button">Bloquer</button>
                                @else
                                    <button class="btn bouton-reactiver-compte" type="button">Réactiver</button>
                                @endif
                            </article>
                        @empty
                            <p>Aucun compte.</p>
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>
    </section>
@endsection
