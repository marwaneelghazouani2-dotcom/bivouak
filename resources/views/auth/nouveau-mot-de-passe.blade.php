@extends('layouts.app')
@section('titre', $titre)

@section('contenu')
<h1>{{ $titre }}</h1>
<p>Choisissez un mot de passe d’au moins 8 caractères.</p>

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $erreur)
            <li>{{ $erreur }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('mot-de-passe-oublie.changer') }}">
    @csrf
    <div class="password-field">
        <input type="password" name="mot_de_passe" id="nouveau-mot-de-passe" placeholder="Nouveau mot de passe" autocomplete="new-password" required>
        <button type="button" class="password-toggle" data-password-toggle aria-controls="nouveau-mot-de-passe" aria-pressed="false" aria-label="Afficher le nouveau mot de passe" title="Afficher le nouveau mot de passe" data-label-show="Afficher le nouveau mot de passe" data-label-hide="Masquer le nouveau mot de passe">
            <svg class="password-toggle__eye" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" /><circle cx="12" cy="12" r="3" /></svg>
            <svg class="password-toggle__eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a14.8 14.8 0 0 1-3.1 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4.1-.8" /></svg>
        </button>
    </div>
    <div class="password-field">
        <input type="password" name="mot_de_passe_confirmation" id="confirmation-nouveau-mot-de-passe" placeholder="Confirmer le nouveau mot de passe" autocomplete="new-password" required>
        <button type="button" class="password-toggle" data-password-toggle aria-controls="confirmation-nouveau-mot-de-passe" aria-pressed="false" aria-label="Afficher la confirmation du mot de passe" title="Afficher la confirmation du mot de passe" data-label-show="Afficher la confirmation du mot de passe" data-label-hide="Masquer la confirmation du mot de passe">
            <svg class="password-toggle__eye" viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z" /><circle cx="12" cy="12" r="3" /></svg>
            <svg class="password-toggle__eye-off" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a14.8 14.8 0 0 1-3.1 3.8M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.7 10.7 0 0 0 4.1-.8" /></svg>
        </button>
    </div>
    <button type="submit">Enregistrer le nouveau mot de passe</button>
</form>

<p class="auth-secondary-link"><a href="{{ route('connexion') }}">Annuler et retourner à la connexion</a></p>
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
