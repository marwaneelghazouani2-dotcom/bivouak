// CU5 · messagerie en AJAX avec XMLHttpRequest (comme dans le cours) — Propriétaire : Marouane
// BASE_URL et CSRF_TOKEN viennent de ajax.js, chargé avant ce fichier par le gabarit.

const blocMessagerie = document.querySelector('.messagerie');

if (blocMessagerie) {
  const espace = blocMessagerie.dataset.espace;            // 'client' ou 'partenaire'
  const zoneMessages = document.getElementById('messages');
  const formulaire = document.getElementById('form-message');
  const champ = document.getElementById('message-contenu');
  const zoneErreur = document.getElementById('erreur-message');
  let conversationActive = null;

  // Envoie une requête AJAX et appelle traiter(statut, réponse JSON) quand la réponse est arrivée
  function requete(methode, url, donnees, traiter) {
    const xhr = new XMLHttpRequest();                       // 1. créer l'objet
    xhr.open(methode, BASE_URL + url, true);                // 2. ouvrir la requête, en asynchrone
    xhr.setRequestHeader('Accept', 'application/json');     //    on veut du JSON en réponse
    xhr.setRequestHeader('X-CSRF-TOKEN', CSRF_TOKEN);       //    jeton de sécurité exigé par Laravel
    if (donnees) {
      xhr.setRequestHeader('Content-Type', 'application/json');
    }
    xhr.onreadystatechange = function () {                  // 3. appelée à chaque changement d'état
      if (xhr.readyState === 4) {                           //    4 = la réponse est disponible
        let reponse = null;
        try { reponse = JSON.parse(xhr.responseText); } catch (e) { /* réponse non JSON */ }
        traiter(xhr.status, reponse);
      }
    };
    xhr.send(donnees ? JSON.stringify(donnees) : null);     // 4. envoyer
  }

  function urlMessages() {
    return 'api/' + espace + '/conversations/' + conversationActive + '/messages';
  }

  // Affiche les messages. textContent (et jamais innerHTML) : le texte n'est pas interprété → pas de XSS
  function afficherMessages(messages, moi) {
    zoneMessages.textContent = '';
    if (messages.length === 0) {
      const vide = document.createElement('p');
      vide.className = 'vide';
      vide.textContent = 'Aucun message. Écrivez le premier !';
      zoneMessages.appendChild(vide);
      return;
    }
    messages.forEach(function (m) {
      const bulle = document.createElement('div');
      bulle.className = 'message' + (m.expediteur_type === moi ? ' moi' : '');
      const texte = document.createElement('p');
      texte.textContent = m.contenu;
      const date = document.createElement('small');
      date.textContent = String(m.date_envoi).slice(0, 16);
      bulle.appendChild(texte);
      bulle.appendChild(date);
      zoneMessages.appendChild(bulle);
    });
    zoneMessages.scrollTop = zoneMessages.scrollHeight;    // descendre au dernier message
  }

  function chargerMessages() {
    requete('GET', urlMessages(), null, function (statut, reponse) {
      if (statut === 200) {
        afficherMessages(reponse.messages, reponse.moi);
      } else {
        zoneMessages.textContent = 'Impossible de charger les messages (erreur ' + statut + ').';
      }
    });
  }

  function ouvrirConversation(bouton) {
    document.querySelectorAll('.conversation').forEach(function (b) { b.classList.remove('active'); });
    bouton.classList.add('active');
    conversationActive = bouton.dataset.id;
    formulaire.hidden = false;
    zoneErreur.hidden = true;
    chargerMessages();
  }

  // Clic sur une conversation
  document.querySelectorAll('.conversation').forEach(function (bouton) {
    bouton.addEventListener('click', function () { ouvrirConversation(bouton); });
  });

  // Envoi d'un message sans recharger la page
  formulaire.addEventListener('submit', function (evenement) {
    evenement.preventDefault();
    zoneErreur.hidden = true;
    requete('POST', urlMessages(), { contenu: champ.value }, function (statut, reponse) {
      if (statut === 201) {
        champ.value = '';
        chargerMessages();
      } else if (statut === 429) {
        zoneErreur.textContent = 'Trop de messages envoyés. Patientez une minute.';
        zoneErreur.hidden = false;
      } else if (reponse && reponse.erreur) {
        zoneErreur.textContent = reponse.erreur;            // compte bloqué, annonce archivée, envoi suspendu
        zoneErreur.hidden = false;
      } else if (statut === 422 && reponse && reponse.errors) {
        zoneErreur.textContent = reponse.errors.contenu[0];  // RG15 : coordonnées, lien ou autre application
        zoneErreur.hidden = false;
      } else {
        zoneErreur.textContent = 'Envoi impossible (erreur ' + statut + ').';
        zoneErreur.hidden = false;
      }
    });
  });

  // Ouvrir directement une conversation (?conversation=3 dans l'URL), sinon la première
  const aOuvrir = document.querySelector('.conversation[data-id="' + blocMessagerie.dataset.ouvrir + '"]')
    || document.querySelector('.conversation');
  if (aOuvrir) ouvrirConversation(aOuvrir);

  // Nouveaux messages de l'autre personne : on recharge toutes les 5 secondes
  setInterval(function () {
    if (conversationActive && !document.hidden) chargerMessages();
  }, 5000);
}