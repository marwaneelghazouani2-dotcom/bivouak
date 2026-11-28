/**
 * Utilitaire AJAX commun (XMLHttpRequest + JSON, cf. cours AJAX).
 * Envoie le jeton CSRF et renvoie une promesse.
 *   api('GET', 'api/annonces?ville=Marrakech').then(data => ...)
 *   api('POST', 'api/client/reservations', { annonce_id: 3, debut: '2026-12-12', fin: '2026-12-15' })
 */
const BASE_URL = document.querySelector('meta[name="base-url"]').content;
const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;

function api(method, path, body = null) {
  return new Promise((resolve, reject) => {
    const xhr = new XMLHttpRequest();
    xhr.open(method, BASE_URL + path.replace(/^\//, ''));
    xhr.setRequestHeader('Accept', 'application/json');
    xhr.setRequestHeader('X-CSRF-Token', CSRF_TOKEN);
    if (body) xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.onload = () => {
      let data = null;
      try { data = JSON.parse(xhr.responseText); } catch (e) { /* réponse non JSON */ }
      if (xhr.status >= 200 && xhr.status < 300) resolve(data);
      else reject({ status: xhr.status, data });
    };
    xhr.onerror = () => reject({ status: 0, data: null });
    xhr.send(body ? JSON.stringify(body) : null);
  });
}
