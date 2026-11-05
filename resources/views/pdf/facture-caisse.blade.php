
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Facture MediLink</title>

    <style>
        @page {
            margin: 35px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #2A3B47;
            font-size: 12px;
        }

        .header {
            background: #0B4F6C;
            color: white;
            padding: 22px;
        }

        .header h1 {
            margin: 0;
            font-size: 22px;
        }

        .header p {
            margin-bottom: 0;
        }

        .section {
            margin-top: 25px;
        }

        .label {
            color: #66727a;
            font-size: 10px;
            text-transform: uppercase;
        }

        .value {
            font-weight: bold;
            margin-top: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th {
            background: #0B4F6C;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            border-bottom: 1px solid #E2DED3;
            padding: 12px;
        }

        .total {
            margin-top: 25px;
            padding: 18px;
            background: #F7F5F0;
            font-size: 17px;
            font-weight: bold;
            text-align: right;
        }

        .footer {
            margin-top: 50px;
            border-top: 1px solid #E2DED3;
            padding-top: 15px;
            text-align: center;
            font-size: 10px;
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>MediLink</h1>
        <p>Centre hospitalier · Facture de paiement</p>
    </div>

    <div class="section">
        <p class="label">Référence de la facture</p>
        <p class="value">{{ $paiement->reference }}</p>

        <p class="label">Date d'encaissement</p>
        <p class="value">
            {{ $paiement->paye_at?->format('d/m/Y à H:i') }}
        </p>
    </div>

    <div class="section">
        <p class="label">Patient</p>
        <p class="value">
            {{ $paiement->user?->name ?? 'Patient indisponible' }}
        </p>

        <p class="label">Rendez-vous</p>
        <p class="value">
            {{ $paiement->rendezVous?->date_rendez_vous?->format('d/m/Y H:i') ?? 'Non renseigné' }}
        </p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Désignation</th>
                <th>Nature</th>
                <th>Mode de paiement</th>
                <th>Montant</th>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>{{ str_replace('_', ' ', ucfirst($paiement->type_acte)) }}</td>
                <td>{{ ucfirst($paiement->nature) }}</td>
                <td>{{ ucfirst($paiement->mode) }}</td>
                <td>
                    {{ number_format((float) $paiement->montant, 0, ',', ' ') }}
                    FCFA
                </td>
            </tr>
        </tbody>
    </table>

    <div class="total">
        Montant encaissé :
        {{ number_format((float) $paiement->montant, 0, ',', ' ') }}
        FCFA
    </div>

    <div class="section">
        <p><strong>Statut :</strong> {{ ucfirst($paiement->statut) }}</p>
        <p><strong>Agent de caisse :</strong> {{ $paiement->agent?->name ?? 'Non renseigné' }}</p>
        <p><strong>Commentaire :</strong> {{ $paiement->motif ?? '-' }}</p>
    </div>

    <div class="footer">
        MediLink · Document généré automatiquement
    </div>

</body>
</html>
