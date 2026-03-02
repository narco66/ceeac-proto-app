<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Services | Cartes diplomatiques</title>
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
        <h1><i class="fas fa-id-card me-2"></i>Cartes diplomatiques</h1>
        <p class="text-muted">Demande et suivi des cartes diplomatiques pour les titulaires et leurs ayants droit.</p>
    </div>
    <div class="card mb-4">
        <div class="card-body">
            <h5>Documents requis</h5>
            <ul class="mb-3">
                <li>Note verbale ou justificatif de fonction.</li>
                <li>Copie du passeport et photo d’identité.</li>
                <li>Justificatifs pour les ayants droit, le cas échéant.</li>
            </ul>
            <h5>Procédure</h5>
            <p>Créez une demande de carte diplomatique dans la plateforme, ajoutez les documents nécessaires, puis suivez les étapes de validation.</p>
            <a href="{{ route('login') }}" class="btn btn-primary">Accéder à la plateforme</a>
        </div>
    </div>
</div>
</body>
</html>
