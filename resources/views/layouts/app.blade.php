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
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    {{-- Thème commun : même apparence sur tout le site (Marouane) --}}
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
    @stack('styles')
</head>
<body class="@yield('body_class')">
    @include('partials.header')

    <main class="container main-content" id="contenu">
        @if (session('succes'))
            <p class="alerte alerte-succes">{{ session('succes') }}</p>
        @endif
        @yield('contenu')
    </main>

    @include('partials.footer')

    <script src="{{ asset('js/ajax.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
