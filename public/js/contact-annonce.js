// CU5 · bouton « Contacter » de la fiche d'une annonce : ouvre (ou crée) la conversation avec le partenaire
// Propriétaire : Marouane

(function () {
  const bouton = document.querySelector('[data-contacter]');
  if (!bouton) return;
  const message = document.getElementById('message-contact');

  bouton.addEventListener('click', function () {
    bouton.disabled = true;
    api('POST', 'api/client/conversations', { id_annonce: Number(bouton.dataset.contacter) })
      .then(function (data) { window.location = data.url; })   // page Messages, conversation ouverte
      .catch(function (err) {
        bouton.disabled = false;
        if (err.status === 401) { window.location = BASE_URL + 'connexion'; return; }
        if (message) {
          message.textContent = err.status === 429
            ? 'Trop de tentatives, réessayez dans une minute.'
            : "Impossible d'ouvrir la conversation pour le moment.";
        }
      });
  });
})();
