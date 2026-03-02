<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Note Verbale</title>
    <style>
        body { font-family: 'Times New Roman', serif; margin: 40px; font-size: 12pt; color: #000; }
        .header { text-align: center; line-height: 1.3; margin-bottom: 15px; }
        .header-logo { width: 70px; height: 70px; object-fit: contain; margin-bottom: 8px; }
        .header .line { font-size: 11pt; }
        .header .sigle { font-weight: bold; letter-spacing: 2px; font-size: 14pt; margin: 4px 0; }
        .header .commission { font-style: italic; font-size: 12pt; margin-bottom: 6px; }
        .reference { text-align: right; margin: 10px 0 25px; font-size: 11pt; }
        .title { text-align: center; font-weight: bold; font-size: 14pt; margin-bottom: 18px; }
        .title .numero { display: block; margin-top: 4px; font-size: 12pt; }
        .content { text-align: justify; line-height: 1.7; }
        .section { margin-bottom: 16px; }
        .list-ayants { margin: 10px 0 5px 22px; padding: 0; }
        .list-ayants li { margin-bottom: 8px; }
        .destinataire { text-align: center; margin-top: 28px; font-weight: bold; text-transform: uppercase; }
        .footer { text-align: center; margin-top: 40px; font-size: 10pt; border-top: 1px solid #000; padding-top: 10px; }
    </style>
</head>
<body>
    @php
        $typeLibelle = ucfirst(str_replace('_', ' ', $demande->sous_type_demande ?? $demande->type_demande));
        $anneeDocument = $demande->date_soumission?->format('Y') ?? date('Y');
        $sequence = str_pad($demande->id ?? 1, 3, '0', STR_PAD_LEFT);
        $numeroAffiche = "{$sequence}/CEEAC/COM/{$anneeDocument}";
    @endphp

    <div class="header">
        <img src="{{ public_path('images/logo-ceeac.png') }}" alt="Logo CEEAC-ECCAS" class="header-logo">
        <div class="line">COMMUNAUTÉ ÉCONOMIQUE DES ÉTATS DE L'AFRIQUE CENTRALE · COMUNIDADE ECONOMICA DOS ESTADOS DA AFRICA CENTRAL</div>
        <div class="sigle">CEEAC</div>
        <div class="commission">La Commission</div>
        <div class="line">ECONOMIC COMMUNITY OF CENTRAL AFRICAN STATES · COMUNIDAD ECONOMICA DE LOS ESTADOS DEL AFRICA CENTRAL</div>
        <div class="sigle">ECCAS</div>
    </div>

    <div class="reference">
        Libreville, le {{ now()->locale('fr')->translatedFormat('d F Y') }}
    </div>

    <div class="title">
        NOTE VERBALE
        <span class="numero">N° {{ $numeroAffiche }}</span>
    </div>

    <div class="content">
        <p class="section">
            La Commission de la Communauté Économique des États de l'Afrique Centrale (CEEAC) présente ses compliments au
            Ministère des Affaires Étrangères et a l'honneur de solliciter {{ strtolower($demande->objet) }} en faveur de
            {{ $fonctionnaire->nom_complet }}, {{ $fonctionnaire->poste }} à la Commission de la CEEAC.
        </p>

        @if($ayantsDroit->count() > 0)
        <p class="section">
            La famille de {{ $fonctionnaire->nom_complet }} est composée des personnes suivantes :
        </p>
        <ol class="list-ayants">
            @foreach($ayantsDroit as $ayant)
            <li>
                <strong>{{ $ayant->nom_complet }}</strong>
                - {{ ucfirst($ayant->lien_parente) }}
                @if($ayant->date_naissance)
                , né(e) le {{ $ayant->date_naissance->format('d/m/Y') }}
                @endif
            </li>
            @endforeach
        </ol>
        @endif

        @if($demande->description)
        <p class="section"><strong>Précisions :</strong> {{ $demande->description }}</p>
        @endif

        <p class="section">
            La Commission de la Communauté Économique des États de l'Afrique Centrale remercie d'avance le Ministère des Affaires
            Étrangères pour les dispositions protocolaires et administratives qu'il voudra bien prendre et saisit cette occasion
            pour lui renouveler les assurances de sa haute considération.
        </p>
    </div>

    <div class="destinataire">
        MINISTÈRE DES AFFAIRES ÉTRANGÈRES ET DE LA FRANCOPHONIE DE LA RÉPUBLIQUE GABONAISE - LIBREVILLE -
    </div>

    <div class="footer">
        BP. 2112 Libreville – GABON – Tél. : (+241) 44 47 31, (+241) 44 47 34 – Email : commission@ceeac-eccas.org
    </div>
</body>
</html>
