// BF-15 · ajouter ou retirer un favori — Propriétaire : Lina

document.querySelectorAll('.favori-toggle').forEach((bouton) => {
  bouton.addEventListener('click', () => {
    if (bouton.disabled) return;

    bouton.disabled = true;
    const message = document.querySelector('#message-favoris');

    api('POST', bouton.dataset.url)
      .then((data) => {
        const estFavori = Boolean(data.favori);
        bouton.dataset.favori = estFavori ? '1' : '0';
        bouton.setAttribute('aria-pressed', estFavori ? 'true' : 'false');
        bouton.textContent = estFavori ? 'Retirer des favoris' : 'Ajouter aux favoris';

        if (!estFavori) {
          const carte = bouton.closest('[data-carte-annonce]');
          if (carte) carte.remove();
        }

        if (message) message.textContent = data.message || '';
      })
      .catch((erreur) => {
        if (message) {
          message.textContent = erreur.data && erreur.data.message
            ? erreur.data.message
            : 'Impossible de mettre à jour le favori.';
        }
      })
      .finally(() => {
        bouton.disabled = false;
      });
  });
});
