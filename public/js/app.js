// Script commun à toutes les pages — Propriétaire : Lina
// Exemple d'appel AJAX : à supprimer quand la vraie page d'accueil sera faite
const btnPing = document.getElementById('btn-ping');
if (btnPing) {
  btnPing.addEventListener('click', () => {
    api('GET', 'api/ping')
      .then(data => { document.getElementById('ping-result').textContent = data.message + ' (' + data.heure + ')'; })
      .catch(() => { document.getElementById('ping-result').textContent = 'Erreur AJAX'; });
  });
}

const menuToggle = document.getElementById('menu-toggle');
const navigation = document.getElementById('navigation-principale');
const navBackdrop = document.getElementById('nav-backdrop');

if (menuToggle && navigation && navBackdrop) {
  function definirMenuOuvert(ouvert, rendreFocus = false) {
    navigation.hidden = !ouvert;
    navBackdrop.hidden = !ouvert;
    menuToggle.setAttribute('aria-expanded', String(ouvert));
    menuToggle.setAttribute('aria-label', ouvert ? 'Fermer le menu' : 'Ouvrir le menu');
    document.body.classList.toggle('navigation-ouverte', ouvert);

    if (rendreFocus) {
      (ouvert ? navigation.querySelector('a, button') : menuToggle)?.focus();
    }
  }

  menuToggle.addEventListener('click', () => {
    definirMenuOuvert(menuToggle.getAttribute('aria-expanded') !== 'true', true);
  });

  navBackdrop.addEventListener('click', () => definirMenuOuvert(false, true));
  navigation.addEventListener('click', event => {
    if (event.target.closest('a')) definirMenuOuvert(false);
  });
  navigation.addEventListener('submit', () => definirMenuOuvert(false));

  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && !navigation.hidden) definirMenuOuvert(false, true);
  });
}

// Cloche de l'en-tête (client et partenaire) : relue en AJAX toutes les 10 secondes
const clocheLive = document.querySelector('[data-cloche-live]');
if (clocheLive) {
  let dernierHtml = null;
  let enCours = false;      // pas deux appels en même temps si le serveur est lent
  let arret = false;

  const liste = () => clocheLive.querySelector('[data-cloche]');   // liste du partenaire (absente chez le client)

  function afficherCloche(html) {
    if (html === dernierHtml) return;                              // rien de nouveau : on ne touche pas à la page
    dernierHtml = html;

    // On garde la liste ouverte et le focus du clavier au même endroit
    const ouverte = liste()?.open ?? false;
    const defilement = clocheLive.querySelector('.cloche-liste')?.scrollTop ?? 0;
    const cible = clocheLive.contains(document.activeElement) ? document.activeElement.getAttribute('href') ?? '' : null;

    clocheLive.innerHTML = html;                                   // HTML produit par Blade, déjà échappé

    if (ouverte && liste()) {
      liste().open = true;
      clocheLive.querySelector('.cloche-liste').scrollTop = defilement;
    }
    if (cible !== null) {
      const liens = [...clocheLive.querySelectorAll('a')];
      (liens.find(lien => lien.getAttribute('href') === cible) ?? clocheLive.querySelector('summary, a'))?.focus();
    }
  }

  function actualiserCloche() {
    if (arret || enCours || document.hidden) return;
    enCours = true;
    api('GET', 'api/cloche')
      .then(data => { if (data?.html) afficherCloche(data.html); })
      .catch(erreur => { if (erreur.status === 401) arret = true; })   // déconnecté ; autre erreur : on réessaie
      .finally(() => { enCours = false; });
  }

  setInterval(actualiserCloche, 10000);
  document.addEventListener('visibilitychange', actualiserCloche);     // retour sur l'onglet : tout de suite
  // Formulaire envoyé : la page va changer, on arrête (sinon le message de succès de Laravel peut être perdu)
  window.addEventListener('submit', event => { if (!event.defaultPrevented) arret = true; });

  // La liste se ferme avec un clic à côté ou la touche Échap
  document.addEventListener('click', event => {
    if (liste()?.open && !event.composedPath().includes(clocheLive)) liste().open = false;
  });
  document.addEventListener('keydown', event => {
    if (event.key === 'Escape' && liste()?.open) {
      liste().open = false;
      liste().querySelector('summary').focus();
    }
  });
}
