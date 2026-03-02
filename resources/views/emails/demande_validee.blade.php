<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Demande validée</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background-color: white; padding: 20px; border-radius: 5px; }
        .header { background-color: #28a745; color: white; padding: 20px; text-align: center; border-radius: 5px 5px 0 0; }
        .content { padding: 20px; }
        .footer { background-color: #f8f9fa; padding: 15px; text-align: center; border-radius: 0 0 5px 5px; }
        .btn { display: inline-block; padding: 10px 20px; background-color: #28a745; color: white; text-decoration: none; border-radius: 5px; }
        .info-box { background-color: #d4edda; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #28a745; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>CEEAC-PROTO-APP</h1>
            <p>Demande validée avec succès</p>
        </div>

        <div class="content">
            <p>Bonjour {{ $demande->fonctionnaire->nom_complet }},</p>

            <p>Nous avons le plaisir de vous informer que votre demande a été validée avec succès :</p>

            <div class="info-box">
                <strong>Numéro de demande :</strong> {{ $demande->numero_demande }}<br>
                <strong>Type :</strong> {{ ucfirst(str_replace('_', ' ', $demande->type_demande)) }}<br>
                <strong>Objet :</strong> {{ $demande->objet }}<br>
                <strong>Date de validation :</strong> {{ $demande->date_traitement->format('d/m/Y à H:i') }}
            </div>

            <p>Vous pouvez maintenant télécharger les documents officiels générés pour cette demande.</p>

            <p style="text-align: center;">
                <a href="{{ route('demandes.show', $demande) }}" class="btn">Voir ma demande</a>
            </p>
        </div>

        <div class="footer">
            <p>Cet email a été envoyé automatiquement par CEEAC-PROTO-APP</p>
            <p>Commission de la CEEAC - Direction du Protocole</p>
        </div>
    </div>
</body>
</html>
