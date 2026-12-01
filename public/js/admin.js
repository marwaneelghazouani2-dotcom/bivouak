// CU18 à CU21 · catégories, comptes, modération — Propriétaire : Lamiae

document.addEventListener('DOMContentLoaded', () => {
  const liste = document.querySelector('#liste-categories');
  const formulaire = document.querySelector('#categorie-formulaire');
  const form = document.querySelector('#form-categorie');
  const titreFormulaire = document.querySelector('#categorie-formulaire-titre');
  const idInput = document.querySelector('#categorie-id');
  const libelleInput = document.querySelector('#categorie-libelle');
  const descriptionInput = document.querySelector('#categorie-description');
  const erreur = document.querySelector('#categorie-erreur');

  if (!liste || !formulaire || !form) return;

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
    const modifier = event.target.closest('.bouton-modifier');
    if (modifier) {
      const ligne = modifier.closest('.categorie-ligne');
      effacerErreur();
      titreFormulaire.textContent = 'Modifier la catégorie';
      idInput.value = modifier.dataset.id;
      libelleInput.value = ligne.querySelector('.categorie-libelle').textContent;
      descriptionInput.value = ligne.querySelector('.categorie-description')?.textContent || '';
      formulaire.hidden = false;
      libelleInput.focus();
      return;
    }

    const supprimer = event.target.closest('.bouton-supprimer');
    if (supprimer && window.confirm('Supprimer définitivement cette catégorie ?')) {
      effacerErreur();
      api('POST', `api/admin/categories/${encodeURIComponent(supprimer.dataset.id)}/supprimer`)
        .then((data) => {
          supprimer.closest('.categorie-ligne').remove();
          window.location.reload();
        })
        .catch((data) => afficherErreur(data.data?.message || 'Impossible de supprimer la catégorie.'));
    }
  });

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    effacerErreur();

    const id = idInput.value;
    const chemin = id ? `api/admin/categories/${encodeURIComponent(id)}` : 'api/admin/categories';
    const body = {
      libelle: libelleInput.value,
      description: descriptionInput.value
    };

    api('POST', chemin, body)
      .then(() => window.location.reload())
      .catch((data) => {
        const erreurs = data.data?.errors;
        if (erreurs) {
          afficherErreur(Object.values(erreurs).flat().join(' '));
        } else {
          afficherErreur(data.data?.message || 'Impossible d’enregistrer la catégorie.');
        }
      });
  });

  document.querySelectorAll('.bouton-bloquer-compte, .bouton-reactiver-compte').forEach((bouton) => {
    bouton.addEventListener('click', () => {
      const ligne = bouton.closest('.compte-ligne');
      const bloquer = bouton.classList.contains('bouton-bloquer-compte');
      const chemin = `api/admin/utilisateurs/${ligne.dataset.type}/${ligne.dataset.id}/${bloquer ? 'bloquer' : 'reactiver'}`;

      if (bloquer && !window.confirm('Bloquer ce compte ?')) return;

      api('POST', chemin, bloquer ? { motif: '' } : null)
        .then(() => window.location.reload())
        .catch((result) => {
          document.querySelector('#utilisateur-erreur').textContent =
            result.data?.message || 'Impossible de modifier le compte.';
          document.querySelector('#utilisateur-erreur').hidden = false;
        });
    });
  });

  document.querySelectorAll('.bouton-supprimer-annonce').forEach((bouton) => {
    bouton.addEventListener('click', () => {
      const motif = window.prompt('Motif de suppression (optionnel)') || '';
      if (!window.confirm('Supprimer cette annonce ?')) return;

      api('POST', `api/admin/annonces/${bouton.dataset.id}/supprimer`, { motif })
        .then(() => window.location.reload())
        .catch((result) => {
          document.querySelector('#moderation-erreur').textContent =
            result.data?.message || 'Impossible de supprimer l’annonce.';
          document.querySelector('#moderation-erreur').hidden = false;
        });
    });
  });

  document.querySelectorAll('.bouton-masquer-avis').forEach((bouton) => {
    bouton.addEventListener('click', () => {
      const motif = window.prompt('Motif de masquage (optionnel)') || '';
      if (!window.confirm('Masquer cet avis ?')) return;

      api('POST', `api/admin/avis/${bouton.dataset.type}/${bouton.dataset.id}/masquer`, { motif })
        .then(() => window.location.reload())
        .catch((result) => {
          document.querySelector('#moderation-erreur').textContent =
            result.data?.message || 'Impossible de masquer l’avis.';
          document.querySelector('#moderation-erreur').hidden = false;
        });
    });

    document.querySelectorAll('.bouton-traiter-reclamation').forEach((bouton) => {
        bouton.addEventListener('click', () => {
          const traitement = window.prompt('Commentaire de traitement') || '';
          if (!window.confirm('Marquer cette réclamation comme traitée ?')) return;

          api('POST', `api/admin/reclamations/${bouton.dataset.id}/traiter`, {
            statut: 'traitee',
            traitement
          })
            .then(() => window.location.reload())
            .catch((result) => {
              document.querySelector('#moderation-erreur')?.replaceChildren();
              window.alert(result.data?.message || 'Impossible de traiter la réclamation.');
            });
        });
    });
  });
});
