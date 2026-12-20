{{-- Mes réservations — CU4 · BF-14 · RG14 — Propriétaire : Ilyass --}}
@extends('layouts.app')
@section('titre', $titre)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/espaces.css') }}?v={{ filemtime(public_path('css/espaces.css')) }}">
@endpush

@section('contenu')
<header class="reservations-page-entete">
    <h1>{{ $titre }}</h1>
    <a class="btn" href="{{ route('recherche') }}">Trouver du matériel</a>
</header>

<p id="resultat" role="status"></p>

<div
    data-live-reservations
    data-url="{{ route('api.client.reservations.actualiser', [], false) }}"
    data-revision="{{ $revision }}"
>
    @include('client.partials.liste-reservations', ['reservations' => $reservations])
</div>
<p data-live-feedback role="status" aria-live="polite"></p>
@endsection

@push('scripts')
<script>
// Annulation d'une réservation (AJAX) — la page reste affichée, seul le statut change
const sortie = document.getElementById('resultat');
const listeReservations = document.querySelector('[data-live-reservations]');
const feedbackLive = document.querySelector('[data-live-feedback]');

function afficherErreur(err) {
  if (err.status === 401) { window.location = BASE_URL + 'connexion'; return; }
  const d = err.data || {};
  const messages = d.errors ? Object.values(d.errors).flat() : [d.message || 'Erreur inattendue.'];
  sortie.textContent = messages.join(' ');
}

document.addEventListener('click', event => {
  const btn = event.target.closest('.btn-annuler');
  if (!btn) return;
  if (!confirm('Annuler cette réservation ?')) return;

  btn.disabled = true;
  api('POST', 'api/client/reservations/' + btn.dataset.id + '/annuler')
    .then(() => {
      const badge = btn.closest('article').querySelector('.statut');
      if (badge) {
        badge.className = 'statut statut--annulee';
        badge.textContent = 'Annulée';
      }
      sortie.textContent = 'La réservation a été annulée.';
      btn.remove();
    })
    .catch(err => { btn.disabled = false; afficherErreur(err); });
});

let actualisationEnCours = false;

async function actualiserReservations() {
  if (actualisationEnCours || document.hidden) return;
  actualisationEnCours = true;

  try {
    const resultat = await api('GET', listeReservations.dataset.url);
    if (resultat.revision !== listeReservations.dataset.revision) {
      listeReservations.innerHTML = resultat.html;
      listeReservations.dataset.revision = resultat.revision;
    }
    feedbackLive.textContent = '';
  } catch (erreur) {
    if (erreur.status === 401) {
      window.location = BASE_URL + 'connexion';
      return;
    }
    feedbackLive.textContent = 'La mise à jour des réservations est temporairement indisponible.';
  } finally {
    actualisationEnCours = false;
  }
}

setInterval(actualiserReservations, 2000);
document.addEventListener('visibilitychange', () => {
  if (!document.hidden) actualiserReservations();
});
</script>
@endpush
