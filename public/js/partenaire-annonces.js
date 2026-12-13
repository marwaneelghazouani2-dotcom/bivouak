// CU8 a CU10 - Archiver, reactiver, premium - Proprietaire : Taha

function obtenirMessageErreur(resultat) {
    if (resultat.message) {
        return resultat.message;
    }

    if (resultat.errors) {
        return Object.values(resultat.errors)
            .flat()
            .join(' ');
    }

    return 'Une erreur est survenue.';
}

// Cree un bouton avec les attributs necessaires.
function creerBoutonAnnonce(action, libelle, url) {
    const bouton = document.createElement('button');

    bouton.type = 'button';
    bouton.textContent = libelle;
    bouton.dataset.annonceAction = action;
    bouton.dataset.url = url;

    return bouton;
}

document.addEventListener('click', async function (event) {
    const bouton = event.target.closest('[data-annonce-action]');

    if (!bouton) {
        return;
    }

    const carte = bouton.closest('[data-annonce-card]');

    if (!carte) {
        return;
    }

    const statut = carte.querySelector('[data-annonce-statut]');
    const message = carte.querySelector('[data-annonce-message]');

    const action = bouton.dataset.annonceAction;
    const url = bouton.dataset.url;

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    let donnees = null;

    // Preparer les donnees de l'activation Premium.
    if (action === 'premium') {
        const select = carte.querySelector('[data-premium-duree]');

        if (!select) {
            if (message) {
                message.textContent =
                    'Veuillez selectionner une duree Premium.';
            }

            return;
        }

        donnees = {
            duree_jours: Number(select.value)
        };
    }

    if (!url || !csrfToken) {
        if (message) {
            message.textContent =
                'Impossible de traiter cette action.';
        }

        return;
    }

    bouton.disabled = true;

    if (message) {
        message.textContent = '';
    }

    try {
        const reponse = await fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                ...(action === 'premium' ? {
                    'Content-Type': 'application/json'
                } : {})
            },
            body: donnees ? JSON.stringify(donnees) : undefined
        });

        const resultat = await reponse.json().catch(() => ({}));

        if (!reponse.ok) {
            throw new Error(obtenirMessageErreur(resultat));
        }

        if (action === 'archiver') {
            if (statut) {
                statut.textContent = 'Archivée';
                statut.className = 'statut statut--archivee';
            }

            const nouveauBouton = creerBoutonAnnonce(
                'reactiver',
                'Réactiver',
                url.replace('/archiver', '/reactiver')
            );

            bouton.replaceWith(nouveauBouton);

        } else if (action === 'reactiver') {
            if (statut) {
                statut.textContent = 'Active';
                statut.className = 'statut statut--active';
            }

            const nouveauBouton = creerBoutonAnnonce(
                'archiver',
                'Archiver',
                url.replace('/reactiver', '/archiver')
            );

            bouton.replaceWith(nouveauBouton);
        }

        // Pour Premium, le bouton reste en place.
        if (message) {
            message.textContent =
                resultat.message || 'Operation reussie.';
        }

    } catch (erreur) {
        if (message) {
            message.textContent = erreur.message;
        }

    } finally {
        // Ne reactiver le bouton que s'il n'a pas ete remplace.
        if (carte.contains(bouton)) {
            bouton.disabled = false;
        }
    }
});
