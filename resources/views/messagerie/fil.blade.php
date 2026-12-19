{{-- Fil d'une conversation, commun au client et au partenaire — CU5 · RG15 — Propriétaire : Marouane --}}
<section class="fil">
    <header class="fil-entete">
        <div>
            <strong id="fil-avec">Choisissez une conversation</strong>
            <span id="fil-titre"></span>
        </div>
        <div class="fil-entete__actions">
            <a id="fil-lien" class="btn btn-secondaire fil-lien" href="#" hidden>Voir l'annonce</a>
            <button id="bouton-signaler" type="button" class="btn btn-secondaire" hidden>Réclamation</button>
        </div>
    </header>

    <form id="form-reclamation" hidden>
        <div class="reclamation-intro">
            <h2>Déposer une réclamation</h2>
            <p>Décrivez le problème rencontré. Notre équipe examinera votre demande.</p>
        </div>
        <div class="reclamation-champ">
            <label for="reclamation-motif">Motif</label>
            <select id="reclamation-motif" name="motif" required>
                <option value="">Choisir un motif</option>
                <option value="Propos insultants">Propos insultants</option>
                <option value="Tentative de fraude">Tentative de fraude</option>
                <option value="Partage de coordonnées">Partage de coordonnées</option>
                <option value="Prix suspect">Prix suspect</option>
                <option value="Autre">Autre</option>
            </select>
        </div>
        <div class="reclamation-champ">
            <label for="reclamation-description">Description</label>
            <textarea id="reclamation-description" name="description" maxlength="5000" rows="4" required></textarea>
        </div>
        <div class="reclamation-actions">
            <button type="submit" class="btn">Envoyer la réclamation</button>
            <button id="reclamation-annuler" type="button" class="btn btn-secondaire">Annuler</button>
        </div>
    </form>
    <p id="reclamation-message" role="status" hidden></p>

    <p class="rappel-securite">
        Pour votre sécurité, gardez vos échanges sur Bivouak : n'envoyez ni téléphone, ni email, ni lien.
        Les coordonnées sont transmises automatiquement après la confirmation de la réservation.
    </p>

    <div id="messages" class="messages" aria-live="polite">
        <p class="vide">Choisissez une conversation.</p>
    </div>

    <form id="form-message" class="form-message" hidden>
        <textarea id="message-contenu" name="contenu" maxlength="1000" rows="3" required
                  placeholder="{{ $placeholder }}"></textarea>
        <p id="erreur-message" class="erreur" hidden></p>
        <div class="form-message__bas">
            <small class="aide">Entrée pour envoyer · Maj + Entrée pour aller à la ligne ·
                <span id="compteur">0</span> / 1000</small>
            <button id="bouton-envoyer" type="submit" class="btn">Envoyer</button>
        </div>
    </form>
</section>