// Bouton mode clair / sombre dans l'en-tête — Propriétaire : Marouane
// Le choix est gardé dans le navigateur (localStorage). Par défaut, le site reste en mode clair.
// La classe est posée avant l'affichage par le petit script du <head> (layouts/app.blade.php).
(function () {
  const nav = document.querySelector('.site-header .nav');
  if (!nav) return;
  const actions = document.querySelector('.site-header .header-actions') || nav;

  const racine = document.documentElement;
  const LUNE = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5Z" fill="currentColor"/></svg>';
  const SOLEIL = '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.5" fill="currentColor"/>'
    + '<path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9 7 7M17 17l2.1 2.1M4.9 19.1 7 17M17 7l2.1-2.1" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>';

  const bouton = document.createElement('button');
  bouton.type = 'button';
  bouton.className = 'bascule-theme';

  function afficher() {
    const sombre = racine.dataset.theme === 'sombre';
    const libelle = sombre ? 'Passer en mode clair' : 'Passer en mode sombre';
    bouton.innerHTML = sombre ? SOLEIL : LUNE;   // icônes fixes écrites ci-dessus, aucune donnée de l'utilisateur
    bouton.setAttribute('aria-label', libelle);
    bouton.title = libelle;
  }

  bouton.addEventListener('click', () => {
    const sombre = racine.dataset.theme !== 'sombre';
    if (sombre) {
      racine.dataset.theme = 'sombre';
    } else {
      delete racine.dataset.theme;
    }
    try { localStorage.setItem('bivouak-theme', sombre ? 'sombre' : 'clair'); } catch (e) { /* navigation privée : choix non gardé */ }
    afficher();
  });

  afficher();
  actions.append(bouton);
})();
