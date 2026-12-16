{{-- En-tête — Propriétaire : Lina --}}
<header class="site-header">
    <div class="container header-inner">
        <a class="logo" href="{{ route('accueil') }}">Bivouak</a>
        <nav class="nav" aria-label="Navigation principale">
            <a href="{{ route('recherche') }}">Explorer</a>
            <a href="{{ route('assistant') }}">Aide</a>
            @auth('client')
                <a href="{{ route('client.reservations') }}">Mes réservations</a>
                <a href="{{ route('client.messages') }}">Messages</a>
            @endauth
            @auth('partenaire')
                <a href="{{ route('partenaire.tableau-bord') }}">Mon espace</a>
                <a href="{{ route('partenaire.annonces') }}">Mes annonces</a>
                <a href="{{ route('partenaire.annonces.creer') }}">Déposer une annonce</a>
                <a href="{{ route('partenaire.demandes') }}">Demandes de réservation</a>
                <a href="{{ route('partenaire.messages') }}">Messages</a>
            @endauth
            @auth('admin')
                <a href="{{ route('admin.tableau-bord') }}">Administration</a>
            @endauth
            @if (auth('client')->check() || auth('partenaire')->check() || auth('admin')->check())
                <form method="POST" action="{{ route('deconnexion') }}">
                    @csrf
                    <button type="submit" class="btn btn-secondaire">Déconnexion</button>
                </form>
            @else
                <a href="{{ route('inscription') }}">Créer un compte</a>
                <a class="btn" href="{{ route('connexion') }}">Se connecter</a>
            @endif
        </nav>
    </div>
</header>
