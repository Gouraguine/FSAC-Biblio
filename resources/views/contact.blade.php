<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactez-nous - FSAC Bibliothèque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Poppins', sans-serif;
            padding-top: 80px; /* Pour éviter que le contenu passe sous la navbar fixe */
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
        .navbar-custom .nav-link:hover,
        .navbar-custom .nav-link.active {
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
        .footer-custom {
            background: linear-gradient(90deg, #343a40, #495057);
            box-shadow: 0 -2px 10px rgba(0,0,0,0.08);
            font-size: 1.05rem;
            border-radius: 0;
            width: 100vw;
            max-width: 100vw;
            margin-left: 0;
            margin-right: 0;
            left: 0;
            bottom: 0;
            z-index: 1030;
        }
        .footer-custom a:hover {
            color: #ffc107 !important;
            text-decoration: underline;
        }
        footer p {
            margin: 0;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom fixed-top px-4 py-3 shadow-sm">
        <a class="navbar-brand text-white d-flex align-items-center fw-bold fs-4" href="{{ url('/') }}">
            <img src="{{ asset('images/LOGO.jpg') }}" alt="Logo" style="height: 40px; margin-right: 10px; border-radius: 8px; box-shadow:0 2px 8px rgba(0,0,0,0.08);">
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
                    <a class="nav-link d-flex align-items-center active" href="{{ route('contact') }}">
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

    <div class="container mt-5">
        <h1 class="text-center mb-4 animate__animated animate__fadeInDown">Contactez-nous</h1>
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg animate__animated animate__fadeInLeft">
                    <div class="card-body">
                        <h3 class="card-title text-primary mb-3">Nous sommes à votre écoute !</h3>
                        <p class="card-text">
                            Notre équipe est disponible pour répondre à toutes vos questions concernant la bibliothèque, l’accès aux livres, ou l’utilisation de notre application web. N’hésitez pas à nous contacter pour toute demande d’information, suggestion ou assistance.
                        </p>
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item animate__animated animate__fadeInUp animate__delay-1s">
                                📧 <strong>Email :</strong> <a href="mailto:biblio@universite.com">biblio@universite.com</a>
                            </li>
                            <li class="list-group-item animate__animated animate__fadeInUp animate__delay-2s">
                                ☎️ <strong>Téléphone :</strong> +33 1 23 45 67 89
                            </li>
                            <li class="list-group-item animate__animated animate__fadeInUp animate__delay-3s">
                                📍 <strong>Adresse :</strong> Faculté des Sciences Aïn Chock, Casablanca, Maroc
                            </li>
                        </ul>
                        <p class="card-text">
                            Vous pouvez également nous rendre visite à la bibliothèque pendant les horaires d’ouverture, ou utiliser le formulaire de contact disponible sur notre site pour toute demande spécifique.
                        </p>
                    </div>
                </div>
                <div class="text-center mt-4 animate__animated animate__zoomIn">
                    <a href="{{ url('/') }}" class="btn btn-primary btn-lg">Retour à l'accueil</a>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer-custom text-white py-4 mt-5 fixed-bottom">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                    <img src="{{ asset('images/LOGO.jpg') }}" alt="Logo" style="height:32px;vertical-align:middle;border-radius:6px;">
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