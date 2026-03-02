<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Lettre Immigration</title>
    <style>
        body { font-family: 'Times New Roman', serif; margin: 0; padding: 20px; font-size: 12pt; }
        .header { text-align: center; margin-bottom: 30px; }
        .logo { width: 80px; height: 80px; }
        .title { font-weight: bold; font-size: 14pt; margin: 10px 0; }
        .subtitle { font-size: 11pt; margin: 5px 0; }
        .content { margin: 30px 0; line-height: 1.6; }
        .reference { text-align: right; margin-bottom: 20px; }
        .footer { margin-top: 50px; }
        .signature { text-align: right; margin-top: 50px; }
        .beneficiaires { margin: 20px 0; }
        .beneficiaire { margin: 10px 0; padding: 5px; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ public_path('images/logo-ceeac.png') }}" alt="Logo CEEAC" class="logo">
        <div class="title">COMMUNAUTÉ ÉCONOMIQUE DES ÉTATS DE L'AFRIQUE CENTRALE</div>
        <div class="subtitle">COMMISSION DE LA CEEAC</div>
        <div class="subtitle">DIRECTION DU PROTOCOLE</div>
    </div>

    <div class="reference">
        <strong>N° {{ $numero }}</strong><br>
        Libreville, le {{ $date }}
    </div>

    <div class="content">
        <p><strong>À</strong><br>
        Monsieur le Directeur Général<br>
        Direction Générale de l'Immigration<br>
        <strong>LIBREVILLE</strong></p>

        <p><strong>Objet :</strong> Demande d'{{ ucfirst(str_replace('_', ' ', $demande->sous_type_demande ?? $demande->type_demande)) }}</p>

        <p>Monsieur le Directeur Général,</p>

        <p>J'ai l'honneur de porter à votre connaissance que dans le cadre de l'exécution de ses missions, la Commission de la CEEAC sollicite votre haute bienveillance pour l'obtention d'une {{ ucfirst(str_replace('_', ' ', $demande->sous_type_demande ?? $demande->type_demande)) }} en faveur de :</p>

        <div class="beneficiaires">
            <div class="beneficiaire">
                <strong>Fonctionnaire :</strong> {{ $fonctionnaire->nom_complet }}<br>
                <strong>Poste :</strong> {{ $fonctionnaire->poste }}<br>
                <strong>Direction :</strong> {{ $fonctionnaire->direction }}<br>
                <strong>Matricule :</strong> {{ $fonctionnaire->matricule }}
            </div>

            @if($ayantsDroit->count() > 0)
            <p><strong>Ayants droit :</strong></p>
            @foreach($ayantsDroit as $ayant)
            <div class="beneficiaire">
                <strong>Nom :</strong> {{ $ayant->nom_complet }}<br>
                <strong>Lien de parenté :</strong> {{ ucfirst($ayant->lien_parente) }}<br>
                <strong>Date de naissance :</strong> {{ $ayant->date_naissance->format('d/m/Y') }}
            </div>
            @endforeach
            @endif
        </div>

        <p><strong>Motif :</strong> {{ $demande->objet }}</p>

        @if($demande->description)
        <p><strong>Détails :</strong> {{ $demande->description }}</p>
        @endif

        <p>En vous remerciant par avance de votre diligence habituelle, je vous prie d'agréer, Monsieur le Directeur Général, l'expression de ma haute considération.</p>
    </div>

    <div class="signature">
        <p>Le Chef de Service du Protocole</p>
        <br><br><br>
        <p>_________________________</p>
        <p>Signature et cachet</p>
    </div>
</body>
</html>
