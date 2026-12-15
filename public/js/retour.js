// Flèche « Retour » en haut de chaque page — Propriétaire : Marouane
// Revient à la page précédente si elle fait partie du site.
// Sinon (lien ouvert depuis un email ou un autre site), le lien mène à l'accueil.
(function () {
  const lien = document.querySelector('[data-retour]');
  if (!lien) return;

  lien.addEventListener('click', (evenement) => {
    let memeSite = false;
    try {
      memeSite = document.referrer !== '' && new URL(document.referrer).origin === window.location.origin;
    } catch (e) { /* adresse précédente illisible : on garde le lien vers l'accueil */ }

    if (memeSite && window.history.length > 1) {
      evenement.preventDefault();
      window.history.back();
    }
  });
})();
