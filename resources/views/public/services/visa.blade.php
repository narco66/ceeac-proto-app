<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Services | Demande de visa</title>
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
        <h1><i class="fas fa-passport me-2"></i>Demande de visa</h1>
        <p class="text-muted">Visas diplomatiques et de courtoisie pour les missions officielles.</p>
    </div>
    <div class="card mb-4">
        <div class="card-body">
            <h5>Conditions</h5>
            <ul class="mb-3">
                <li>Note verbale ou lettre officielle de la mission.</li>
                <li>Passeport en cours de validité.</li>
                <li>Formulaire dûment rempli et signé.</li>
            </ul>
            <h5>Comment procéder ?</h5>
            <p>Connectez-vous à la plateforme, créez une demande de visa et joignez les pièces requises. Vous pourrez suivre l’avancement en temps réel.</p>
            <a href="{{ route('login') }}" class="btn btn-primary">Accéder à la plateforme</a>
        </div>
    </div>
</div>
</body>
</html>
