<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CEEAC-PROTO-APP - Gestion des Actes Administratifs</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-ceeac.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --accent-color: #20c997;
            --dark-color: #212529;
            --light-color: #f8f9fa;
            --gradient-primary: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%);
            --gradient-secondary: linear-gradient(135deg, #20c997 0%, #0d7050 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Figtree', sans-serif;
            line-height: 1.6;
            color: var(--dark-color);
            overflow-x: hidden;
        }

        /* Header */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .navbar.scrolled {
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            color: var(--dark-color) !important;
            transition: color 0.3s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--primary-color) !important;
        }

        /* Hero Section */
        .hero {
            background: var(--gradient-primary);
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><defs><pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M 40 0 L 0 0 0 40" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="1"/></pattern></defs><rect width="100%" height="100%" fill="url(%23grid)"/></svg>');
            opacity: 0.3;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 1.5rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }

        .hero p {
            font-size: 1.25rem;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 2rem;
            line-height: 1.8;
        }

        .btn-hero {
            background: var(--gradient-secondary);
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            color: white;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-hero:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.3);
            color: white;
        }

        .hero-image {
            position: relative;
        }

        .hero-image img {
            max-width: 100%;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        /* Features Section */
        .features {
            padding: 100px 0;
            background: var(--light-color);
        }

        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 1rem;
        }

        .section-title p {
            font-size: 1.1rem;
            color: var(--secondary-color);
            max-width: 600px;
            margin: 0 auto;
        }

        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            text-align: center;
            transition: all 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.05);
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .feature-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2rem;
            color: white;
        }

        .feature-card h4 {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 15px;
        }

        .feature-card p {
            color: var(--secondary-color);
            line-height: 1.6;
        }

        /* Process Section */
        .process {
            padding: 100px 0;
            background: white;
        }

        .process-step {
            text-align: center;
            position: relative;
            padding: 30px 20px;
        }

        .process-step::after {
            content: '';
            position: absolute;
            top: 50%;
            right: -50%;
            width: 100%;
            height: 2px;
            background: var(--primary-color);
            transform: translateY(-50%);
            z-index: 1;
        }

        .process-step:last-child::after {
            display: none;
        }

        .process-number {
            width: 60px;
            height: 60px;
            background: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            position: relative;
            z-index: 2;
        }

        .process-step h5 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 10px;
        }

        .process-step p {
            color: var(--secondary-color);
            font-size: 0.9rem;
        }

        /* Stats Section */
        .stats {
            padding: 80px 0;
            background: var(--gradient-primary);
            color: white;
        }

        .stat-item {
            text-align: center;
            padding: 20px;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 10px;
            display: block;
        }

        .stat-label {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* About Section */
        .about {
            padding: 100px 0;
            background: var(--light-color);
        }

        .about-content {
            display: flex;
            align-items: center;
            gap: 60px;
        }

        .about-text h3 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 25px;
        }

        .about-text p {
            color: var(--secondary-color);
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .about-features {
            list-style: none;
            padding: 0;
        }

        .about-features li {
            padding: 10px 0;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .about-features li i {
            color: var(--accent-color);
            font-size: 1.2rem;
        }

        /* Footer */
        .footer {
            background: var(--dark-color);
            color: white;
            padding: 60px 0 30px;
        }

        .footer h5 {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 20px;
        }

        .footer p, .footer a {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            line-height: 1.8;
        }

        .footer a:hover {
            color: white;
        }

        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 40px;
            padding-top: 30px;
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .hero p {
                font-size: 1.1rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .process-step::after {
                display: none;
            }

            .about-content {
                flex-direction: column;
                gap: 40px;
            }

            .stat-number {
                font-size: 2.5rem;
            }
        }

        /* Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease;
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Floating elements */
        .floating {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }

        /* Particles background */
        .particles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }

        .particle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: particle-float 6s linear infinite;
        }

        @keyframes particle-float {
            0% {
                transform: translateY(100vh) rotate(0deg);
                opacity: 0;
            }
            10% {
                opacity: 1;
            }
            90% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100px) rotate(360deg);
                opacity: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#hero">
                <img src="{{ asset('images/logo-ceeac.png') }}" alt="Logo CEEAC-ECCAS" height="38" style="object-fit:contain;">
                <span class="d-flex flex-column lh-1">
                    <span style="font-size:.95rem;font-weight:700;">CEEAC · ECCAS</span>
                    <span style="font-size:.6rem;font-weight:400;color:#6c757d;text-transform:uppercase;letter-spacing:.05em;">Protocole</span>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#hero">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Fonctionnalités</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#process">Processus</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">À propos</a>
                    </li>
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item">
                                <a class="nav-link" href="{{ url('/dashboard') }}">Tableau de bord</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link btn btn-primary text-white px-4 ms-2" href="{{ route('login') }}">
                                    <i class="fas fa-sign-in-alt me-1"></i>
                                    Se connecter
                                </a>
                            </li>
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="hero" class="hero">
        <div class="particles"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="hero-content" data-aos="fade-right">
                        <div class="mb-4 d-flex align-items-center gap-3">
                            <img src="{{ asset('images/logo-ceeac.png') }}" alt="Logo officiel CEEAC-ECCAS" height="70" style="object-fit:contain;filter:drop-shadow(0 4px 16px rgba(0,0,0,.4));">
                            <div class="text-start">
                                <div style="font-size:.85rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.9);">CEEAC · ECCAS</div>
                                <div style="font-size:.68rem;color:rgba(255,255,255,.55);font-style:italic;">La Commission</div>
                            </div>
                        </div>
                        <h1>Gestion Moderne des Actes Administratifs</h1>
                        <p>
                            Plateforme numérique dédiée aux fonctionnaires de la CEEAC pour la gestion
                            dématérialisée des demandes administratives du Protocole. Simplifiez vos
                            démarches avec notre solution sécurisée et intuitive.
                        </p>
                        <div class="d-flex gap-3 flex-wrap">
                            @if (Route::has('login'))
                                @auth
                                    <a href="{{ url('/dashboard') }}" class="btn-hero">
                                        <i class="fas fa-tachometer-alt me-2"></i>
                                        Accéder au tableau de bord
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="btn-hero">
                                        <i class="fas fa-sign-in-alt me-2"></i>
                                        Se connecter
                                    </a>
                                @endauth
                            @endif
                            <a href="#features" class="btn btn-outline-light btn-lg">
                                <i class="fas fa-info-circle me-2"></i>
                                En savoir plus
                            </a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image" data-aos="fade-left">
                        <div class="floating">
                            <div class="bg-white rounded-4 p-4 shadow-lg">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary rounded-circle p-3 me-3">
                                        <i class="fas fa-file-alt text-white"></i>
                                    </div>
                                    <div>
                                        <h6 class="mb-0">Nouvelle Demande</h6>
                                        <small class="text-muted">Visa diplomatique</small>
                                    </div>
                                </div>
                                <div class="progress mb-3">
                                    <div class="progress-bar bg-success" style="width: 75%"></div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="badge bg-primary">En validation</span>
                                    <small class="text-muted">2/3 étapes</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services grand public -->
    <section id="services" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Services</h2>
                <p class="text-muted">Accès rapide aux principales démarches du protocole</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <div class="display-6 text-primary mb-3"><i class="fas fa-passport"></i></div>
                            <h5 class="card-title">Demandes de visa</h5>
                            <p class="card-text text-muted">Soumettre et suivre vos demandes de visas diplomatiques ou de courtoisie.</p>
                            <a href="{{ route('services.visa') }}" class="btn btn-outline-primary">En savoir plus</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <div class="display-6 text-primary mb-3"><i class="fas fa-id-card"></i></div>
                            <h5 class="card-title">Cartes diplomatiques</h5>
                            <p class="card-text text-muted">Gestion des cartes diplomatiques pour les membres et leurs ayants droit.</p>
                            <a href="{{ route('services.cartes') }}" class="btn btn-outline-primary">En savoir plus</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <div class="display-6 text-primary mb-3"><i class="fas fa-shield-alt"></i></div>
                            <h5 class="card-title">Autorisations</h5>
                            <p class="card-text text-muted">Demandes d’autorisations spéciales pour les missions protocolaires.</p>
                            <a href="{{ route('services.autorisations') }}" class="btn btn-outline-primary">En savoir plus</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <div class="display-6 text-primary mb-3"><i class="fas fa-gift"></i></div>
                            <h5 class="card-title">Franchises</h5>
                            <p class="card-text text-muted">Suivi des demandes de franchise douanière et des exonérations associées.</p>
                            <a href="{{ route('services.franchises') }}" class="btn btn-outline-primary">En savoir plus</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body text-center">
                            <div class="display-6 text-primary mb-3"><i class="fas fa-car-side"></i></div>
                            <h5 class="card-title">Immatriculation</h5>
                            <p class="card-text text-muted">Démarches d’immatriculation des véhicules de service ou diplomatiques.</p>
                            <a href="{{ route('services.immatriculation') }}" class="btn btn-outline-primary">En savoir plus</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="features">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Fonctionnalités Principales</h2>
                <p>
                    Découvrez les outils puissants qui simplifient la gestion
                    de vos demandes administratives au quotidien.
                </p>
            </div>

            <div class="row g-4">
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h4>Gestion des Demandes</h4>
                        <p>
                            Créez, modifiez et suivez vos demandes de visa, cartes diplomatiques,
                            autorisations et franchises en toute simplicité.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-route"></i>
                        </div>
                        <h4>Workflow Intelligent</h4>
                        <p>
                            Processus de validation automatisé avec notifications
                            en temps réel à chaque étape de traitement.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-file-pdf"></i>
                        </div>
                        <h4>Documents Officiels</h4>
                        <p>
                            Génération automatique de notes verbales, lettres d'immigration
                            et récépissés conformes aux standards diplomatiques.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Gestion des Ayants Droit</h4>
                        <p>
                            Ajoutez et gérez les ayants droit de vos demandes
                            avec une interface simple et intuitive.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Sécurité Renforcée</h4>
                        <p>
                            Authentification sécurisée, chiffrement des données
                            et contrôle d'accès basé sur les rôles.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <h4>Rapports & Statistiques</h4>
                        <p>
                            Tableaux de bord analytiques et exports Excel/PDF
                            pour un suivi optimal des activités.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section id="process" class="process">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Processus de Traitement</h2>
                <p>
                    Un workflow simple et efficace pour traiter vos demandes
                    administratives en toute transparence.
                </p>
            </div>

            <div class="row">
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="process-step">
                        <div class="process-number">1</div>
                        <h5>Création</h5>
                        <p>Remplissez votre demande en ligne avec tous les documents nécessaires</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="process-step">
                        <div class="process-number">2</div>
                        <h5>Validation Agent</h5>
                        <p>Vérification initiale par l'agent du protocole</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="process-step">
                        <div class="process-number">3</div>
                        <h5>Validation Chef</h5>
                        <p>Approbation finale par le chef de service</p>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="process-step">
                        <div class="process-number">4</div>
                        <h5>Documents</h5>
                        <p>Génération automatique des documents officiels</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-item">
                        <span class="stat-number">500+</span>
                        <div class="stat-label">Fonctionnaires</div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-item">
                        <span class="stat-number">2,000+</span>
                        <div class="stat-label">Demandes traitées</div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item">
                        <span class="stat-number">95%</span>
                        <div class="stat-label">Satisfaction utilisateurs</div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-item">
                        <span class="stat-number">24/7</span>
                        <div class="stat-label">Disponibilité</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="about-text">
                        <h3>À propos de la CEEAC</h3>
                        <p>
                            La Communauté Économique des États de l'Afrique Centrale (CEEAC)
                            est une organisation d'intégration économique régionale créée en 1983.
                            Elle regroupe 11 États membres et œuvre pour l'intégration économique,
                            sociale et culturelle de l'Afrique Centrale.
                        </p>
                        <p>
                            La Direction du Protocole assure la gestion des actes administratifs
                            protocolaires au profit des fonctionnaires de la Commission et de
                            leurs ayants droit, facilitant ainsi leurs missions diplomatiques.
                        </p>
                        <ul class="about-features">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Processus 100% dématérialisé</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Traçabilité complète des demandes</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Notifications en temps réel</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Interface multi-plateforme</span>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="row g-4">
                        <div class="col-6">
                            <div class="feature-card text-center">
                                <div class="feature-icon bg-success">
                                    <i class="fas fa-passport"></i>
                                </div>
                                <h6>Visas</h6>
                                <p>Diplomatiques et de courtoisie</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="feature-card text-center">
                                <div class="feature-icon bg-warning">
                                    <i class="fas fa-id-card"></i>
                                </div>
                                <h6>Cartes</h6>
                                <p>Diplomatiques et de service</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="feature-card text-center">
                                <div class="feature-icon bg-info">
                                    <i class="fas fa-file-signature"></i>
                                </div>
                                <h6>Autorisations</h6>
                                <p>Entrée et sortie du territoire</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="feature-card text-center">
                                <div class="feature-icon bg-danger">
                                    <i class="fas fa-car"></i>
                                </div>
                                <h6>Véhicules</h6>
                                <p>Immatriculation et franchises</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <img src="{{ asset('images/logo-ceeac.png') }}" alt="Logo CEEAC-ECCAS" height="44" style="object-fit:contain;filter:drop-shadow(0 2px 8px rgba(0,0,0,.4));">
                        <div>
                            <div style="font-size:1rem;font-weight:700;color:#fff;">CEEAC · ECCAS</div>
                            <div style="font-size:.65rem;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.05em;">La Commission</div>
                        </div>
                    </div>
                    <p>
                        Plateforme digitale officielle de la Commission de la CEEAC
                        pour la gestion des actes administratifs du Protocole.
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-decoration-none">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-decoration-none">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-decoration-none">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="text-decoration-none">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <h5>Liens Utiles</h5>
                    <ul class="list-unstyled">
                        <li><a href="#features">Fonctionnalités</a></li>
                        <li><a href="#process">Processus</a></li>
                        <li><a href="#about">À propos</a></li>
                        <li><a href="{{ route('login') }}">Se connecter</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>Services</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Demandes de visa</a></li>
                        <li><a href="#">Cartes diplomatiques</a></li>
                        <li><a href="#">Autorisations</a></li>
                        <li><a href="#">Franchises</a></li>
                        <li><a href="#">Immatriculation</a></li>
                    </ul>
                </div>

                <div class="col-lg-3 col-md-6">
                    <h5>Contact</h5>
                    <p>
                        <i class="fas fa-map-marker-alt me-2"></i>
                        Siège CEEAC, Libreville, Gabon
                    </p>
                    <p>
                        <i class="fas fa-phone me-2"></i>
                        +241 44 47 31 00
                    </p>
                    <p>
                        <i class="fas fa-envelope me-2"></i>
                        protocole@ceeac.int
                    </p>
                    <p>
                        <i class="fas fa-globe me-2"></i>
                        www.ceeac.int
                    </p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Commission de la CEEAC. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

    <script>
        // Initialize AOS
        AOS.init({
            duration: 1000,
            once: true
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Animated counter
        function animateCounter(element, target) {
            let current = 0;
            const increment = target / 100;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    current = target;
                    clearInterval(timer);
                }
                element.textContent = Math.floor(current);
            }, 20);
        }

        // Intersection Observer for counter animation
        const counters = document.querySelectorAll('.stat-number');
        const observerOptions = {
            threshold: 0.5,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = entry.target;
                    const value = parseInt(target.textContent.replace(/[^\d]/g, ''));
                    animateCounter(target, value);
                    observer.unobserve(target);
                }
            });
        }, observerOptions);

        counters.forEach(counter => {
            observer.observe(counter);
        });

        // Particle animation
        function createParticle() {
            const particle = document.createElement('div');
            particle.className = 'particle';

            const size = Math.random() * 5 + 2;
            const startX = Math.random() * window.innerWidth;
            const duration = Math.random() * 6 + 4;

            particle.style.width = size + 'px';
            particle.style.height = size + 'px';
            particle.style.left = startX + 'px';
            particle.style.animationDuration = duration + 's';

            document.querySelector('.particles').appendChild(particle);

            setTimeout(() => {
                particle.remove();
            }, duration * 1000);
        }

        // Create particles periodically
        setInterval(createParticle, 300);

        // Typing effect for hero title
        function typeWriter(element, text, speed = 100) {
            let i = 0;
            element.textContent = '';

            function type() {
                if (i < text.length) {
                    element.textContent += text.charAt(i);
                    i++;
                    setTimeout(type, speed);
                }
            }

            type();
        }

        // Initialize typing effect when page loads
        window.addEventListener('load', function() {
            const heroTitle = document.querySelector('.hero h1');
            if (heroTitle) {
                const originalText = heroTitle.textContent;
                typeWriter(heroTitle, originalText, 50);
            }
        });

        // Add loading animation
        document.addEventListener('DOMContentLoaded', function() {
            document.body.classList.add('loaded');
        });
    </script>
</body>
</html>
