@extends('layouts.app')
@section('titre', $titre)

@section('contenu')
<h1>{{ $titre }}</h1>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $erreur)
            <li>{{ $erreur }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('inscription.enregistrer') }}">
    @csrf
    <fieldset class="type-compte-choix" aria-label="Choisissez votre profil">
        <label class="type-compte-option">
            <input type="radio" name="type" value="client" @checked($type === 'client') required>
            <span class="type-compte-option__icone" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="8" r="3.5" />
                    <path d="M4.5 20a7.5 7.5 0 0 1 15 0" />
                </svg>
            </span>
            <span class="type-compte-option__contenu">
                <strong>Client</strong>
            </span>
        </label>
        <label class="type-compte-option">
            <input type="radio" name="type" value="partenaire" @checked($type === 'partenaire') required>
            <span class="type-compte-option__icone" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <path d="M3 19 12 4l9 15M8.5 19 12 13l3.5 6M3 19h18" />
                </svg>
            </span>
            <span class="type-compte-option__contenu">
                <strong>Partenaire</strong>
            </span>
        </label>
    </fieldset>
    <input type="text" name="surnom" value="{{ old('surnom') }}" placeholder="Surnom" required>
    <input type="text" name="nom_complet" value="{{ old('nom_complet') }}" placeholder="Nom complet" required>
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    <input type="text" name="telephone" value="{{ old('telephone') }}" placeholder="Téléphone">
    <input type="text" name="adresse" value="{{ old('adresse') }}" placeholder="Adresse">
    <div class="password-field">
        <input type="password" name="mot_de_passe" id="mot-de-passe-inscription" placeholder="Mot de passe (8 caractères min.)" required>
        <button
            type="button"
            class="password-toggle"
            data-password-toggle
            aria-controls="mot-de-passe-inscription"
            aria-pressed="false"
            aria-label="Afficher le mot de passe"
            title="Afficher le mot de passe"
            data-label-show="Afficher le mot de passe"
            data-label-hide="Masquer le mot de passe"
        >
            <svg class="password-toggle__eye" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" />
                <circle cx="12" cy="12" r="3" />
            </svg>
            <svg class="password-toggle__eye-off" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a14.8 14.8 0 0 1-3.1 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4.1-.8" />
            </svg>
        </button>
    </div>
    <div class="password-field">
        <input type="password" name="mot_de_passe_confirmation" id="confirmation-mot-de-passe-inscription" placeholder="Confirmer le mot de passe" required>
        <button
            type="button"
            class="password-toggle"
            data-password-toggle
            aria-controls="confirmation-mot-de-passe-inscription"
            aria-pressed="false"
            aria-label="Afficher la confirmation du mot de passe"
            title="Afficher la confirmation du mot de passe"
            data-label-show="Afficher la confirmation du mot de passe"
            data-label-hide="Masquer la confirmation du mot de passe"
        >
            <svg class="password-toggle__eye" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" />
                <circle cx="12" cy="12" r="3" />
            </svg>
            <svg class="password-toggle__eye-off" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a14.8 14.8 0 0 1-3.1 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4.1-.8" />
            </svg>
        </button>
    </div>
    <button type="submit">Créer mon compte</button>
</form>

<p class="auth-secondary-link">Vous avez déjà un compte ? <a href="{{ route('connexion') }}">Se connecter</a></p>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-password-toggle]').forEach((bouton) => {
            const champ = document.getElementById(bouton.getAttribute('aria-controls'));

            bouton.addEventListener('click', () => {
                const afficher = champ.type === 'password';
                champ.type = afficher ? 'text' : 'password';
                bouton.setAttribute('aria-pressed', String(afficher));
                const libelle = afficher ? bouton.dataset.labelHide : bouton.dataset.labelShow;
                bouton.setAttribute('aria-label', libelle);
                bouton.title = libelle;
            });
        });
    </script>
@endpush
