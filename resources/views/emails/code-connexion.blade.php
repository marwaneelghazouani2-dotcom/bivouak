{{-- Email — BF-04 — Propriétaire : Ilyass. Variables : $donnees['code'], $donnees['minutes'] --}}
<div style="font-family: Arial, sans-serif; color: #14281F; max-width: 480px;">
    <h1 style="color: #1F4D3A; font-size: 22px;">Bivouak</h1>
    <p>Bonjour,</p>
    <p>Voici votre code de connexion :</p>
    <p style="font-size: 30px; font-weight: bold; letter-spacing: 8px; color: #1F4D3A; background: #F4EFE6;
              padding: 12px 18px; display: inline-block; border-radius: 8px;">{{ $donnees['code'] }}</p>
    <p>Il est valable {{ $donnees['minutes'] }} minutes et ne peut servir qu'une fois.</p>
    <p style="color: #5b6660; font-size: 13px;">Si vous n'avez pas essayé de vous connecter, ignorez cet email :
        sans ce code, personne ne peut entrer dans votre compte.</p>
</div>