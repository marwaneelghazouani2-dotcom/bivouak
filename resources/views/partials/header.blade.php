{{-- En-tête — Propriétaire : Lina --}}
{{-- Route::has : le lien ne s'affiche que si la page existe déjà sur cette branche --}}
{{-- Visiteur non connecté : liens directement dans la barre sur ordinateur (menu latéral gardé sur téléphone) --}}
@php($visiteur = ! auth('client')->check() && ! auth('partenaire')->check() && ! auth('admin')->check())
<header class="site-header {{ $visiteur ? 'site-header--visiteur' : '' }}">
    <div class="container header-inner">
        <div class="header-brand">
            <button type="button" class="menu-toggle" id="menu-toggle"
                    aria-label="Ouvrir le menu" aria-controls="navigation-principale" aria-expanded="false">
                <span class="menu-toggle__icon" aria-hidden="true"><span></span><span></span><span></span></span>
            </button>
            <a class="logo" href="{{ route('accueil') }}">Bivouak</a>
        </div>
        <nav class="nav" id="navigation-principale" aria-label="Navigation principale" hidden>
            <a href="{{ route('recherche') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><circle cx="10.8" cy="10.8" r="6.3" stroke="currentColor" stroke-width="1.8"/><path d="m15.4 15.4 4.1 4.1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Explorer</a>
            <a href="{{ route('assistant') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.8"/><path d="M9.8 9.2a2.3 2.3 0 1 1 3.8 1.7c-1 .9-1.6 1.2-1.6 2.6M12 16.8h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Aide</a>
            @auth('client')
                <hr class="nav-separator">
                <a href="{{ route('client.tableau-bord') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="m3.5 10 8.5-7 8.5 7M5.5 9v11h13V9M9.5 20v-6h5v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Mon espace</a>
                @if (Route::has('client.profil'))
                    <a href="{{ route('client.profil') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8"/><path d="M4.8 20a7.2 7.2 0 0 1 14.4 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Mon profil</a>
                @endif
                <a href="{{ route('client.reservations') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><rect x="4" y="5.5" width="16" height="15" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 3.5v4M16 3.5v4M4 10h16m-11 4h2m3 0h2m-7 3h2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Mes réservations</a>
                @if (Route::has('client.evaluations.index'))
                    <a href="{{ route('client.evaluations.index') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></span>Avis à donner</a>
                @endif
                @if (Route::has('client.factures'))
                    <a href="{{ route('client.factures') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M6 3.5h8l4 4V20a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4.5a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M14 3.8v4h4M8 12h8m-8 3.5h8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Mes factures</a>
                @endif
                <a href="{{ route('client.messages') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M4 5.5h16v12H9l-5 3v-15Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M8 10h8m-8 3.5h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Messages</a>
            @endauth
            @auth('partenaire')
                <hr class="nav-separator">
                <a href="{{ route('partenaire.tableau-bord') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="m3.5 10 8.5-7 8.5 7M5.5 9v11h13V9M9.5 20v-6h5v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Mon espace</a>
                <a href="{{ route('partenaire.profil') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8"/><path d="M4.8 20a7.2 7.2 0 0 1 14.4 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Mon profil</a>
                <a href="{{ route('partenaire.annonces') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 8h3v3H8zm5 0h3m-3 3h3M8 14h3m-3 3h3m2-3h3m-3 3h3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Mes annonces</a>
                <a href="{{ route('partenaire.annonces.creer') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.8"/><path d="M12 8v8m-4-4h8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Déposer une annonce</a>
                <a href="{{ route('partenaire.disponibilites') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><rect x="4" y="5.5" width="16" height="15" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 3.5v4M16 3.5v4M4 10h16m-11 4h2m3 0h2m-7 3h2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Disponibilités</a>
                <a href="{{ route('partenaire.demandes') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M4 8h15m0 0-3-3m3 3-3 3M20 16H5m0 0 3-3m-3 3 3 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Demandes de réservation</a>
                @if (Route::has('partenaire.evaluations.index'))
                    <a href="{{ route('partenaire.evaluations.index') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></span>Évaluer les clients</a>
                @endif
                @if (Route::has('partenaire.avis.index'))
                    <a href="{{ route('partenaire.avis.index') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M4 5.5h16v12H9l-5 3v-15Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m12 8 1.2 2.4 2.7.4-2 1.9.5 2.7-2.4-1.3-2.4 1.3.5-2.7-2-1.9 2.7-.4L12 8Z" stroke="currentColor" stroke-width="1.3" stroke-linejoin="round"/></svg></span>Avis reçus</a>
                @endif
                <a href="{{ route('partenaire.messages') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M4 5.5h16v12H9l-5 3v-15Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M8 10h8m-8 3.5h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Messages</a>
            @endauth
            @auth('admin')
                <hr class="nav-separator">
                <a href="{{ route('admin.tableau-bord') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M12 3.5v2m0 13v2m8.5-8.5h-2m-13 0h-2m14.5-6-1.4 1.4m-9.2 9.2L6 18m12 0-1.4-1.4M7.4 7.4 6 6m6 2.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Administration</a>
                <a href="{{ route('admin.categories') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><rect x="4" y="4" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="4" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.8"/><rect x="4" y="14" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.8"/><rect x="14" y="14" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.8"/></svg></span>Catégories</a>
                <a href="{{ route('admin.utilisateurs') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0m2-15.5a3 3 0 0 1 0 6m1 3a5 5 0 0 1 3 4.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Utilisateurs</a>
                @if (Route::has('admin.reservations'))
                    <a href="{{ route('admin.reservations') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><rect x="4" y="5.5" width="16" height="15" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M8 3.5v4M16 3.5v4M4 10h16m-11 4h2m3 0h2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Réservations</a>
                @endif
                @if (Route::has('admin.premium'))
                    <a href="{{ route('admin.premium') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="m12 3 2.2 5.1 5.5.5-4.2 3.6 1.3 5.4-4.8-2.9-4.8 2.9 1.3-5.4-4.2-3.6 5.5-.5L12 3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg></span>Annonces Premium</a>
                @endif
                <a href="{{ route('admin.reclamations') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M12 3.5a8.5 8.5 0 0 0-4.8 15.5L6 21l4-1.1A8.5 8.5 0 1 0 12 3.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M12 8v4m0 3h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Réclamations</a>
                <a href="{{ route('admin.moderation') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="m12 3 7 3v5c0 4.5-2.8 7.7-7 10-4.2-2.3-7-5.5-7-10V6l7-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Modération</a>
            @endauth
            @if (! $visiteur)
                <hr class="nav-separator">
                <form method="POST" action="{{ route('deconnexion') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondaire"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5m5-4 4-4-4-4m4 4H9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Déconnexion</button>
                </form>
            @else
                <hr class="nav-separator">
                <a href="{{ route('inscription') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><circle cx="9" cy="8" r="3" stroke="currentColor" stroke-width="1.8"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0m4-10v7m-3.5-3.5h7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></span>Créer un compte</a>
                <a class="btn" href="{{ route('connexion') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="M14 4h5a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-5m-5-4 4-4-4-4m4 4H3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Se connecter</a>
            @endif
        </nav>
        <div class="header-actions">
            @if (auth('client')->check() || auth('partenaire')->check())
                {{-- Contenu relu en AJAX toutes les 2 secondes : voir js/app.js --}}
                <div class="cloche-live" data-cloche-live>
                    @include(auth('client')->check() ? 'partials.cloche-notifications' : 'partials.cloche-partenaire')
                </div>
            @endif
        </div>
    </div>
</header>
<div class="nav-backdrop" id="nav-backdrop" aria-hidden="true" hidden></div>
