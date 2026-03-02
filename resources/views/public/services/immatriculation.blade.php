<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Services | Immatriculation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-light bg-light mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('images/logo-ceeac.png') }}" alt="CEEAC" height="32" class="me-2">
            CEEAC-PROTO-APP
        </a>
    </div>
</nav>
<div class="container py-4">
    <div class="mb-4">
        <h1><i class="fas fa-car-side me-2"></i>Immatriculation</h1>
        <p class="text-muted">Démarches d’immatriculation des véhicules diplomatiques ou de service.</p>
    </div>
    <div class="card mb-4">
        <div class="card-body">
            <h5>Documents requis</h5>
            <ul class="mb-3">
                <li>Note verbale ou justificatif de mission.</li>
                <li>Facture/contrat du véhicule et documents d’importation.</li>
            </ul>
            <h5>Procédure</h5>
            <p>Créez une demande d’immatriculation, joignez les pièces justificatives et suivez les étapes en ligne jusqu’à la délivrance.</p>
            <a href="{{ route('login') }}" class="btn btn-primary">Accéder à la plateforme</a>
        </div>
    </div>
</div>
</body>
</html>
