{{-- Fil d'une conversation, commun au client et au partenaire — CU5 · RG15 — Propriétaire : Marouane --}}
<section class="fil">
    <header class="fil-entete">
        <div>
            <strong id="fil-avec">Choisissez une conversation</strong>
            <span id="fil-titre"></span>
        </div>
        <a id="fil-lien" class="btn btn-secondaire fil-lien" href="#" hidden>Voir l'annonce</a>
    </header>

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