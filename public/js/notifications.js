// CU7 · activer ou couper les notifications en AJAX avec XMLHttpRequest (comme dans le cours) — Propriétaire : Marouane
// BASE_URL et CSRF_TOKEN viennent de ajax.js, chargé avant ce fichier par le gabarit.

const caseNotifications = document.getElementById('notifications-actives');

if (caseNotifications) {
  const zoneMessage = document.getElementById('notif-message');

  // Envoie une requête AJAX et appelle traiter(statut, réponse JSON) quand la réponse est arrivée
  function requete(methode, url, donnees, traiter) {
    const xhr = new XMLHttpRequest();
    xhr.open(methode, BASE_URL + url, true);
    xhr.setRequestHeader('Accept', 'application/json');
    xhr.setRequestHeader('X-CSRF-TOKEN', CSRF_TOKEN);
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.onreadystatechange = function () {
      if (xhr.readyState === 4) {
        let reponse = null;
        try { reponse = JSON.parse(xhr.responseText); } catch (e) { /* réponse non JSON */ }
        traiter(xhr.status, reponse);
      }
    };
    xhr.send(JSON.stringify(donnees));
  }

  caseNotifications.addEventListener('change', function () {
    const actives = caseNotifications.checked;
    caseNotifications.disabled = true;                      // pas de double clic pendant l'envoi

    requete('POST', 'api/client/notifications', { actives: actives }, function (statut, reponse) {
      caseNotifications.disabled = false;
      if (statut === 200) {
        zoneMessage.textContent = reponse.message;          // textContent : pas de XSS
        zoneMessage.className = 'notif-message';
      } else {
        caseNotifications.checked = !actives;               // échec : on remet l'ancien état
        zoneMessage.textContent = "Le réglage n'a pas pu être enregistré (erreur " + statut + ').';
        zoneMessage.className = 'notif-message notif-erreur';
      }
      zoneMessage.hidden = false;
    });
  });
}