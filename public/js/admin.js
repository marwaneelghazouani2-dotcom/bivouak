// CU18 à CU21 · catégories, comptes, modération — Propriétaire : Lamiae

document.addEventListener('DOMContentLoaded', () => {
  const liste = document.querySelector('#liste-categories');
  const formulaire = document.querySelector('#categorie-formulaire');
  const form = document.querySelector('#form-categorie');
  const titreFormulaire = document.querySelector('#categorie-formulaire-titre');
  const idInput = document.querySelector('#categorie-id');
  const libelleInput = document.querySelector('#categorie-libelle');
  const descriptionInput = document.querySelector('#categorie-description');
  const dureeMinInput = document.querySelector('#categorie-duree-min');
  const dureeMaxInput = document.querySelector('#categorie-duree-max');
  const erreur = document.querySelector('#categorie-erreur');
  const enregistrer = document.querySelector('#categorie-enregistrer');

  if (liste && formulaire && form) {
    function afficherErreur(message) {
      erreur.textContent = message;
      erreur.hidden = false;
    }

    function effacerErreur() {
      erreur.textContent = '';
      erreur.hidden = true;
    }

    function ouvrirAjout() {
      effacerErreur();
      titreFormulaire.textContent = 'Nouvelle catégorie';
      idInput.value = '';
      libelleInput.value = '';
      descriptionInput.value = '';
      dureeMinInput.value = '';
      dureeMaxInput.value = '';
      formulaire.hidden = false;
      libelleInput.focus();
    }

    function fermerFormulaire() {
      formulaire.hidden = true;
      effacerErreur();
    }

    document.querySelector('#bouton-ajouter-categorie')?.addEventListener('click', ouvrirAjout);
    document.querySelector('#categorie-annuler')?.addEventListener('click', fermerFormulaire);

    liste.addEventListener('click', (event) => {
      const bouton = event.target.closest('button');
      if (!bouton) return;

      if (bouton.matches('.bouton-modifier')) {
        const ligne = bouton.closest('.categorie-ligne');
        effacerErreur();
        titreFormulaire.textContent = 'Modifier la catégorie';
        idInput.value = bouton.dataset.id;
        libelleInput.value = ligne.querySelector('.categorie-libelle').textContent.trim();
        descriptionInput.value = ligne.querySelector('.categorie-description')?.textContent.trim() || '';
        dureeMinInput.value = ligne.dataset.dureeMin || '';
        dureeMaxInput.value = ligne.dataset.dureeMax || '';
        formulaire.hidden = false;
        libelleInput.focus();
        return;
      }

      if (!bouton.matches('.bouton-supprimer') || !window.confirm('Supprimer définitivement cette catégorie ?')) return;

      effacerErreur();
      bouton.disabled = true;
      api('POST', `api/admin/categories/${encodeURIComponent(bouton.dataset.id)}/supprimer`)
        .then(() => window.location.reload())
        .catch((result) => {
          afficherErreur(result.data?.message || 'Impossible de supprimer la catégorie.');
          bouton.disabled = false;
        });
    });

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      effacerErreur();
      enregistrer.disabled = true;

      const id = idInput.value;
      const chemin = id ? `api/admin/categories/${encodeURIComponent(id)}` : 'api/admin/categories';
      const body = {
        libelle: libelleInput.value,
        description: descriptionInput.value,
        duree_min: dureeMinInput.value === '' ? null : Number(dureeMinInput.value),
        duree_max: dureeMaxInput.value === '' ? null : Number(dureeMaxInput.value)
      };

      api('POST', chemin, body)
        .then(() => window.location.reload())
        .catch((result) => {
          const erreurs = result.data?.errors;
          afficherErreur(erreurs ? Object.values(erreurs).flat().join(' ') : result.data?.message || 'Impossible d’enregistrer la catégorie.');
          enregistrer.disabled = false;
        });
    });
  }

  const recherche = document.querySelector('#recherche-utilisateurs');
  recherche?.addEventListener('input', () => {
    const terme = recherche.value.trim().toLocaleLowerCase('fr');
    document.querySelectorAll('#table-utilisateurs [data-utilisateur]').forEach((ligne) => {
      ligne.hidden = !ligne.textContent.toLocaleLowerCase('fr').includes(terme);
    });
  });

  document.addEventListener('click', (event) => {
    const bouton = event.target.closest('[data-admin-action]');
    if (!bouton || !window.confirm(bouton.dataset.confirm)) return;

    const erreurAction = document.querySelector('#admin-action-erreur');
    erreurAction.hidden = true;
    bouton.disabled = true;

    api('POST', bouton.dataset.endpoint, { motif: bouton.dataset.motif })
      .then(() => window.location.reload())
      .catch((result) => {
        const erreurs = result.data?.errors;
        erreurAction.textContent = erreurs
          ? Object.values(erreurs).flat().join(' ')
          : result.data?.message || 'Impossible d’effectuer cette action.';
        erreurAction.hidden = false;
        bouton.disabled = false;
      });
  });

  document.querySelectorAll('.btn-reclamation-statut').forEach((bouton) => {
    bouton.addEventListener('click', () => {
      const article = bouton.closest('[data-id]');
      const statut = article.querySelector('.reclamation-statut').value;
      bouton.disabled = true;
      api('POST', bouton.dataset.endpoint, { statut })
        .then(() => window.location.reload())
        .catch((result) => {
          bouton.disabled = false;
          alert(result.data?.message || 'Impossible de mettre à jour la réclamation.');
        });
    });
  });
});
