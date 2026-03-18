<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NATT BI - Gestion de Tontines</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2E7D32;
            --secondary-color: #4CAF50;
            --accent-color: #81C784;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 100px 0;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.5;
        }
        
        .hero-section h1 {
            font-weight: 700;
            font-size: 3.5rem;
            margin-bottom: 1rem;
        }
        
        .hero-section .lead {
            font-size: 1.5rem;
            opacity: 0.95;
        }
        
        .feature-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            font-size: 2rem;
            color: white;
        }
        
        .icon-green { background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); }
        .icon-blue { background: linear-gradient(135deg, #1976D2, #42A5F5); }
        .icon-purple { background: linear-gradient(135deg, #7B1FA2, #BA68C8); }
        .icon-orange { background: linear-gradient(135deg, #F57C00, #FFB74D); }
        
        .how-it-works {
            background-color: #f8f9fa;
            padding: 80px 0;
        }
        
        .step-number {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 1rem;
        }
        
        .cta-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 80px 0;
        }
        
        .btn-natt {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 30px;
            transition: all 0.3s ease;
        }
        
        .btn-natt:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            color: white;
            transform: scale(1.05);
        }
        
        .btn-natt-outline {
            background-color: transparent;
            border: 2px solid white;
            color: white;
            padding: 12px 30px;
            font-size: 1.1rem;
            border-radius: 30px;
            transition: all 0.3s ease;
        }
        
        .btn-natt-outline:hover {
            background-color: white;
            color: var(--primary-color);
        }
        
        .stats-section {
            padding: 60px 0;
        }
        
        .stat-item {
            text-align: center;
            padding: 30px;
        }
        
        .stat-number {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        
        .navbar-natt {
            background-color: rgba(46, 125, 50, 0.95) !important;
            padding: 15px 0;
        }
        
        .navbar-natt .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }
        
        .navbar-natt .nav-link {
            color: white !important;
            font-weight: 500;
            margin: 0 10px;
        }
        
        .navbar-natt .nav-link:hover {
            color: #81C784 !important;
        }
        
        .footer {
            background-color: #1B5E20;
            color: white;
            padding: 40px 0;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-natt fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-cash-stack me-2"></i>NATT BI
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#features">Fonctionnalites</a></li>
                    <li class="nav-item"><a class="nav-link" href="#how-it-works">Comment ca marche</a></li>
                    @if (Route::has('login'))
                        @auth
                            @if(auth()->user()->isAdmin())
                                <li class="nav-item"><a class="nav-link btn btn-light text-success ms-2" href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                            @else
                                <li class="nav-item"><a class="nav-link btn btn-light text-success ms-2" href="{{ route('organisateur.dashboard') }}">Mon Dashboard</a></li>
                            @endif
                        @else
                            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Connexion</a></li>
                            <li class="nav-item"><a class="btn btn-light text-success ms-2" href="{{ route('register') }}">S'inscrire</a></li>
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="container position-relative">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h1><i class="bi bi-cash-stack me-3"></i>NATT BI</h1>
                    <p class="lead mb-4">La plateforme de gestion de tontines la plus simple et efficace pour les communautes</p>
                    <p class="mb-4">Organisez vos tontines, gerez vos membres et suivez vos cotisations en toute simplicite.</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('register') }}" class="btn btn-natt btn-lg">
                            <i class="bi bi-rocket-takeoff me-2"></i>Commencer maintenant
                        </a>
                        <a href="#features" class="btn btn-natt-outline btn-lg">
                            <i class="bi bi-info-circle me-2"></i>En savoir plus
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 text-center mt-5 mt-lg-0">
                    <i class="bi bi-people-fill" style="font-size: 15rem; opacity: 0.3;"></i>
                </div>
            </div>
        </div>
    </section>

    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number">1000+</div>
                        <div class="text-muted">Tontines creees</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number">5000+</div>
                        <div class="text-muted">Membres actifs</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number">10M+</div>
                        <div class="text-muted">FCFA collectes</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number">98%</div>
                        <div class="text-muted">Satisfaction</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-success">Fonctionnalites principales</h2>
                <p class="text-muted">Tout ce dont vous avez besoin pour gerer vos tontines</p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon icon-green">
                                <i class="bi bi-collection"></i>
                            </div>
                            <h5 class="card-title fw-bold">Gestion des Tontines</h5>
                            <p class="card-text text-muted">Creez et gerez facilement vos tontines avec des parametres personnalisables.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon icon-blue">
                                <i class="bi bi-people"></i>
                            </div>
                            <h5 class="card-title fw-bold">Gestion des Membres</h5>
                            <p class="card-text text-muted">Ajoutez, modifiez et suivez tous vos membres en un seul endroit.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon icon-purple">
                                <i class="bi bi-credit-card"></i>
                            </div>
                            <h5 class="card-title fw-bold">Suivi des Cotisations</h5>
                            <p class="card-text text-muted">Enregistrez et suivez toutes les cotisations en temps reel.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card feature-card">
                        <div class="card-body text-center p-4">
                            <div class="feature-icon icon-orange">
                                <i class="bi bi-calendar-event"></i>
                            </div>
                            <h5 class="card-title fw-bold">Tours de Passage</h5>
                            <p class="card-text text-muted">Organisez les tours de passage de maniere equitable et transparente.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="how-it-works" class="how-it-works">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-success">Comment ca marche</h2>
                <p class="text-muted">Commencez en quelques etapes simples</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="step-number">1</div>
                        <h4 class="fw-bold">Creez un compte</h4>
                        <p class="text-muted">Inscrivez-vous gratuitement en quelques clics et devenez organisateur.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="step-number">2</div>
                        <h4 class="fw-bold">Creez votre tontine</h4>
                        <p class="text-muted">Definissez les regles, le montant et la frequence de votre tontine.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="text-center">
                        <div class="step-number">3</div>
                        <h4 class="fw-bold">Invitez des membres</h4>
                        <p class="text-muted">Ajoutez vos membres et commencez a collecter des cotisations.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Pret a commencer?</h2>
            <p class="lead mb-4">Rejoignez des milliers d'organisateurs qui font confiance a NATT BI</p>
            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('register') }}" class="btn btn-natt btn-lg">
                    <i class="bi bi-person-plus me-2"></i>Creer mon compte
                </a>
                <a href="{{ route('login') }}" class="btn btn-natt-outline btn-lg">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Deja inscrit?
                </a>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5><i class="bi bi-cash-stack me-2"></i>NATT BI</h5>
                    <p class="mb-0">La solution complete pour la gestion de vos tontines communautaires.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0">&copy; 2024 NATT BI. Tous droits reserves.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
