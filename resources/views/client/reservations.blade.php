@extends('layouts.app')
@section('titre', $titre)

@section('contenu')
<h1>{{ $titre }}</h1>

<h2>Nouvelle réservation</h2>
<form id="form-resa">
    <select name="id_annonce" required>
        @foreach ($annonces as $a)
            <option value="{{ $a->id_annonce }}"
                    data-debut="{{ $a->date_debut_dispo }}"
                    data-fin="{{ $a->date_fin_dispo }}"
                    data-livraison="{{ $a->livraison_possible ? 1 : 0 }}">
                {{ $a->titre }} · {{ $a->prix_jour }} MAD/jour
            </option>
        @endforeach
    </select>
    <p id="dispo"></p>
    <label>Du <input type="date" name="date_debut" required></label>
    <label>au <input type="date" name="date_fin" required></label>
    <label><input type="checkbox" name="avec_livraison"> Avec livraison</label>
    <button type="submit">Réserver</button>
</form>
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
        @if (in_array($r->statut, ['En attente', 'Confirmee'], true))
            <button type="button" class="btn-annuler" data-id="{{ $r->id_reservation }}">Annuler</button>
        @endif
    </article>
@empty
    <p>Vous n'avez aucune réservation.</p>
@endforelse
@endsection

@push('scripts')
<script>
const form = document.getElementById('form-resa');
const sortie = document.getElementById('resultat');
const dispo = document.getElementById('dispo');

function lireFormulaire() {
  return {
    id_annonce: Number(form.id_annonce.value),
    date_debut: form.date_debut.value,
    date_fin: form.date_fin.value,
    avec_livraison: form.avec_livraison.checked,
  };
}

function afficherErreur(err) {
  if (err.status === 401) { window.location = BASE_URL + 'connexion'; return; }
  const d = err.data || {};
  const messages = d.errors ? Object.values(d.errors).flat() : [d.message || 'Erreur inattendue.'];
  sortie.textContent = messages.join(' ');
}

function majLimites() {
  const opt = form.id_annonce.selectedOptions[0];
  if (!opt) return;
  const aujourdhui = new Date().toISOString().slice(0, 10);
  const min = opt.dataset.debut > aujourdhui ? opt.dataset.debut : aujourdhui;
  form.date_debut.min = min;
  form.date_debut.max = opt.dataset.fin;
  form.date_fin.min = form.date_debut.value || min;
  form.date_fin.max = opt.dataset.fin;
  form.avec_livraison.disabled = opt.dataset.livraison !== '1';
  if (form.avec_livraison.disabled) form.avec_livraison.checked = false;
  dispo.textContent = 'Disponible du ' + opt.dataset.debut + ' au ' + opt.dataset.fin;
}

function majMontant() {
  const d = lireFormulaire();
  if (!d.date_debut || !d.date_fin) { sortie.textContent = ''; return; }
  api('POST', 'api/client/reservations/montant', d)
    .then(r => {
      const jours = Math.round((new Date(d.date_debut) - new Date(new Date().toISOString().slice(0, 10))) / 86400000);
      const delai = jours <= 0 ? 'Début de la location aujourd\'hui.' : 'Début de la location dans ' + jours + ' jour(s).';
      sortie.textContent = r.nb_jours + ' jour(s) × ' + r.prix_jour + ' MAD + livraison ' +
        r.frais_livraison + ' MAD = ' + r.montant_total + ' MAD. ' + delai +
        ' Votre demande sera envoyée au partenaire pour confirmation.';
    })
    .catch(afficherErreur);
}

form.id_annonce.addEventListener('change', () => { majLimites(); majMontant(); });
form.date_debut.addEventListener('change', () => { majLimites(); majMontant(); });
form.date_fin.addEventListener('change', majMontant);
form.avec_livraison.addEventListener('change', majMontant);

form.addEventListener('submit', (e) => {
  e.preventDefault();
  const bouton = form.querySelector('button[type="submit"]');
  bouton.disabled = true;                 // un seul envoi, même si on clique plusieurs fois
  api('POST', 'api/client/reservations', lireFormulaire())
    .then(() => window.location.reload())
    .catch(err => { bouton.disabled = false; afficherErreur(err); });
});

document.querySelectorAll('.btn-annuler').forEach(btn => {
  btn.addEventListener('click', () => {
    if (!confirm('Annuler cette réservation ?')) return;
    btn.disabled = true;
    api('POST', 'api/client/reservations/' + btn.dataset.id + '/annuler')
      .then(() => {
        btn.closest('article').querySelector('p').textContent += ' → annulée';
        btn.remove();
      })
      .catch(err => { btn.disabled = false; afficherErreur(err); });
  });
});

majLimites();
</script>
@endpush