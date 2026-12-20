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
