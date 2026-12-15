{{-- Mes réservations — CU4 · BF-14 · RG14 — Propriétaire : Ilyass --}}
@extends('layouts.app')
@section('titre', $titre)

@section('contenu')
<h1>{{ $titre }}</h1>

{{-- On réserve depuis la fiche d'une annonce (calendrier des disponibilités) --}}
<p>Pour réserver, choisissez un objet puis vos dates sur sa fiche.
   <a class="btn" href="{{ route('recherche') }}">Trouver du matériel</a></p>
<p id="resultat" role="status"></p>


<h2>Mes réservations</h2>
@forelse ($reservations as $r)
    @php($debut = \Carbon\Carbon::parse($r->date_debut)->format('d/m/Y'))
    @php($fin = \Carbon\Carbon::parse($r->date_fin)->format('d/m/Y'))
    <article>
        <h3>{{ $r->annonce->titre ?? 'Annonce #' . $r->id_annonce }}</h3>
        <p><span class="statut statut--{{ \Illuminate\Support\Str::slug($r->statut) }}">{{ $r->libelleStatut() }}</span> Du {{ $debut }} au {{ $fin }} · {{ $r->nbJours() }} jour(s) · {{ $r->montantTotal() }} MAD</p>
        @switch ($r->statut)
            @case ('En attente')
                <p>En attente de la confirmation du partenaire, au plus tard le {{ $r->limiteReponse()->format('d/m à H\hi') }}.
                   Sans réponse, la demande sera annulée automatiquement.</p>
                @break
            @case ('Confirmee')
                <p>Confirmée : la location commence le {{ $debut }}.</p>
                @break
            @case ('En cours')
                <p>Location en cours, jusqu'au {{ $fin }}.</p>
                @break
            @case ('Terminee')
                <p>Location terminée.</p>
                @break
            @case ('Refusee')
                <p>Le partenaire n'a pas pu accepter cette demande.</p>
                @break
            @case ('Annulee')
                <p>Vous avez annulé cette réservation.</p>
                @break
        @endswitch
        @if ($r->peutEtreAnnulee())
            <button type="button" class="btn-annuler" data-id="{{ $r->id_reservation }}">Annuler</button>
        @endif
    </article>
@empty
    <p>Vous n'avez aucune réservation.</p>
@endforelse
@endsection

@push('scripts')
<script>
// Annulation d'une réservation (AJAX) — la page reste affichée, seul le statut change
const sortie = document.getElementById('resultat');

function afficherErreur(err) {
  if (err.status === 401) { window.location = BASE_URL + 'connexion'; return; }
  const d = err.data || {};
  const messages = d.errors ? Object.values(d.errors).flat() : [d.message || 'Erreur inattendue.'];
  sortie.textContent = messages.join(' ');
}

document.querySelectorAll('.btn-annuler').forEach(btn => {
  btn.addEventListener('click', () => {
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
});
</script>
@endpush
