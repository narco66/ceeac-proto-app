<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Services | Franchises</title>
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
        <h1><i class="fas fa-gift me-2"></i>Franchises</h1>
        <p class="text-muted">Gestion des demandes de franchise douanière et des exonérations associées.</p>
    </div>
    <div class="card mb-4">
        <div class="card-body">
            <h5>Pièces usuelles</h5>
            <ul class="mb-3">
                <li>Note verbale détaillant la nature des biens.</li>
                <li>Factures ou descriptions des marchandises.</li>
            </ul>
            <h5>Processus</h5>
            <p>Soumettez votre demande de franchise via la plateforme, ajoutez les pièces nécessaires, et suivez l’avancement des validations.</p>
            <a href="{{ route('login') }}" class="btn btn-primary">Accéder à la plateforme</a>
        </div>
    </div>
</div>
</body>
</html>
