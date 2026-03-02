<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Services | Autorisations</title>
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
        <h1><i class="fas fa-shield-alt me-2"></i>Autorisations</h1>
        <p class="text-muted">Demandes d’autorisations spéciales pour missions et déplacements officiels.</p>
    </div>
    <div class="card mb-4">
        <div class="card-body">
            <h5>Ce qu’il faut préparer</h5>
            <ul class="mb-3">
                <li>Lettre ou note verbale indiquant l’objet de la mission.</li>
                <li>Pièces justificatives liées au déplacement ou à l’événement.</li>
            </ul>
            <h5>Etapes</h5>
            <p>Déposez votre demande d’autorisation sur la plateforme, joignez les justificatifs et suivez les validations en ligne.</p>
            <a href="{{ route('login') }}" class="btn btn-primary">Accéder à la plateforme</a>
        </div>
    </div>
</div>
</body>
</html>
