// Exemple d'utilisation de api() : à supprimer quand la vraie page d'accueil sera faite
const btnPing = document.getElementById('btn-ping');
if (btnPing) {
  btnPing.addEventListener('click', () => {
    api('GET', 'api/ping')
      .then(data => { document.getElementById('ping-result').textContent = data.message + ' (' + data.heure + ')'; })
      .catch(() => { document.getElementById('ping-result').textContent = 'Erreur AJAX'; });
  });
}
