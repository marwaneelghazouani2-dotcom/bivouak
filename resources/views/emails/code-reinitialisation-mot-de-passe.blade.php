<div style="font-family: Arial, sans-serif; color: #14281F; max-width: 480px;">
    <h1 style="color: #1F4D3A; font-size: 22px;">Bivouak</h1>
    <p>Bonjour,</p>
    <p>Utilisez ce code pour réinitialiser votre mot de passe :</p>
    <p style="font-size: 30px; font-weight: bold; letter-spacing: 8px; color: #1F4D3A; background: #F4EFE6;
              padding: 12px 18px; display: inline-block; border-radius: 8px;">{{ $donnees['code'] }}</p>
    <p>Ce code expire dans {{ $donnees['minutes'] }} minutes et ne peut être utilisé qu’une seule fois.</p>
    <p style="color: #5b6660; font-size: 13px;">Si vous n’avez pas demandé de changement de mot de passe, ignorez cet e-mail.</p>
</div>
