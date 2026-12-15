// CU8 a CU10 - Archiver, reactiver, premium - Proprietaire : Taha

function obtenirMessageErreur(resultat) {
    if (resultat.message) {
        return resultat.message;
    }

    if (resultat.errors) {
        return Object.values(resultat.errors).flat().join(' ');
    }

    return 'Une erreur est survenue.';
}

function creerBoutonAnnonce(action, libelle, url) {
    const bouton = document.createElement('button');

    bouton.type = 'button';
    bouton.textContent = libelle;
    bouton.dataset.annonceAction = action;
    bouton.dataset.url = url;

    return bouton;
}

// Archiver, reactiver et activer Premium.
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

    if (action === 'premium') {
        const select = carte.querySelector('[data-premium-duree]');

        if (!select || !select.value) {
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
        const options = {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        };

        if (donnees) {
            options.headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(donnees);
        }

        const reponse = await fetch(url, options);
        const resultat = await reponse.json().catch(() => ({}));

        if (!reponse.ok) {
            throw new Error(obtenirMessageErreur(resultat));
        }

        if (action === 'archiver') {
            if (statut) {
                statut.textContent = 'Archivee';
                statut.className = 'statut statut--archivee';
            }

            bouton.replaceWith(
                creerBoutonAnnonce(
                    'reactiver',
                    'Reactiver',
                    url.replace('/archiver', '/reactiver')
                )
            );
        } else if (action === 'reactiver') {
            if (statut) {
                statut.textContent = 'Active';
                statut.className = 'statut statut--active';
            }

            bouton.replaceWith(
                creerBoutonAnnonce(
                    'archiver',
                    'Archiver',
                    url.replace('/reactiver', '/archiver')
                )
            );
        }

        if (message) {
            message.textContent =
                resultat.message || 'Operation reussie.';
        }
    } catch (erreur) {
        if (message) {
            message.textContent = erreur.message;
        }
    } finally {
        if (carte.contains(bouton)) {
            bouton.disabled = false;
        }
    }
});

// Afficher le prix conseille lors du chargement et du changement de categorie.
const selectCategorie = document.getElementById('id_categorie');
const indicePrix = document.getElementById('prix-conseille');

async function afficherPrixConseille() {
    if (!selectCategorie || !indicePrix || !selectCategorie.value) {
        if (indicePrix) {
            indicePrix.textContent = '';
        }
        return;
    }

    const url = indicePrix.dataset.url;

    if (!url) {
        return;
    }

    try {
        const reponse = await fetch(
            url + '?id_categorie=' +
            encodeURIComponent(selectCategorie.value),
            {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }
        );

        if (!reponse.ok) {
            indicePrix.textContent = '';
            return;
        }

        const resultat = await reponse.json();

        indicePrix.textContent = resultat.conseille
            ? 'Prix conseille : ' + resultat.conseille + ' MAD/jour'
            : '';
    } catch (erreur) {
        indicePrix.textContent = '';
    }
}

if (selectCategorie && indicePrix) {
    selectCategorie.addEventListener('change', afficherPrixConseille);
    afficherPrixConseille();
}
