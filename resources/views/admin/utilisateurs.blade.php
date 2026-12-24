{{-- Utilisateurs — CU19 · BF-52 · RG3 — Propriétaire : Lamiae --}}
@extends('layouts.app')

@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/admin.js') }}"></script>
@endpush

@section('contenu')
    <section class="admin-page utilisateurs-page" aria-labelledby="titre-utilisateurs">
        <div class="utilisateurs-entete">
            <div class="utilisateurs-entete__texte">
                <h1 id="titre-utilisateurs">{{ $titre }}</h1>
            </div>
            <div class="utilisateurs-recherche">
                <input id="recherche-utilisateurs" type="search" aria-label="Rechercher par surnom ou e-mail" autocomplete="off" placeholder="Rechercher un utilisateur…">
            </div>
        </div>

        <p id="admin-action-erreur" class="categorie-erreur" role="alert" aria-live="polite" hidden></p>

        <div class="tableau-responsive utilisateurs-tableau-carte">
            <table class="tableau-admin" id="table-utilisateurs">
                <thead>
                    <tr>
                        <th scope="col">Surnom</th>
                        <th scope="col">Type</th>
                        <th scope="col">Inscrit le</th>
                        <th scope="col">Email</th>
                        <th scope="col">Statut</th>
                        <th scope="col">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($utilisateurs as $utilisateur)
                        <tr data-utilisateur>
                            <td>{{ $utilisateur['surnom'] }}</td>
                            <td><span class="utilisateur-type utilisateur-type--{{ $utilisateur['type'] }}">{{ $utilisateur['type'] === 'client' ? 'Client' : 'Partenaire' }}</span></td>
                            <td>{{ \Illuminate\Support\Carbon::parse($utilisateur['date_inscription'])->format('d/m/Y') }}</td>
                            <td>{{ $utilisateur['email'] }}</td>
                            <td>
                                <span class="utilisateur-statut utilisateur-statut--{{ $utilisateur['statut_compte'] }}">
                                    <span aria-hidden="true"></span>
                                    {{ $utilisateur['statut_compte'] === 'bloque' ? 'Bloqué' : 'Actif' }}
                                </span>
                            </td>
                            <td>
                                @if ($utilisateur['statut_compte'] === 'bloque')
                                    <button
                                        class="btn btn-secondaire"
                                        type="button"
                                        data-admin-action
                                        data-endpoint="{{ route('api.admin.utilisateurs.reactiver', ['type' => $utilisateur['type'], 'id' => $utilisateur['id']], false) }}"
                                        data-motif="Réactivation administrative"
                                        data-confirm="Réactiver ce compte ?"
                                    >Réactiver</button>
                                @else
                                    <button
                                        class="btn btn-danger"
                                        type="button"
                                        data-admin-action
                                        data-endpoint="{{ route('api.admin.utilisateurs.bloquer', ['type' => $utilisateur['type'], 'id' => $utilisateur['id']], false) }}"
                                        data-motif="Blocage administratif"
                                        data-confirm="Bloquer ce compte ? Ses annonces seront masquées."
                                    >Bloquer</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="utilisateurs-vide" colspan="6">Aucun utilisateur enregistré.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
