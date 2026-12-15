// CU5 · messagerie en AJAX avec XMLHttpRequest (comme dans le cours) — Propriétaire : Marouane
// BASE_URL et CSRF_TOKEN viennent de ajax.js, chargé avant ce fichier par le gabarit.

const blocMessagerie = document.querySelector('.messagerie');

if (blocMessagerie) {
  const espace = blocMessagerie.dataset.espace;            // 'client' ou 'partenaire'
  const zoneMessages = document.getElementById('messages');
  const formulaire = document.getElementById('form-message');
  const champ = document.getElementById('message-contenu');
  const zoneErreur = document.getElementById('erreur-message');
  const boutonEnvoyer = document.getElementById('bouton-envoyer');
  const compteur = document.getElementById('compteur');
  const enteteAvec = document.getElementById('fil-avec');
  const enteteTitre = document.getElementById('fil-titre');
  const lienAnnonce = document.getElementById('fil-lien');
  const boutonSignaler = document.getElementById('bouton-signaler');
  const formulaireReclamation = document.getElementById('form-reclamation');
  const reclamationMotif = document.getElementById('reclamation-motif');
  const reclamationDescription = document.getElementById('reclamation-description');
  const reclamationAnnuler = document.getElementById('reclamation-annuler');
  const reclamationMessage = document.getElementById('reclamation-message');
  let conversationActive = null;
  let dernierNumero = 0;                                    // pour ne redessiner que s'il y a du nouveau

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

  // « 2026-12-09 14:07:00 » -> { jour: '2026-12-09', heure: '14:07' }
  function decouperDate(texte) {
    const valeur = String(texte).replace('T', ' ');
    return { jour: valeur.slice(0, 10), heure: valeur.slice(11, 16) };
  }

  // Libellé d'un jour : « Aujourd'hui », « Hier » ou « 09/12/2026 »
  function libelleJour(jour) {
    const aujourdHui = new Date();
    const hier = new Date(Date.now() - 86400000);
    const format = function (d) {
      return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
    };
    if (jour === format(aujourdHui)) return "Aujourd'hui";
    if (jour === format(hier)) return 'Hier';
    return jour.slice(8, 10) + '/' + jour.slice(5, 7) + '/' + jour.slice(0, 4);
  }

  // Affiche les messages. textContent (et jamais innerHTML) : le texte n'est pas interprété → pas de XSS
  function afficherMessages(messages, moi) {
    const numero = messages.length ? messages[messages.length - 1].num_message : 0;
    if (numero === dernierNumero && zoneMessages.dataset.charge === '1') return;   // rien de nouveau
    dernierNumero = numero;
    zoneMessages.dataset.charge = '1';

    zoneMessages.textContent = '';
    if (messages.length === 0) {
      const vide = document.createElement('p');
      vide.className = 'vide';
      vide.textContent = 'Aucun message. Écrivez le premier !';
      zoneMessages.appendChild(vide);
      return;
    }

    let jourPrecedent = '';
    messages.forEach(function (m) {
      const date = decouperDate(m.date_envoi);
      if (date.jour !== jourPrecedent) {                    // nouveau jour : un séparateur
        const separateur = document.createElement('p');
        separateur.className = 'separateur-jour';
        separateur.textContent = libelleJour(date.jour);
        zoneMessages.appendChild(separateur);
        jourPrecedent = date.jour;
      }
      const bulle = document.createElement('div');
      bulle.className = 'message' + (m.expediteur_type === moi ? ' moi' : '');
      const texte = document.createElement('p');
      texte.textContent = m.contenu;
      const heure = document.createElement('small');
      heure.textContent = date.heure;
      bulle.appendChild(texte);
      bulle.appendChild(heure);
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
    const badge = bouton.querySelector('.badge-non-lus');
    if (badge) badge.remove();                              // les messages vont être marqués comme lus

    conversationActive = bouton.dataset.id;
    dernierNumero = 0;
    zoneMessages.dataset.charge = '0';
    enteteAvec.textContent = bouton.dataset.avec;
    enteteTitre.textContent = bouton.dataset.titre;
    lienAnnonce.href = bouton.dataset.lien;
    lienAnnonce.hidden = false;
    boutonSignaler.hidden = false;
    formulaireReclamation.hidden = true;
    reclamationMessage.hidden = true;

    formulaire.hidden = false;
    zoneErreur.hidden = true;
    chargerMessages();
    champ.focus();
  }

  // Clic sur une conversation
  document.querySelectorAll('.conversation').forEach(function (bouton) {
    bouton.addEventListener('click', function () { ouvrirConversation(bouton); });
  });

  boutonSignaler?.addEventListener('click', function () {
    if (!conversationActive) return;
    formulaireReclamation.hidden = false;
    reclamationMotif.focus();
  });

  reclamationAnnuler?.addEventListener('click', function () {
    formulaireReclamation.hidden = true;
  });

  formulaireReclamation?.addEventListener('submit', function (evenement) {
    evenement.preventDefault();
    if (!conversationActive) return;
    requete('POST', 'api/' + espace + '/conversations/' + conversationActive + '/reclamations', {
      motif: reclamationMotif.value,
      description: reclamationDescription.value
    }, function (statut, reponse) {
      if (statut === 201) {
        reclamationMessage.textContent = reponse.message;
        reclamationMessage.hidden = false;
        formulaireReclamation.reset();
        formulaireReclamation.hidden = true;
      } else if (statut === 422 && reponse && reponse.errors) {
        reclamationMessage.textContent = Object.values(reponse.errors).flat().join(' ');
        reclamationMessage.hidden = false;
      } else {
        reclamationMessage.textContent = reponse?.message || 'Impossible d’envoyer la réclamation.';
        reclamationMessage.hidden = false;
      }
    });
  });

  // Compteur de caractères
  champ.addEventListener('input', function () {
    compteur.textContent = champ.value.length;
  });

  // Entrée = envoyer, Maj + Entrée = aller à la ligne
  champ.addEventListener('keydown', function (evenement) {
    if (evenement.key === 'Enter' && !evenement.shiftKey) {
      evenement.preventDefault();
      formulaire.requestSubmit();
    }
  });

  function afficherErreur(texte) {
    zoneErreur.textContent = texte;
    zoneErreur.hidden = false;
  }

  // Envoi d'un message sans recharger la page
  formulaire.addEventListener('submit', function (evenement) {
    evenement.preventDefault();
    if (champ.value.trim() === '' || boutonEnvoyer.disabled) return;
    zoneErreur.hidden = true;
    boutonEnvoyer.disabled = true;                          // un seul envoi à la fois
    boutonEnvoyer.textContent = 'Envoi…';

    requete('POST', urlMessages(), { contenu: champ.value }, function (statut, reponse) {
      boutonEnvoyer.disabled = false;
      boutonEnvoyer.textContent = 'Envoyer';
      if (statut === 201) {
        champ.value = '';
        compteur.textContent = '0';
        chargerMessages();
      } else if (statut === 429) {
        afficherErreur('Trop de messages envoyés. Patientez une minute.');
      } else if (reponse && reponse.erreur) {
        afficherErreur(reponse.erreur);                     // compte bloqué, annonce archivée, envoi suspendu
      } else if (statut === 422 && reponse && reponse.errors) {
        afficherErreur(reponse.errors.contenu[0]);          // RG15 : coordonnées, lien ou autre application
      } else {
        afficherErreur('Envoi impossible (erreur ' + statut + ').');
      }
    });
  });

  // Ouvrir directement une conversation (?conversation=3 dans l'URL), sinon la première
  const aOuvrir = document.querySelector('.conversation[data-id="' + blocMessagerie.dataset.ouvrir + '"]')
    || document.querySelector('.conversation');
  if (aOuvrir) ouvrirConversation(aOuvrir);

  // Nouveaux messages de l'autre personne : on vérifie toutes les 5 secondes
  setInterval(function () {
    if (conversationActive && !document.hidden) chargerMessages();
  }, 5000);
}