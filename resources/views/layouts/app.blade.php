{{-- Gabarit commun — Propriétaire : Lina --}}
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ url('/') }}">
    <title>@yield('titre', 'Bivouak') · Bivouak</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    {{-- Thème commun : même apparence sur tout le site (Marouane) --}}
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ filemtime(public_path('css/theme.css')) }}">
    @stack('styles')
    {{-- Mode sombre, chargé en dernier ; appliqué avant l'affichage pour éviter un flash blanc (Marouane) --}}
    <link rel="stylesheet" href="{{ asset('css/theme-sombre.css') }}?v={{ filemtime(public_path('css/theme-sombre.css')) }}">
    <script>try { if (localStorage.getItem('bivouak-theme') === 'sombre') document.documentElement.dataset.theme = 'sombre'; } catch (e) {}</script>
</head>
<body class="@yield('body_class')">
    @include('partials.header')

    <main class="container main-content" id="contenu">
        {{-- La flèche de retour n'est pas utile sur les pages d'accueil des espaces. --}}
        @unless (request()->routeIs('accueil', 'client.tableau-bord', 'partenaire.tableau-bord', 'admin.tableau-bord', 'admin.conversations.afficher'))
            <a href="{{ route('accueil') }}" class="lien-retour" data-retour><span aria-hidden="true">←</span> Retour</a>
        @endunless
        @if (session('succes'))
            <p class="alerte alerte-succes">{{ session('succes') }}</p>
        @endif
        @yield('contenu')
    </main>

    @include('partials.footer')

    <script src="{{ asset('js/ajax.js') }}"></script>
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}"></script>
    <script src="{{ asset('js/theme.js') }}?v={{ filemtime(public_path('js/theme.js')) }}"></script>
    <script src="{{ asset('js/retour.js') }}"></script>
    @stack('scripts')
</body>
</html>
