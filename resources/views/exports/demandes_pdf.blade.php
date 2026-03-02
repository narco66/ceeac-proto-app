<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Rapport des demandes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        .subtitle {
            font-size: 14px;
            color: #666;
        }
        .info {
            margin-bottom: 20px;
            padding: 10px;
            background-color: #f8f9fa;
            border-left: 4px solid #007bff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">RAPPORT DES DEMANDES</div>
        <div class="subtitle">Commission de la CEEAC - Direction du Protocole</div>
    </div>

    <div class="info">
        <strong>Date de génération :</strong> {{ date('d/m/Y à H:i') }}<br>
        <strong>Nombre de demandes :</strong> {{ $demandes->count() }}
    </div>

    <table>
        <thead>
            <tr>
                <th>N° Demande</th>
                <th>Fonctionnaire</th>
                <th>Type</th>
                <th>Objet</th>
                <th>Statut</th>
                <th>Priorité</th>
                <th>Date soumission</th>
            </tr>
        </thead>
        <tbody>
            @foreach($demandes as $demande)
            <tr>
                <td>{{ $demande->numero_demande }}</td>
                <td>{{ $demande->fonctionnaire->nom_complet }}</td>
                <td>{{ ucfirst(str_replace('_', ' ', $demande->type_demande)) }}</td>
                <td>{{ Str::limit($demande->objet, 40) }}</td>
                <td>{{ ucfirst($demande->statut) }}</td>
                <td>{{ ucfirst($demande->priorite) }}</td>
                <td>{{ $demande->date_soumission ? $demande->date_soumission->format('d/m/Y') : '' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Document généré automatiquement par CEEAC-PROTO-APP</p>
        <p>© {{ date('Y') }} Commission de la CEEAC - Tous droits réservés</p>
    </div>
</body>
</html>
