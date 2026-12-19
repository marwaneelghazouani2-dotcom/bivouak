{{-- En-tête — Propriétaire : Lina --}}
<header class="site-header">
    <div class="container header-inner">
        <div class="header-brand">
            <button type="button" class="menu-toggle" id="menu-toggle"
                    aria-label="Ouvrir le menu" aria-controls="navigation-principale" aria-expanded="false">
                <span class="menu-toggle__icon" aria-hidden="true"><span></span><span></span><span></span></span>
            </button>
            <a class="logo" href="{{ route('accueil') }}">Bivouak</a>
        </div>
        <div class="header-actions"></div>
        <nav class="nav" id="navigation-principale" aria-label="Navigation principale" hidden>
            <a href="{{ route('recherche') }}"><span class="nav-icone" aria-hidden="true">⌕</span>Explorer</a>
            <a href="{{ route('assistant') }}"><span class="nav-icone" aria-hidden="true">?</span>Aide</a>
            @auth('client')
                <hr class="nav-separator">
                <a href="{{ route('client.tableau-bord') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="m3.5 10 8.5-7 8.5 7M5.5 9v11h13V9M9.5 20v-6h5v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Mon espace</a>
                <a href="{{ route('client.reservations') }}"><span class="nav-icone" aria-hidden="true">▤</span>Mes réservations</a>
                <a href="{{ route('client.evaluations.index') }}"><span class="nav-icone" aria-hidden="true">★</span>Avis à donner</a>
                <a href="{{ route('client.factures') }}"><span class="nav-icone" aria-hidden="true">▧</span>Mes factures</a>
                <a href="{{ route('client.messages') }}"><span class="nav-icone" aria-hidden="true">▱</span>Messages</a>
            @endauth
            @auth('partenaire')
                <hr class="nav-separator">
                <a href="{{ route('partenaire.tableau-bord') }}"><span class="nav-icone" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" focusable="false"><path d="m3.5 10 8.5-7 8.5 7M5.5 9v11h13V9M9.5 20v-6h5v6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg></span>Mon espace</a>
                <a href="{{ route('partenaire.profil') }}"><span class="nav-icone" aria-hidden="true">♙</span>Mon profil</a>
                <a href="{{ route('partenaire.annonces') }}"><span class="nav-icone" aria-hidden="true">▦</span>Mes annonces</a>
                <a href="{{ route('partenaire.annonces.creer') }}"><span class="nav-icone" aria-hidden="true">＋</span>Déposer une annonce</a>
                <a href="{{ route('partenaire.disponibilites') }}"><span class="nav-icone" aria-hidden="true">▦</span>Disponibilités</a>
                <a href="{{ route('partenaire.demandes') }}"><span class="nav-icone" aria-hidden="true">↔</span>Demandes de réservation</a>
                <a href="{{ route('partenaire.evaluations.index') }}"><span class="nav-icone" aria-hidden="true">★</span>Évaluer les clients</a>
                <a href="{{ route('partenaire.messages') }}"><span class="nav-icone" aria-hidden="true">▱</span>Messages</a>
            @endauth
            @auth('admin')
                <hr class="nav-separator">
                <a href="{{ route('admin.tableau-bord') }}"><span class="nav-icone" aria-hidden="true">⚙</span>Administration</a>
                <a href="{{ route('admin.categories') }}"><span class="nav-icone" aria-hidden="true">▦</span>Catégories</a>
                <a href="{{ route('admin.utilisateurs') }}"><span class="nav-icone" aria-hidden="true">♙</span>Utilisateurs</a>
                <a href="{{ route('admin.reclamations') }}"><span class="nav-icone" aria-hidden="true">!</span>Réclamations</a>
                <a href="{{ route('admin.moderation') }}"><span class="nav-icone" aria-hidden="true">✓</span>Modération</a>
            @endauth
            @if (auth('client')->check() || auth('partenaire')->check() || auth('admin')->check())
                <hr class="nav-separator">
                <form method="POST" action="{{ route('deconnexion') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondaire"><span class="nav-icone" aria-hidden="true">↪</span>Déconnexion</button>
                </form>
            @else
                <hr class="nav-separator">
                <a href="{{ route('inscription') }}"><span class="nav-icone" aria-hidden="true">＋</span>Créer un compte</a>
                <a class="btn" href="{{ route('connexion') }}"><span class="nav-icone" aria-hidden="true">→</span>Se connecter</a>
            @endif
        </nav>
    </div>
</header>
<div class="nav-backdrop" id="nav-backdrop" aria-hidden="true" hidden></div>
