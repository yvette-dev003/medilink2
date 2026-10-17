<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ordonnance MediLink</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 18px 25px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            color: #263746;
            font-size: 8.5px;
            line-height: 1.25;
            margin: 0;
        }

        h1 {
            color: #0B4F6C;
            font-size: 17px;
            margin: 0 0 3px;
        }

        h2 {
            color: #0B4F6C;
            font-size: 10px;
            margin: 0 0 5px;
        }

        p {
            margin: 2px 0;
        }

        .header {
            border-bottom: 2px solid #159A8A;
            padding-bottom: 6px;
            margin-bottom: 7px;
        }

        .muted {
            color: #607382;
            font-size: 7.5px;
        }

        .top-table,
        .medicaments,
        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }

        .top-table td {
            vertical-align: top;
            padding: 2px 5px 5px 0;
        }

        .patient {
            width: 67%;
        }

        .qr {
            width: 33%;
            text-align: center;
            border-left: 1px solid #d9e2e8;
            padding-left: 8px !important;
        }

        .info {
            border: 1px solid #d9e2e8;
            padding: 6px;
            margin-bottom: 6px;
        }

        .code {
            font-size: 8px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .medicaments {
            table-layout: fixed;
            margin-top: 4px;
        }

        .medicaments th,
        .medicaments td {
            border: 1px solid #d9e2e8;
            padding: 4px;
            vertical-align: top;
            word-wrap: break-word;
        }

        .medicaments th {
            background: #edf5f5;
            color: #0B4F6C;
            font-size: 7.5px;
        }

        .medicaments td {
            font-size: 7.5px;
        }

        .medicaments tr {
            page-break-inside: avoid;
        }

        .col-med { width: 29%; }
        .col-poso { width: 36%; }
        .col-qte { width: 13%; }
        .col-duree { width: 22%; }

        .footer {
            border-top: 1px solid #d9e2e8;
            margin-top: 8px;
            padding-top: 5px;
            font-size: 7px;
            color: #607382;
        }

        .block {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>MediLink — Ordonnance médicale</h1>
        <p class="muted">
            Prescription numérique · Document destiné au patient et à la pharmacie
        </p>
    </div>

    <table class="top-table">
        <tr>
            <td class="patient">
                <div class="info">
                    <h2>INFORMATIONS DU PATIENT</h2>

                    <p>
                        <strong>Nom :</strong>
                        {{ $ordonnance->dossier->nom_complet }}
                    </p>

                    <p>
                        <strong>N° dossier :</strong>
                        {{ $ordonnance->dossier->numero_dossier }}
                    </p>

                    <p>
                        <strong>Ordonnance n° :</strong>
                        {{ $ordonnance->id }}
                    </p>

                    <p>
                        <strong>Date :</strong>
                        {{ $ordonnance->created_at->format('d/m/Y à H:i') }}
                    </p>
                </div>

                <div class="info">
                    <h2>PROFESSIONNEL PRESCRIPTEUR</h2>

                    <p>
                        <strong>Nom :</strong>
                        {{ $ordonnance->soignant->name }}
                    </p>

                    <p>
                        <strong>Type :</strong>
                        {{ $ordonnance->type === 'renouvelable'
                            ? 'Renouvelable'
                            : 'Simple' }}
                    </p>

                    @if ($ordonnance->type === 'renouvelable')
                        <p>
                            <strong>Renouvellements autorisés :</strong>
                            {{ $ordonnance->renouvellements_max }}
                        </p>

                        <p>
                            <strong>Délai minimal :</strong>
                            {{ $ordonnance->delai_min_renouvellement_jours }} jour(s)
                        </p>
                    @endif
                </div>
            </td>

            <td class="qr">
                <h2>CODE DE VÉRIFICATION</h2>

                <p class="code">{{ $ordonnance->code_unique }}</p>

                <img
                    src="{{ $qrCodeDataUri }}"
                    width="85"
                    height="85"
                    alt="QR code de l'ordonnance"
                >

                <p class="muted">
                    Code à présenter en pharmacie.
                </p>
            </td>
        </tr>
    </table>

    <div class="block">
        <h2>MÉDICAMENTS PRESCRITS</h2>

        <table class="medicaments">
            <thead>
                <tr>
                    <th class="col-med">Médicament</th>
                    <th class="col-poso">Posologie et instructions</th>
                    <th class="col-qte">Quantité</th>
                    <th class="col-duree">Durée</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($ordonnance->medicaments as $medicament)
                    <tr>
                        <td>
                            <strong>{{ $medicament->nom }}</strong>

                            <br>
                            {{ $medicament->forme }}
                            {{ $medicament->dosage }}
                        </td>

                        <td>
                            {{ $medicament->pivot->posologie }}

                            @if ($medicament->pivot->instructions)
                                <br>
                                {{ $medicament->pivot->instructions }}
                            @endif
                        </td>

                        <td>
                            {{ $medicament->pivot->quantite_prescrite }}
                            {{ $medicament->unite }}
                        </td>

                        <td>
                            {{ $medicament->pivot->duree_jours
                                ? $medicament->pivot->duree_jours . ' jour(s)'
                                : 'Non précisée' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="footer">
        Document généré par MediLink.
        Le code est suivi par le système de délivrance de médicaments.
        Les notes internes du personnel soignant ne figurent pas sur cette ordonnance.
    </div>
</body>
</html>