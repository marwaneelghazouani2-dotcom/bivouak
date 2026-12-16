// CU13, BF-30 - accepter et refuser les demandes
// Proprietaire : Taha

const LIBELLES_STATUT = {
    'En attente': 'En attente',
    'Confirmee': 'Confirmée',
    'En cours': 'En cours',
    'Terminee': 'Terminée',
    'Refusee': 'Refusée',
    'Annulee': 'Annulée',
};

document.addEventListener('click', async function (event) {
    const bouton = event.target.closest('[data-demande-action]');

    if (!bouton) {
        return;
    }

    const carte = bouton.closest('[data-demande-card]');

    if (!carte) {
        return;
    }

    const message = carte.querySelector('[data-demande-message]');
    const statut = carte.querySelector('[data-demande-statut]');
    const url = bouton.dataset.url;

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    if (!url || !csrfToken) {
        if (message) {
            message.textContent =
                'Impossible de traiter cette demande.';
        }
        return;
    }

    const boutons = carte.querySelectorAll('[data-demande-action]');

    boutons.forEach(function (element) {
        element.disabled = true;
    });

    if (message) {
        message.textContent = '';
    }

    try {
        const reponse = await fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            }
        });

        const resultat = await reponse.json().catch(() => ({}));

        if (!reponse.ok) {
            throw new Error(
                resultat.message || 'Une erreur est survenue.'
            );
        }

        const nouveauStatut = resultat.statut;

        if (statut && nouveauStatut) {
            statut.textContent =
                LIBELLES_STATUT[nouveauStatut] || nouveauStatut;

            statut.className =
                'statut statut--' +
                nouveauStatut.toLowerCase().replace(/ /g, '-');
        }

        if (message) {
            message.textContent =
                resultat.message || 'Demande traitée avec succès.';
        }

        const actions = carte.querySelector('.actions-demande');

        if (actions) {
            actions.remove();
        }
    } catch (erreur) {
        boutons.forEach(function (element) {
            element.disabled = false;
        });

        if (message) {
            message.textContent = erreur.message;
        }
    }
});

const listeLiveDemandes = document.querySelector('[data-live-demandes]');
const feedbackLiveDemandes = document.querySelector('[data-live-feedback]');
let actualisationDemandesEnCours = false;

async function actualiserDemandes() {
    if (actualisationDemandesEnCours || document.hidden) {
        return;
    }

    actualisationDemandesEnCours = true;

    try {
        const resultat = await api('GET', listeLiveDemandes.dataset.url);

        if (resultat.revision !== listeLiveDemandes.dataset.revision) {
            listeLiveDemandes.innerHTML = resultat.html;
            listeLiveDemandes.dataset.revision = resultat.revision;
        }

        feedbackLiveDemandes.textContent = '';
    } catch (erreur) {
        if (erreur.status === 401) {
            window.location = BASE_URL + 'connexion';
            return;
        }

        feedbackLiveDemandes.textContent =
            'La mise à jour des demandes est temporairement indisponible.';
    } finally {
        actualisationDemandesEnCours = false;
    }
}

setInterval(actualiserDemandes, 2000);
document.addEventListener('visibilitychange', function () {
    if (!document.hidden) {
        actualiserDemandes();
    }
});
