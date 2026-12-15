// CU6, CU12 · notes de 1 à 5 et commentaire — Propriétaire : Lamiae

document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('#form-evaluation-client');
  if (!form) return;

  const message = document.querySelector('#evaluation-message');
  const envoyer = document.querySelector('#envoyer-evaluation');

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    message.hidden = true;
    envoyer.disabled = true;

    const formData = new FormData(form);
    const body = Object.fromEntries(formData.entries());
    body.id_reservation = Number(body.id_reservation);
    body.note_objet = Number(body.note_objet);
    body.note_partenaire = Number(body.note_partenaire);
    body.criteres_objet = {};
    body.criteres_partenaire = {};
    formData.forEach((value, key) => {
      const objet = key.match(/^criteres_objet\[(.+)\]$/);
      const partenaire = key.match(/^criteres_partenaire\[(.+)\]$/);
      if (objet) {
        body.criteres_objet[objet[1]] = Number(value);
        delete body[key];
      }
      if (partenaire) {
        body.criteres_partenaire[partenaire[1]] = Number(value);
        delete body[key];
      }
    });

    api('POST', form.dataset.endpoint, body)
      .then((result) => {
        message.textContent = result.message;
        message.className = 'alerte alerte-succes';
        message.hidden = false;
        form.reset();
        form.querySelectorAll('input, select, textarea, button').forEach((champ) => {
          champ.disabled = true;
        });
      })
      .catch((result) => {
        const erreurs = result.data?.errors;
        message.textContent = erreurs
          ? Object.values(erreurs).flat().join(' ')
          : result.data?.message || 'Impossible d’enregistrer votre avis.';
        message.className = 'categorie-erreur';
        message.hidden = false;
        envoyer.disabled = false;
      });
  });
});
