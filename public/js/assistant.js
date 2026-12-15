// Assistant Bivouak en AJAX avec XMLHttpRequest (comme dans le cours) — Propriétaire : Ilyass
// BASE_URL et CSRF_TOKEN viennent de ajax.js, chargé avant ce fichier par le gabarit.

const blocAssistant = document.querySelector('.assistant');

if (blocAssistant) {
  const fil = document.getElementById('assistant-fil');
  const zoneChoix = document.getElementById('assistant-choix');
  const formulaire = document.getElementById('assistant-form');
  const champ = document.getElementById('assistant-champ');

  // Envoie une requête AJAX et appelle traiter(statut, réponse JSON) quand la réponse est arrivée
  function requete(methode, url, donnees, traiter) {
    const xhr = new XMLHttpRequest();
    xhr.open(methode, BASE_URL + url, true);
    xhr.setRequestHeader('Accept', 'application/json');
    xhr.setRequestHeader('X-CSRF-TOKEN', CSRF_TOKEN);
    if (donnees) {
      xhr.setRequestHeader('Content-Type', 'application/json');
    }
    xhr.onreadystatechange = function () {
      if (xhr.readyState === 4) {
        let reponse = null;
        try { reponse = JSON.parse(xhr.responseText); } catch (e) { /* réponse non JSON */ }
        traiter(xhr.status, reponse);
      }
    };
    xhr.send(donnees ? JSON.stringify(donnees) : null);
  }

  // Ajoute une bulle au fil. textContent (jamais innerHTML) : pas de XSS
  function bulle(texte, auteur) {
    const p = document.createElement('p');
    p.className = 'bulle ' + auteur;
    p.textContent = texte;
    fil.appendChild(p);
    fil.scrollTop = fil.scrollHeight;
  }

  // Les réponses proposées sous forme de boutons
  function afficherChoix(choix) {
    zoneChoix.textContent = '';
    choix.forEach(function (texte) {
      const bouton = document.createElement('button');
      bouton.type = 'button';
      bouton.className = 'choix';
      bouton.textContent = texte;
      bouton.addEventListener('click', function () { envoyer(texte); });
      zoneChoix.appendChild(bouton);
    });
  }

  // Conclusion : on cherche les annonces avec la recherche existante (/api/annonces)
  function afficherAnnonces(filtres) {
    requete('GET', 'api/annonces?' + new URLSearchParams(filtres).toString(), null, function (statut, reponse) {
      if (statut !== 200 || !reponse || reponse.annonces.length === 0) {
        bulle("Aucune annonce ne correspond pour l'instant. Essayez d'autres dates ou une autre ville.", 'bot');
        return;
      }
      reponse.annonces.slice(0, 3).forEach(function (annonce) {
        const lien = document.createElement('a');
        lien.className = 'bulle bot annonce';
        lien.href = BASE_URL + 'annonces/' + annonce.id_annonce;
        lien.textContent = annonce.titre + ' — ' + annonce.ville + ' — ' + annonce.prix_jour + ' MAD / jour';
        fil.appendChild(lien);
      });
      fil.scrollTop = fil.scrollHeight;
    });
  }

  function envoyer(texte) {
    if (texte.trim() === '') return;
    bulle(texte, 'client');
    zoneChoix.textContent = '';
    requete('POST', 'api/assistant', { message: texte }, function (statut, reponse) {
      if (statut === 200) {
        bulle(reponse.message, 'bot');
        if (reponse.termine) {
          afficherAnnonces(reponse.filtres);
          afficherChoix(['Recommencer']);
        } else {
          afficherChoix(reponse.choix);
        }
      } else if (statut === 429) {
        bulle('Trop de messages. Patientez une minute.', 'bot');
      } else if (statut === 422) {
        bulle('Votre message est vide ou trop long (300 caractères au maximum).', 'bot');
      } else {
        bulle('Une erreur est survenue (' + statut + ').', 'bot');
      }
    });
  }

  formulaire.addEventListener('submit', function (evenement) {
    evenement.preventDefault();
    envoyer(champ.value);
    champ.value = '';
  });

  // Les choix de la première question viennent de la page (data-choix)
  afficherChoix(JSON.parse(blocAssistant.dataset.choix || '[]'));
}
