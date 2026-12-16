// CU1 · BF-07 · carte Leaflet / OpenStreetMap (RG24) — Propriétaire : Lina

const zoneCarte = document.getElementById('carte-interactive');
let carte = null;
let marqueurs = null;

function initialiserCarte() {
  if (!zoneCarte || typeof L === 'undefined') return false;

  carte = L.map(zoneCarte).setView([31.79, -7.09], 5);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap',
    maxZoom: 19
  }).addTo(carte);
  marqueurs = L.layerGroup().addTo(carte);
  return true;
}

function creerPopup(point) {
  const contenu = document.createElement('div');
  const lien = document.createElement('a');
  lien.href = BASE_URL + 'annonces/' + encodeURIComponent(point.id_annonce);
  lien.textContent = point.titre;
  const ville = document.createElement('p');
  ville.textContent = point.ville;
  contenu.appendChild(lien);
  contenu.appendChild(ville);
  return contenu;
}

function afficherPoints(points) {
  if (!carte && !initialiserCarte()) {
    if (zoneCarte) zoneCarte.textContent = 'La carte est indisponible pour le moment.';
    return;
  }

  marqueurs.clearLayers();
  const positions = [];

  points.forEach(point => {
    const latitude = Number(point.latitude);
    const longitude = Number(point.longitude);
    if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) return;

    const marqueur = L.marker([latitude, longitude]);
    marqueur.bindPopup(creerPopup(point));
    marqueurs.addLayer(marqueur);
    positions.push([latitude, longitude]);
  });

  if (positions.length > 0) {
    carte.fitBounds(positions, { padding: [25, 25], maxZoom: 12 });
  } else {
    carte.setView([31.79, -7.09], 5);
  }
}

window.addEventListener('bivouak:annonces', event => {
  afficherPoints(Array.isArray(event.detail) ? event.detail : []);
});
