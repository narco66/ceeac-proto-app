<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>419 — Session expirée · {{ config('app.name', 'CEEAC Proto') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f0f4f8; min-height: 100vh; display: flex; align-items: center; }
        .error-card { max-width: 520px; width: 100%; }
        .error-code { font-size: 6rem; font-weight: 800; color: #dee2e6; line-height: 1; }
        .icon-circle {
            width: 80px; height: 80px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            background: #e2d9f3; color: #6f42c1; font-size: 2rem;
            margin: 0 auto 1rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="error-card mx-auto">
            <div class="card shadow border-0 rounded-4 text-center p-5">

                <div class="icon-circle">
                    <i class="fas fa-clock"></i>
                </div>

                <div class="error-code mb-2">419</div>

                <h1 class="h4 fw-bold mb-2">Session expirée</h1>
                <p class="text-muted mb-4">
                    Votre session a expiré ou le jeton de sécurité est invalide.
                    Veuillez rafraîchir la page et réessayer.
                </p>

                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <button onclick="window.location.reload()" class="btn btn-outline-secondary">
                        <i class="fas fa-redo me-2"></i>Rafraîchir la page
                    </button>
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">
                            <i class="fas fa-home me-2"></i>Tableau de bord
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>Se connecter
                        </a>
                    @endauth
                </div>

            </div>

            <p class="text-center text-muted small mt-3">
                <img src="{{ asset('images/logo-ceeac.png') }}" alt="CEEAC" height="24" onerror="this.style.display='none'">
                {{ config('app.name') }}
            </p>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
