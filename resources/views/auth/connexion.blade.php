@extends('layouts.app')
@section('titre', $titre)

@section('contenu')
<h1>{{ $titre }}</h1>

@if (session('succes'))
    <p>{{ session('succes') }}</p>
@endif

@if ($errors->any())
    <ul>
        @foreach ($errors->all() as $erreur)
            <li>{{ $erreur }}</li>
        @endforeach
    </ul>
@endif

<form method="POST" action="{{ route('connexion.verifier') }}">
    @csrf
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
    <input type="password" name="mot_de_passe" id="mot-de-passe" placeholder="Mot de passe" required>
    <button type="button" id="afficher-mdp" aria-pressed="false">Afficher</button>
    <button type="submit">Se connecter</button>
</form>
@endsection

@push('scripts')
<script>
  // Afficher / masquer le mot de passe
  const champMdp = document.getElementById('mot-de-passe');
  const boutonMdp = document.getElementById('afficher-mdp');

  boutonMdp.addEventListener('click', function () {
    const masque = champMdp.type === 'password';
    champMdp.type = masque ? 'text' : 'password';
    boutonMdp.textContent = masque ? 'Masquer' : 'Afficher';
    boutonMdp.setAttribute('aria-pressed', masque ? 'true' : 'false');
  });
</script>
@endpush