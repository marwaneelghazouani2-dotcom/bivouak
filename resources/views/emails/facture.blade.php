<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Facture {{ $numero }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; }
        .titre { border-bottom: 2px solid #1f2937; padding-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 24px; }
        th, td { border: 1px solid #d1d5db; padding: 10px; text-align: left; }
        th { background: #f3f4f6; }
        .total { font-size: 18px; font-weight: bold; }
    </style>
</head>
<body>
    <h1 class="titre">Bivouak - Facture {{ $numero }}</h1>
    <p><strong>Date d'émission :</strong> {{ \Illuminate\Support\Carbon::parse(now())->format('d/m/Y') }}</p>
    <p><strong>Client :</strong> {{ $reservation->client->nom_complet }} ({{ $reservation->client->email }})</p>
    <p><strong>Objet :</strong> {{ $reservation->annonce->titre }}</p>

    <table>
        <thead>
            <tr>
                <th>Description</th>
                <th>Montant</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>
                    Location du {{ \Illuminate\Support\Carbon::parse($reservation->date_debut)->format('d/m/Y') }}
                    au {{ \Illuminate\Support\Carbon::parse($reservation->date_fin)->format('d/m/Y') }}
                    ({{ $reservation->nbJours() }} jour(s))
                </td>
                <td>{{ number_format($reservation->nbJours() * (float) $reservation->prix_jour_applique, 2, ',', ' ') }} MAD</td>
            </tr>
            @if ((float) $reservation->frais_livraison > 0)
                <tr>
                    <td>Frais de livraison</td>
                    <td>{{ number_format((float) $reservation->frais_livraison, 2, ',', ' ') }} MAD</td>
                </tr>
            @endif
            <tr>
                <td class="total">Total</td>
                <td class="total">{{ number_format($reservation->montantTotal(), 2, ',', ' ') }} MAD</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
