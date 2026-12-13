// CU4 · fiche d'une annonce : calendrier des disponibilités, choix des dates, livraison,
// calcul du montant (RG11) et demande de réservation — Propriétaire : Ilyass
// Utilise api() de ajax.js (XMLHttpRequest + JSON) et textContent (jamais innerHTML) contre le XSS.

(function () {
  const fiche = document.querySelector('.fiche-annonce');
  if (!fiche) return;

  const idAnnonce = Number(fiche.dataset.annonceId);
  const zoneCalendrier = document.getElementById('calendrier');
  const messageDispo = document.getElementById('message-disponibilites');
  const form = document.getElementById('form-fiche-resa');          // absent si le visiteur n'est pas client
  const zoneMontant = document.getElementById('fiche-montant');
  const messageResa = document.getElementById('fiche-resa-message');

  const aujourdHui = new Date().toISOString().slice(0, 10);
  let joursLibres = new Set();

  // ---------- Petits outils de dates (format AAAA-MM-JJ) ----------
  function texteDate(d) {
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
  }
  function formatFr(texte) {
    return texte.slice(8, 10) + '/' + texte.slice(5, 7) + '/' + texte.slice(0, 4);
  }

  // ---------- Calendrier ----------
  function dessinerCalendrier(donnees) {
    joursLibres = new Set(donnees.dates_disponibles);
    zoneCalendrier.textContent = '';

    // Deux mois à partir d'aujourd'hui (ou du début de la disponibilité s'il est plus tard)
    const depart = new Date((donnees.date_debut_dispo > aujourdHui ? donnees.date_debut_dispo : aujourdHui) + 'T00:00:00');
    for (let m = 0; m < 2; m++) {
      const premier = new Date(depart.getFullYear(), depart.getMonth() + m, 1);
      zoneCalendrier.appendChild(dessinerMois(premier, donnees));
    }

    if (joursLibres.size === 0) {
      messageDispo.textContent = "Cet objet n'a plus de dates libres pour le moment.";
    }
  }

  function dessinerMois(premier, donnees) {
    const bloc = document.createElement('div');
    bloc.className = 'calendrier-mois';

    const titre = document.createElement('h3');
    titre.textContent = premier.toLocaleDateString('fr-FR', { month: 'long', year: 'numeric' });
    bloc.appendChild(titre);

    const grille = document.createElement('div');
    grille.className = 'calendrier-jours';
    ['L', 'M', 'M', 'J', 'V', 'S', 'D'].forEach(function (lettre) {
      const e = document.createElement('span');
      e.className = 'entete';
      e.textContent = lettre;
      grille.appendChild(e);
    });

    // Cases vides avant le 1er du mois (la semaine commence le lundi)
    const decalage = (premier.getDay() + 6) % 7;
    for (let i = 0; i < decalage; i++) grille.appendChild(document.createElement('span'));

    const nbJours = new Date(premier.getFullYear(), premier.getMonth() + 1, 0).getDate();
    for (let j = 1; j <= nbJours; j++) {
      const jour = texteDate(new Date(premier.getFullYear(), premier.getMonth(), j));
      const dansPeriode = jour >= donnees.date_debut_dispo && jour <= donnees.date_fin_dispo && jour >= aujourdHui;
      let caseJour;

      if (dansPeriode && joursLibres.has(jour) && form) {
        caseJour = document.createElement('button');   // un client peut cliquer pour choisir ses dates
        caseJour.type = 'button';
        caseJour.addEventListener('click', function () { choisirJour(jour); });
      } else {
        caseJour = document.createElement('span');
      }
      caseJour.textContent = j;
      caseJour.dataset.jour = jour;
      caseJour.className = !dansPeriode ? 'hors' : (joursLibres.has(jour) ? 'libre' : 'pris');
      caseJour.title = formatFr(jour);
      grille.appendChild(caseJour);
    }

    bloc.appendChild(grille);
    return bloc;
  }

  // Un clic choisit la date de début, le clic suivant la date de fin
  function choisirJour(jour) {
    const debut = form.date_debut.value;
    if (!debut || form.date_fin.value || jour < debut) {
      form.date_debut.value = jour;
      form.date_fin.value = '';
    } else {
      form.date_fin.value = jour;
    }
    marquerSelection();
    majMontant();
  }

  function marquerSelection() {
    const debut = form.date_debut.value;
    const fin = form.date_fin.value || debut;
    zoneCalendrier.querySelectorAll('[data-jour]').forEach(function (c) {
      c.classList.toggle('choisi', Boolean(debut) && c.dataset.jour >= debut && c.dataset.jour <= fin);
    });
  }

  api('GET', fiche.dataset.disponibilitesUrl)
    .then(dessinerCalendrier)
    .catch(function () { messageDispo.textContent = 'Impossible de charger les disponibilités.'; });

  if (!form) return;   // visiteur, partenaire ou admin : pas de formulaire de réservation

  // ---------- Montant (RG11) ----------
  form.date_debut.min = fiche.dataset.dateDebut > aujourdHui ? fiche.dataset.dateDebut : aujourdHui;
  form.date_debut.max = fiche.dataset.dateFin;
  form.date_fin.min = form.date_debut.min;
  form.date_fin.max = fiche.dataset.dateFin;

  function lireFormulaire() {
    return {
      id_annonce: idAnnonce,
      date_debut: form.date_debut.value,
      date_fin: form.date_fin.value,
      avec_livraison: form.avec_livraison ? form.avec_livraison.checked : false,
    };
  }

  function ligne(libelle, valeur, classe) {
    const div = document.createElement('div');
    if (classe) div.className = classe;
    const a = document.createElement('span');
    a.textContent = libelle;
    const b = document.createElement('span');
    b.textContent = valeur;
    div.appendChild(a);
    div.appendChild(b);
    return div;
  }

  function afficherErreur(err) {
    if (err.status === 401) { window.location = BASE_URL + 'connexion'; return; }
    const d = err.data || {};
    const messages = d.errors ? Object.values(d.errors).flat() : [d.message || 'Erreur inattendue.'];
    messageResa.textContent = messages.join(' ');
    messageResa.classList.add('erreur');
  }

  function majMontant() {
    const d = lireFormulaire();
    messageResa.textContent = '';
    messageResa.classList.remove('erreur');
    if (!d.date_debut || !d.date_fin) { zoneMontant.hidden = true; return; }

    api('POST', 'api/client/reservations/montant', d)
      .then(function (r) {
        zoneMontant.textContent = '';
        zoneMontant.appendChild(ligne(r.prix_jour + ' MAD × ' + r.nb_jours + ' jour(s)', (r.nb_jours * r.prix_jour).toFixed(2) + ' MAD'));
        if (r.frais_livraison > 0) zoneMontant.appendChild(ligne('Livraison', Number(r.frais_livraison).toFixed(2) + ' MAD'));
        zoneMontant.appendChild(ligne('Total', Number(r.montant_total).toFixed(2) + ' MAD', 'total'));
        zoneMontant.hidden = false;
      })
      .catch(function (err) { zoneMontant.hidden = true; afficherErreur(err); });
  }

  form.date_debut.addEventListener('change', function () {
    form.date_fin.min = form.date_debut.value || form.date_debut.min;
    marquerSelection();
    majMontant();
  });
  form.date_fin.addEventListener('change', function () { marquerSelection(); majMontant(); });
  if (form.avec_livraison) form.avec_livraison.addEventListener('change', majMontant);

  // ---------- Demande de réservation ----------
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    const bouton = form.querySelector('button[type="submit"]');
    bouton.disabled = true;                 // un seul envoi, même en cliquant plusieurs fois
    bouton.textContent = 'Envoi…';

    api('POST', 'api/client/reservations', lireFormulaire())
      .then(function () {
        messageResa.classList.remove('erreur');
        messageResa.textContent = 'Demande envoyée ! Le partenaire a 24 h pour répondre. ';
        const lien = document.createElement('a');
        lien.href = BASE_URL + 'client/reservations';
        lien.textContent = 'Voir mes réservations';
        messageResa.appendChild(lien);
        bouton.textContent = 'Demande envoyée';
        // Recharge le calendrier : les dates demandées sont maintenant prises
        api('GET', fiche.dataset.disponibilitesUrl).then(dessinerCalendrier);
      })
      .catch(function (err) {
        bouton.disabled = false;
        bouton.textContent = 'Demander à réserver';
        afficherErreur(err);
      });
  });
})();
