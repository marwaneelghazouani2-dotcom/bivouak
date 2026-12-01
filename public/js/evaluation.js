// CU6, CU12 · notes de 1 à 5 et commentaire — Propriétaire : Lamiae

document.addEventListener('DOMContentLoaded', () => {
  const form = document.querySelector('#form-evaluation');
  const erreur = document.querySelector('#evaluation-erreur');

  if (!form) return;

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    const data = new FormData(form);
    const body = {
      id_reservation: Number(data.get('id_reservation')),
      note_objet: Number(data.get('note_objet')),
      note_partenaire: Number(data.get('note_partenaire')),
      commentaire: data.get('commentaire')
    };

    api('POST', 'api/client/evaluations', body)
      .then(() => window.location.assign('/'))
      .catch((result) => {
        const erreurs = result.data?.errors;
        erreur.textContent = erreurs
          ? Object.values(erreurs).flat().join(' ')
          : (result.data?.message || 'Impossible d’enregistrer l’évaluation.');
        erreur.hidden = false;
      });
  });
});
