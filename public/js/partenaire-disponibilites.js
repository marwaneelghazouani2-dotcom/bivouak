// BF-30 - Gestion des disponibilites - Proprietaire : Taha

// Recupere le message d'erreur, y compris les erreurs de validation Laravel.
function obtenirMessageErreur(resultat, messageDefaut) {
    if (resultat.message) {
        return resultat.message;
    }

    if (resultat.errors) {
        return Object.values(resultat.errors)
            .flat()
            .join(' ');
    }

    return messageDefaut;
}

// Formate une date SQL au format JJ/MM/AAAA sans probleme de fuseau horaire.
function formaterDate(date) {
    if (!date) {
        return '';
    }

    const partieDate = String(date).split('T')[0];
    const morceaux = partieDate.split('-');

    if (morceaux.length !== 3) {
        return partieDate;
    }

    return morceaux[2] + '/' + morceaux[1] + '/' + morceaux[0];
}

// Recupere la liste des periodes d'une annonce ou la cree si necessaire.
function obtenirListePeriodes(carte) {
    const titres = carte.querySelectorAll('h3');

    const titrePeriodes = Array.from(titres).find(function (titre) {
        return titre.textContent.trim().toLowerCase()
            === 'périodes bloquées';
    });

    if (!titrePeriodes) {
        return null;
    }

    let element = titrePeriodes.nextElementSibling;

    if (element && element.tagName === 'UL') {
        return element;
    }

    const liste = document.createElement('ul');

    if (element && element.tagName === 'P') {
        element.replaceWith(liste);
    } else {
        titrePeriodes.after(liste);
    }

    return liste;
}

// Affiche le message lorsqu'aucune periode n'est bloquee.
function afficherAucunePeriode(carte) {
    const titres = carte.querySelectorAll('h3');

    const titrePeriodes = Array.from(titres).find(function (titre) {
        return titre.textContent.trim().toLowerCase()
            === 'périodes bloquées';
    });

    if (!titrePeriodes) {
        return;
    }

    const element = titrePeriodes.nextElementSibling;

    if (element && element.tagName === 'UL') {
        element.remove();
    }

    const suivant = titrePeriodes.nextElementSibling;

    if (suivant && suivant.tagName === 'P') {
        suivant.textContent = 'Aucune période bloquée.';
    } else {
        const message = document.createElement('p');
        message.textContent = 'Aucune période bloquée.';
        titrePeriodes.after(message);
    }
}

// Cree l'element HTML representant une periode bloquee.
function creerElementPeriode(periode) {
    const element = document.createElement('li');

    element.dataset.periodeItem = '';

    const texte = document.createTextNode(
        'Du ' + formaterDate(periode.date_debut)
        + ' au ' + formaterDate(periode.date_fin)
    );

    element.appendChild(texte);

    if (periode.motif) {
        element.appendChild(
            document.createTextNode(' — ' + periode.motif)
        );
    }

    const bouton = document.createElement('button');

    bouton.type = 'button';
    bouton.dataset.libererPeriode = '';
    bouton.dataset.idPeriode = periode.id_periode;
    bouton.textContent = 'Libérer';

    element.appendChild(document.createTextNode(' '));
    element.appendChild(bouton);

    return element;
}

// Bloquer une periode.
document.addEventListener('submit', async function (event) {
    const formulaire = event.target.closest('[data-blocage-form]');

    if (!formulaire) {
        return;
    }

    event.preventDefault();

    const carte = formulaire.closest('[data-disponibilite-card]');
    const message = carte?.querySelector('[data-disponibilite-message]');
    const bouton = formulaire.querySelector('button[type="submit"]');

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    const url = formulaire.dataset.url;

    if (!url || !csrfToken || !carte) {
        if (message) {
            message.textContent = 'Impossible de traiter cette demande.';
        }

        return;
    }

    const donnees = {
        action: 'bloquer',
        id_annonce: formulaire.querySelector('[name="id_annonce"]').value,
        date_debut: formulaire.querySelector('[name="date_debut"]').value,
        date_fin: formulaire.querySelector('[name="date_fin"]').value,
        motif: formulaire.querySelector('[name="motif"]').value
    };

    if (bouton) {
        bouton.disabled = true;
    }

    if (message) {
        message.textContent = '';
    }

    try {
        const reponse = await fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(donnees)
        });

        const resultat = await reponse.json().catch(() => ({}));

        if (!reponse.ok) {
            throw new Error(
                obtenirMessageErreur(
                    resultat,
                    'Erreur lors du blocage de la période.'
                )
            );
        }

        if (!resultat.periode) {
            throw new Error(
                'La période a été enregistrée, mais les informations reçues sont incomplètes. Actualisez la page.'
            );
        }

        const liste = obtenirListePeriodes(carte);

        if (!liste) {
            throw new Error(
                'La période a été enregistrée. Actualisez la page pour afficher la liste.'
            );
        }

        const elementPeriode = creerElementPeriode(resultat.periode);

        liste.appendChild(elementPeriode);

        if (message) {
            message.textContent =
                resultat.message || 'Période bloquée avec succès.';
        }

        formulaire.reset();

    } catch (erreur) {
        if (message) {
            message.textContent = erreur.message;
        }

    } finally {
        if (bouton) {
            bouton.disabled = false;
        }
    }
});


// Liberer une periode.
document.addEventListener('click', async function (event) {
    const bouton = event.target.closest('[data-liberer-periode]');

    if (!bouton) {
        return;
    }

    const carte = bouton.closest('[data-disponibilite-card]');
    const message = carte?.querySelector('[data-disponibilite-message]');
    const formulaire = carte?.querySelector('[data-blocage-form]');

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    // L'URL est recuperee depuis le formulaire de la meme annonce.
    const url = formulaire?.dataset.url;

    const idPeriode = bouton.dataset.idPeriode;

    if (!url || !csrfToken || !idPeriode || !carte) {
        if (message) {
            message.textContent = 'Impossible de traiter cette demande.';
        }

        return;
    }

    const donnees = {
        action: 'liberer',
        id_periode: idPeriode
    };

    bouton.disabled = true;

    if (message) {
        message.textContent = '';
    }

    try {
        const reponse = await fetch(url, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(donnees)
        });

        const resultat = await reponse.json().catch(() => ({}));

        if (!reponse.ok) {
            throw new Error(
                obtenirMessageErreur(
                    resultat,
                    'Erreur lors de la libération de la période.'
                )
            );
        }

        if (message) {
            message.textContent =
                resultat.message || 'Période libérée avec succès.';
        }

        const elementPeriode = bouton.closest('[data-periode-item]');

        if (elementPeriode) {
            elementPeriode.remove();
        }

        const liste = obtenirListePeriodes(carte);

        if (liste && liste.children.length === 0) {
            afficherAucunePeriode(carte);
        }

    } catch (erreur) {
        if (message) {
            message.textContent = erreur.message;
        }

    } finally {
        bouton.disabled = false;
    }
});
