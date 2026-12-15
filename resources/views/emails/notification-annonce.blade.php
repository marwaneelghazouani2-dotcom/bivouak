{{-- Email des nouvelles annonces — CU17 · RG23 — Propriétaire : Marouane. Variables : $client, $annonces --}}
<div style="font-family: Arial, sans-serif; color: #14281F; max-width: 480px;">
    <h1 style="color: #1F4D3A; font-size: 22px;">Bivouak</h1>
    <p>Bonjour {{ $client->nom_complet }},</p>
    <p>{{ $annonces->count() === 1 ? 'Une nouvelle annonce vient' : 'De nouvelles annonces viennent' }} d'être publiée{{ $annonces->count() === 1 ? '' : 's' }} sur Bivouak :</p>
    <ul style="padding-left: 18px;">
        @foreach ($annonces as $annonce)
            <li style="margin-bottom: 8px;">
                <a href="{{ route('annonces.afficher', $annonce->id_annonce) }}" style="color: #1F4D3A; font-weight: bold;">{{ $annonce->titre }}</a>
                — {{ $annonce->ville }}, {{ number_format((float) $annonce->prix_jour, 2, ',', ' ') }} MAD / jour
            </li>
        @endforeach
    </ul>
    <p style="color: #5b6660; font-size: 13px;">Vous recevez cet email car vous avez activé les notifications.
        Vous pouvez les désactiver à tout moment depuis la page
        <a href="{{ route('client.notifications') }}" style="color: #1F4D3A;">Mes notifications</a>.</p>
    <p style="color: #5b6660; font-size: 13px;">L'équipe Bivouak</p>
</div>
