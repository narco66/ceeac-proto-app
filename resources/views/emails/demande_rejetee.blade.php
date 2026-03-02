<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Demande rejetée</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 20px; background-color: #f5f5f5; }
        .container { max-width: 600px; margin: 0 auto; background-color: white; padding: 20px; border-radius: 5px; }
        .header { background-color: #12263f; color: white; padding: 20px 20px 16px; text-align: center; border-radius: 5px 5px 0 0; }
        .header-logo { width: 56px; height: 56px; object-fit: contain; display: block; margin: 0 auto 10px; }
        .header-org { font-size: 11px; color: rgba(255,255,255,.55); letter-spacing: .06em; text-transform: uppercase; margin: 0 0 6px; }
        .header-app { font-size: 15px; font-weight: 700; letter-spacing: .04em; color: #fff; margin: 0 0 4px; }
        .header-desc { font-size: 12px; color: rgba(255,255,255,.65); margin: 0; }
        .content { padding: 20px; }
        .footer { background-color: #f8f9fa; padding: 15px; text-align: center; border-radius: 0 0 5px 5px; }
        .btn { display: inline-block; padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px; }
        .info-box { background-color: #f8d7da; padding: 15px; border-radius: 5px; margin: 15px 0; border-left: 4px solid #dc3545; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="{{ asset('images/logo-ceeac.png') }}" alt="CEEAC" class="header-logo">
            <p class="header-org">CEEAC · ECCAS — La Commission</p>
            <p class="header-app">Système de Gestion du Protocole</p>
            <p class="header-desc">Demande rejetée</p>
        </div>

        <div class="content">
            <p>Bonjour {{ $demande->fonctionnaire->nom_complet }},</p>

            <p>Nous regrettons de vous informer que votre demande a été rejetée :</p>

            <div class="info-box">
                <strong>Numéro de demande :</strong> {{ $demande->numero_demande }}<br>
                <strong>Type :</strong> {{ ucfirst(str_replace('_', ' ', $demande->type_demande)) }}<br>
                <strong>Objet :</strong> {{ $demande->objet }}<br>
                <strong>Date de rejet :</strong> {{ $validation->date_validation->format('d/m/Y à H:i') }}<br>
                <strong>Motif du rejet :</strong> {{ $validation->motif_rejet }}
            </div>

            <p>Vous pouvez créer une nouvelle demande en tenant compte des observations mentionnées.</p>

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
