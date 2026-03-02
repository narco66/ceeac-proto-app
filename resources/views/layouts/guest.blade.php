<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CEEAC Proto') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ceeac.png') }}">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --ceeac-navy:  #12263f;
            --ceeac-blue:  #0d6efd;
            --ceeac-gold:  #c8a951;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--ceeac-navy) 0%, #1a3a5c 60%, #0d6efd22 100%);
            display: flex;
            align-items: center;
            font-family: 'Figtree', 'Segoe UI', sans-serif;
        }

        /* ── Panneau gauche (branding) ── */
        .auth-branding {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.5rem;
            color: #fff;
            text-align: center;
        }

        .auth-branding .org-name {
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: #fff;
            margin-top: 1.25rem;
            line-height: 1.3;
        }

        .auth-branding .org-subtitle {
            font-size: .78rem;
            color: rgba(255,255,255,.55);
            margin-top: .4rem;
            letter-spacing: .04em;
            font-style: italic;
        }

        .auth-branding .org-full-name {
            font-size: .75rem;
            color: rgba(255,255,255,.7);
            margin-top: 1rem;
            line-height: 1.6;
            max-width: 240px;
        }

        .auth-branding .divider {
            width: 40px;
            height: 2px;
            background: var(--ceeac-gold);
            margin: 1rem auto;
            border-radius: 2px;
        }

        /* ── Card formulaire ── */
        .auth-card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 20px 60px rgba(0,0,0,.35);
            overflow: hidden;
        }

        .auth-card-header {
            background: var(--ceeac-navy);
            color: #fff;
            padding: 1.5rem 2rem 1.25rem;
            text-align: center;
        }

        .auth-card-header .app-title {
            font-size: 1rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: rgba(255,255,255,.9);
        }

        .auth-card-header .app-desc {
            font-size: .72rem;
            color: rgba(255,255,255,.5);
            margin-top: .25rem;
        }

        .auth-card-body {
            padding: 2rem;
        }

        .auth-footer {
            text-align: center;
            font-size: .7rem;
            color: rgba(255,255,255,.35);
            margin-top: 1.5rem;
        }

        /* Séparateur vertical sur desktop */
        @media (min-width: 768px) {
            .auth-branding {
                border-right: 1px solid rgba(255,255,255,.08);
                min-height: 420px;
            }
        }
    </style>
</head>
<body>

<div class="container" style="max-width: 860px;">
    <div class="row g-0 auth-card">

        {{-- ── Panneau gauche : logo & identité institutionnelle ── --}}
        <div class="col-md-5 auth-branding" style="background: var(--ceeac-navy);">

            <img src="{{ asset('images/logo-ceeac.png') }}"
                 alt="Logo officiel CEEAC-ECCAS"
                 width="110"
                 height="110"
                 style="object-fit:contain;filter:drop-shadow(0 4px 12px rgba(0,0,0,.5));">

            <div class="org-name">CEEAC · ECCAS</div>
            <div class="org-subtitle">La Commission</div>

            <div class="divider"></div>

            <div class="org-full-name">
                Communauté Économique<br>
                des États de l'Afrique Centrale<br>
                <span style="color:rgba(255,255,255,.4);font-size:.68rem;">
                    Economic Community of<br>Central African States
                </span>
            </div>

        </div>

        {{-- ── Panneau droit : formulaire ── --}}
        <div class="col-md-7 d-flex flex-column">

            <div class="auth-card-header">
                <div class="app-title">{{ config('app.name', 'CEEAC Proto') }}</div>
                <div class="app-desc">Système de gestion des actes de protocole</div>
            </div>

            <div class="auth-card-body flex-grow-1">
                {{ $slot }}
            </div>

        </div>
    </div>

    <p class="auth-footer">
        &copy; {{ date('Y') }} CEEAC-ECCAS · Direction du Protocole · Tous droits réservés
    </p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
