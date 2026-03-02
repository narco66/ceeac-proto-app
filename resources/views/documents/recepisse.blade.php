<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Récépissé</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; font-size: 11pt; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #007bff; padding-bottom: 20px; }
        .logo { width: 60px; height: 60px; }
        .title { font-weight: bold; font-size: 16pt; margin: 10px 0; color: #007bff; }
        .subtitle { font-size: 12pt; margin: 5px 0; }
        .content { margin: 30px 0; line-height: 1.8; }
        .info-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .info-table th, .info-table td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        .info-table th { background-color: #f8f9fa; font-weight: bold; }
        .footer { margin-top: 50px; border-top: 1px solid #ddd; padding-top: 20px; }
        .signature { text-align: right; margin-top: 30px; }
        .qr-code { text-align: center; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('images/logo-ceeac.png') }}" alt="Logo CEEAC" class="logo">
        <div class="title">RÉCÉPISSÉ DE DÉPÔT</div>
        <div class="subtitle">Direction du Protocole - Commission CEEAC</div>
    </div>

    <div class="content">
        <p><strong>N° {{ $numero }}</strong></p>
        <p><strong>Date :</strong> {{ $date }}</p>

        <p>La Direction du Protocole de la Commission de la CEEAC accuse réception de la demande suivante :</p>

        <table class="info-table">
            <tr>
                <th>Numéro de demande</th>
                <td>{{ $demande->numero_demande }}</td>
            </tr>
            <tr>
                <th>Type de demande</th>
                <td>{{ ucfirst(str_replace('_', ' ', $demande->type_demande)) }}</td>
            </tr>
            @if($demande->sous_type_demande)
            <tr>
                <th>Sous-type</th>
                <td>{{ ucfirst(str_replace('_', ' ', $demande->sous_type_demande)) }}</td>
            </tr>
            @endif
            <tr>
                <th>Objet</th>
                <td>{{ $demande->objet }}</td>
            </tr>
            <tr>
                <th>Date de soumission</th>
                <td>{{ $demande->date_soumission->format('d/m/Y à H:i') }}</td>
            </tr>
            <tr>
                <th>Priorité</th>
                <td>{{ ucfirst($demande->priorite) }}</td>
            </tr>
        </table>

        <p><strong>Demandeur :</strong></p>
        <table class="info-table">
            <tr>
                <th>Nom complet</th>
                <td>{{ $fonctionnaire->nom_complet }}</td>
            </tr>
            <tr>
                <th>Matricule</th>
                <td>{{ $fonctionnaire->matricule }}</td>
            </tr>
            <tr>
                <th>Poste</th>
                <td>{{ $fonctionnaire->poste }}</td>
            </tr>
            <tr>
                <th>Direction</th>
                <td>{{ $fonctionnaire->direction }}</td>
            </tr>
        </table>

        @if($ayantsDroit->count() > 0)
        <p><strong>Ayants droit concernés :</strong></p>
        <table class="info-table">
            <tr>
                <th>Nom complet</th>
                <th>Lien de parenté</th>
                <th>Date de naissance</th>
            </tr>
            @foreach($ayantsDroit as $ayant)
            <tr>
                <td>{{ $ayant->nom_complet }}</td>
                <td>{{ ucfirst($ayant->lien_parente) }}</td>
                <td>{{ $ayant->date_naissance->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </table>
        @endif

        <p><strong>Statut :</strong> Demande reçue et en cours de traitement</p>

        <p>Ce récépissé atteste que votre demande a été enregistrée dans le système CEEAC-PROTO-APP et qu'elle suit le processus de validation réglementaire.</p>

        <p><strong>Prochaines étapes :</strong></p>
        <ul>
            <li>Validation par l'Agent du Protocole</li>
            <li>Validation par le Chef de Service du Protocole</li>
            <li>Génération des documents officiels</li>
            <li>Notification de finalisation</li>
        </ul>
    </div>

    <div class="qr-code">
        <p><strong>Code de suivi :</strong> {{ $demande->numero_demande }}</p>
        <!-- QR Code sera généré ici -->
    </div>

    <div class="footer">
        <p><strong>Important :</strong> Conservez ce récépissé pour tout suivi ultérieur de votre demande.</p>
        <p>Pour toute information complémentaire, veuillez contacter la Direction du Protocole.</p>

        <div class="signature">
            <p>Le Chef de Service du Protocole</p>
            <br><br>
            <p>_________________________</p>
            <p>Signature et cachet</p>
        </div>
    </div>
</body>
</html>
