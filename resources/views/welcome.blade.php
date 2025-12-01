<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FSAC Bibliothèque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
        }
        .hero {
            position: relative;
            background: url('{{ asset('images/bo.jpg') }}') no-repeat center center;
            background-size: cover;
            height: 420px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        .hero::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(40, 40, 60, 0.55);
            z-index: 1;
            animation: heroFade 2s;
        }
        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: #fff;
            width: 100%;
            animation: fadeInDown 1.5s;
        }
        .hero-content h1 {
            font-size: 3.5rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.5);
            margin-bottom: 1rem;
            animation: bounceInDown 2s;
        }
        .hero-content p {
            font-size: 1.4rem;
            font-weight: 400;
            margin-bottom: 2rem;
            animation: fadeInUp 2s;
        }
        .hero-content .btn {
            font-size: 1.1rem;
            padding: 0.7rem 2.2rem;
            border-radius: 30px;
            font-weight: 600;
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
            transition: background 0.3s, color 0.3s, transform 0.2s;
        }
        .hero-content .btn-primary:hover {
            background: #ffc107;
            color: #343a40;
            transform: translateY(-3px) scale(1.05);
        }
        @keyframes heroFade {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        .features .card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            cursor: pointer;
        }
        .features .card:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        .navbar-custom {
            background: linear-gradient(90deg, #343a40, #495057);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            font-family: 'Poppins', sans-serif;
        }
        .navbar-custom .nav-link {
            color: #ffffff !important;
            font-weight: 600;
            transition: color 0.3s ease;
        }
        .navbar-custom .nav-link:hover {
            color: #ffc107 !important;
        }
        .navbar-custom .btn-outline-light {
            border-color: #ffc107;
            color: #ffc107;
            font-weight: 600;
        }
        .navbar-custom .btn-outline-light:hover {
            background-color: #ffc107;
            color: #343a40;
        }
        .navbar-custom .btn-warning {
            background: #ffc107;
            border: none;
            font-weight: 600;
        }
        .navbar-custom .btn-warning:hover {
            background: #ffcd39;
            color: #343a40;
        }
        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }
        footer {
            background: linear-gradient(90deg, #343a40, #495057);
        }
        footer p {
            margin: 0;
            color: #ffffff;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
        @keyframes bounceInDown {
            from {
                opacity: 0;
                transform: translateY(-200px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .footer-custom {
            background: linear-gradient(90deg, #343a40, #495057);
            box-shadow: 0 -2px 10px rgba(0,0,0,0.08);
            font-size: 1.05rem;
        }
        .footer-custom a:hover {
            color: #ffc107 !important;
            text-decoration: underline;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body style="padding-top: 80px;">
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top px-4 py-3 shadow-sm">
        <a class="navbar-brand text-white d-flex align-items-center fw-bold fs-4" href="#">
            <img src="{{ asset('images/LOGO.jpg') }}" alt="Logo" style="height: 44px; margin-right: 12px; border-radius: 8px; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
            FSAC Biblio
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon" style="filter: invert(1);"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item mx-2">
                    <a class="nav-link d-flex align-items-center" href="{{ route('about') }}">
                        <i class="bi bi-info-circle me-1"></i> À propos
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="nav-link d-flex align-items-center" href="{{ route('contact') }}">
                        <i class="bi bi-envelope me-1"></i> Contactez-nous
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="btn btn-outline-light d-flex align-items-center" href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Se connecter
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="btn btn-warning text-dark fw-bold d-flex align-items-center" href="{{ route('register') }}">
                        <i class="bi bi-person-plus me-1"></i> S’inscrire
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Hero Section améliorée -->
    <div class="hero">
        <div class="hero-content animate__animated animate__fadeInDown">
            <h1>Bienvenue à la Bibliothèque de FSAC</h1>
            <p>Accédez à un univers de savoir, réservez vos livres préférés et profitez d’une expérience moderne et intuitive.</p>
            <a href="{{ route('login') }}" class="btn btn-primary shadow animate__animated animate__pulse animate__infinite">Commencer</a>
        </div>
    </div>

    <div class="container mt-5">
        <h2 class="text-center mb-4 animate__animated animate__fadeInUp">Découvrez nos services</h2>
        <div class="row features">
            <div class="col-md-4">
                <a href="{{ route('login') }}" class="text-decoration-none">
                    <div class="card text-center shadow-sm animate__animated animate__zoomIn">
                        <div class="card-body">
                            <h5 class="card-title">Large Collection</h5>
                            <p class="card-text">Explorez des milliers de livres dans diverses catégories.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('login') }}" class="text-decoration-none">
                    <div class="card text-center shadow-sm animate__animated animate__zoomIn" style="animation-delay: 0.2s;">
                        <div class="card-body">
                            <h5 class="card-title">Espace de Lecture</h5>
                            <p class="card-text">Profitez d'un espace calme et confortable pour lire.</p>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-md-4">
                <a href="{{ route('login') }}" class="text-decoration-none">
                    <div class="card text-center shadow-sm animate__animated animate__zoomIn" style="animation-delay: 0.4s;">
                        <div class="card-body">
                            <h5 class="card-title">Accès en Ligne</h5>
                            <p class="card-text">Réservez et empruntez des livres directement en ligne.</p>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div> <!-- Fin de .container.mt-5 -->

    <!-- Section Avantages -->
    <div class="container my-5">
        <h2 class="text-center mb-4 animate__animated animate__fadeInDown">Pourquoi choisir FSAC Biblio ?</h2>
        <div class="row justify-content-center">
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-lg text-center animate__animated animate__fadeInUp animate__delay-1s" style="background: #e3f2fd;">
                    <div class="card-body">
                        <span style="font-size: 2.5rem;">📚</span>
                        <h5 class="card-title mt-3">Catalogue riche</h5>
                        <p class="card-text">Des milliers de livres, revues et ressources numériques à portée de main.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-lg text-center animate__animated animate__fadeInUp animate__delay-2s" style="background: #fff3cd;">
                    <div class="card-body">
                        <span style="font-size: 2.5rem;">⚡</span>
                        <h5 class="card-title mt-3">Réservation rapide</h5>
                        <p class="card-text">Réservez vos livres préférés en quelques clics, sans attendre.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-lg text-center animate__animated animate__fadeInUp animate__delay-3s" style="background: #d4edda;">
                    <div class="card-body">
                        <span style="font-size: 2.5rem;">🔒</span>
                        <h5 class="card-title mt-3">Sécurité & confidentialité</h5>
                        <p class="card-text">Vos données et réservations sont protégées et confidentielles.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-lg text-center animate__animated animate__fadeInUp animate__delay-4s" style="background: #f8d7da;">
                    <div class="card-body">
                        <span style="font-size: 2.5rem;">💡</span>
                        <h5 class="card-title mt-3">Support & assistance</h5>
                        <p class="card-text">Une équipe dédiée pour vous accompagner et répondre à vos besoins.</p>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- Fin de .container.my-5 -->

    <!-- Section Notre mission -->
    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-lg border-0 animate__animated animate__fadeInUp" style="background: linear-gradient(90deg,#e3f2fd,#fff3cd,#d4edda);">
                    <div class="card-body text-center">
                        <h3 class="mb-3 text-primary"><span style="font-size:2rem;">🎯</span> Notre mission</h3>
                        <p class="lead mb-0">
                            Offrir à chaque étudiant et enseignant un accès simple, rapide et sécurisé à la connaissance, 
                            encourager la curiosité et l’innovation, et faire de la bibliothèque FSAC un espace d’échange, 
                            de réussite et d’inspiration pour toute la communauté universitaire.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer-custom text-white py-4 mt-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                    <img src="{{ asset('images/LOGO.jpg') }}" alt="Logo" style="height:38px;vertical-align:middle;border-radius:6px;">
                    <span class="ms-2 fw-bold">FSAC Biblio</span>
                </div>
                <div class="col-md-4 text-center mb-3 mb-md-0">
                    <a href="{{ route('about') }}" class="text-white me-3 text-decoration-none"><i class="bi bi-info-circle"></i> À propos</a>
                    <a href="{{ route('contact') }}" class="text-white me-3 text-decoration-none"><i class="bi bi-envelope"></i> Contact</a>
                    <a href="{{ route('login') }}" class="text-white text-decoration-none"><i class="bi bi-box-arrow-in-right"></i> Connexion</a>
                </div>
                <div class="col-md-4 text-center text-md-end">
                    <span><i class="bi bi-c-circle"></i> 2025 FSAC Bibliothèque. Tous droits réservés.</span>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
