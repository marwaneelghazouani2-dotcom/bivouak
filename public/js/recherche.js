// CU1 · filtres et liste des résultats en AJAX — Propriétaire : Lina

const form = document.getElementById('form-recherche');
const zone = document.getElementById('resultats');
const message = document.getElementById('message-recherche');
const btnPrecedente = document.getElementById('page-precedente');
const btnSuivante = document.getElementById('page-suivante');
const pageInfo = document.getElementById('page-info');

let pageCourante = 1;
let deniere = 1;

function chercher() {
  const params = new URLSearchParams(new FormData(form));
  // Retirer les champs vides pour garder une URL propre
  [...params.keys()].forEach(k => { if (params.get(k) === '') params.delete(k); });
  params.set('page', pageCourante);

  api('GET', 'api/annonces?' + params.toString())
    .then(data => {
      derniere = data.derniere_page;
      afficher(data);
    })
    .catch(err => {
      vider(zone);
      majPagination(1, 1);
      if (err.status === 422 && err.data && err.data.errors) {
        const premiere = Object.values(err.data.errors)[0][0];
        message.textContent = premiere;
      } else {
        message.textContent = 'Une erreur est survenue, réessayez.';
      }
    });
}

function vider(element) {
  while (element.firstChild) element.removeChild(element.firstChild);
}

function afficher(data) {
  vider(zone);

  if (data.annonces.length === 0) {
    message.textContent = "Aucune annonce ne correspond. Essayez d'élargir la recherche (autres dates, ville ou prix).";
  } else {
    message.textContent = data.total + (data.total > 1 ? ' annonces trouvées' : ' annonce trouvée');
  }

  data.annonces.forEach(a => zone.appendChild(creerCarte(a)));
  window.dispatchEvent(new CustomEvent('bivouak:annonces', {
    detail: data.points || []
  }));
  majPagination(data.page, data.derniere_page);
}

function creerCarte(a) {
  const carte = document.createElement('article');
  carte.className = 'carte-annonce';

  // Photo (ou espace réservé si l'annonce n'a pas de photo principale)
  if (a.photo) {
    const img = document.createElement('img');
    // Les photos sont rangées dans storage/app/public : le navigateur les trouve sous /storage/…
    const chemin = a.photo.replace(/^\//, '');
    img.src = a.photo.startsWith('http') ? a.photo
      : BASE_URL + (chemin.startsWith('storage/') ? '' : 'storage/') + chemin;
    img.alt = a.titre;
    carte.appendChild(img);
  } else {
    const vide = document.createElement('div');
    vide.className = 'photo-vide';
    vide.textContent = 'Pas de photo';
    carte.appendChild(vide);
  }

  const corps = document.createElement('div');
  corps.className = 'carte-corps';

  const titre = document.createElement('h3');
  const lien = document.createElement('a');
  lien.href = BASE_URL + 'annonces/' + encodeURIComponent(a.id_annonce);
  lien.textContent = a.titre;
  titre.appendChild(lien);
  corps.appendChild(titre);

  const ville = document.createElement('p');
  ville.className = 'carte-ville';
  ville.textContent = a.ville;
  corps.appendChild(ville);

  const prix = document.createElement('p');
  prix.className = 'carte-prix';
  prix.textContent = a.prix_jour + ' MAD / jour';
  corps.appendChild(prix);

  const proprio = document.createElement('p');
  proprio.className = 'carte-proprio';
  proprio.textContent = 'Proposé par ' + a.proprietaire;
  corps.appendChild(proprio);

  const note = document.createElement('p');
  note.className = 'carte-note';
  if (a.note_moyenne !== null) {
    const moyenne = Number(a.note_moyenne);
    const nbAvis = Number(a.nb_avis);
    note.textContent = 'Note de l’objet : ' + moyenne.toFixed(2).replace('.', ',') + '/5 · '
      + nbAvis + ' avis';
  } else {
    note.textContent = 'Pas encore d’avis sur l’objet';
  }
  corps.appendChild(note);

  const noteProprietaire = document.createElement('p');
  noteProprietaire.className = 'carte-note';
  if (a.note_proprietaire !== null) {
    const moyenne = Number(a.note_proprietaire);
    const nbAvis = Number(a.nb_avis_proprietaire);
    noteProprietaire.textContent = 'Note du propriétaire : '
      + moyenne.toFixed(2).replace('.', ',') + '/5 · ' + nbAvis + ' avis';
  } else {
    noteProprietaire.textContent = 'Pas encore d’avis sur le propriétaire';
  }
  corps.appendChild(noteProprietaire);

  carte.appendChild(corps);
  return carte;
}

function majPagination(page, derniere) {
  pageInfo.textContent = 'Page ' + page + ' sur ' + derniere;
  btnPrecedente.disabled = page <= 1;
  btnSuivante.disabled = page >= derniere;
}

form.addEventListener('submit', e => {
  e.preventDefault();
  pageCourante = 1;
  chercher();
});

btnPrecedente.addEventListener('click', () => { if (pageCourante > 1) { pageCourante--; chercher(); } });
btnSuivante.addEventListener('click', () => { pageCourante++; chercher(); });

// Filtres reçus dans l'adresse (ex. barre de recherche de l'accueil : /recherche?ville=Imlil)
new URLSearchParams(window.location.search).forEach((valeur, nom) => {
  if (form.elements[nom]) form.elements[nom].value = valeur;
});

chercher(); // affichage initial : toutes les annonces, ou celles des filtres reçus