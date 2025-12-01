<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bibliothèque Universitaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
        }
        .navbar-custom {
            background: linear-gradient(90deg, #343a40, #495057);
            box-shadow: 0 4px 10px rgba(0,0,0,0.10);
            border-radius: 0;
            margin: 0;
            width: 100%;
            left: 0;
            right: 0;
            position: relative;
        }
        .navbar-custom .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            letter-spacing: 1px;
            color: #ffc107 !important;
            display: flex;
            align-items: center;
        }
        .navbar-custom .navbar-brand img {
            height: 38px;
            margin-right: 10px;
            border-radius: 8px;
            box-shadow:0 2px 8px rgba(0,0,0,0.08);
        }
        .navbar-custom .nav-link {
            color: #fff !important;
            font-weight: 600;
            transition: color 0.3s;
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
        main.container, main.container-fluid {
            flex: 1 0 auto;
            width: 100%;
            padding-left: 0;
            padding-right: 0;
        }
        .footer-custom {
            background: linear-gradient(90deg, #343a40, #495057);
            color: #fff;
            width: 100%;
            margin: 0;
            border-radius: 0;
            font-size: 1rem;
            padding: 0;
            box-shadow: 0 -2px 10px rgba(0,0,0,0.08);
        }
        .footer-custom a {
            color: #ffc107;
            text-decoration: none;
            margin: 0 0.7rem;
            font-weight: 500;
        }
        .footer-custom a:hover {
            color: #fffbe6 !important;
            text-decoration: underline;
        }
        .footer-custom .container-fluid {
            padding-left: 2rem;
            padding-right: 2rem;
        }
        @media (max-width: 767.98px) {
            .footer-custom .container-fluid {
                padding-left: 0.5rem;
                padding-right: 0.5rem;
            }
            .footer-custom {
                font-size: 0.95rem;
            }
        }
        @media (max-width: 600px) {
            .navbar-custom, .footer-custom {
                border-radius: 0;
                max-width: 100vw;
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom px-4 py-3 shadow-sm w-100" style="left:0;right:0;">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('images/LOGO.jpg') }}" alt="Logo">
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
                @auth
                <li class="nav-item mx-2">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light d-flex align-items-center">
                            <i class="bi bi-box-arrow-right me-1"></i> Se déconnecter
                        </button>
                    </form>
                </li>
                @else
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
                @endauth
            </ul>
        </div>
    </nav>

    <main class="container-fluid mt-4" style="width:100vw;max-width:100vw;padding-left:0;padding-right:0;">
        @yield('content')
    </main>

    <footer class="footer-custom text-center">
        <div class="container-fluid py-3">
            <div class="row align-items-center">
                <div class="col-md-4 text-center text-md-start mb-2 mb-md-0">
                    <img src="{{ asset('images/LOGO.jpg') }}" alt="Logo" style="height:32px;vertical-align:middle;border-radius:6px;">
                    <span class="ms-2 fw-bold">FSAC Biblio</span>
                </div>
                <div class="col-md-4 text-center mb-2 mb-md-0">
                    <a href="{{ route('about') }}"><i class="bi bi-info-circle"></i> À propos</a>
                    <a href="{{ route('contact') }}"><i class="bi bi-envelope"></i> Contact</a>
                    <a href="{{ route('register') }}"><i class="bi bi-person-plus"></i> S’inscrire</a>
                </div>
                <div class="col-md-4 text-center text-md-end">
                    <span><i class="bi bi-c-circle"></i> 2025 FSAC Bibliothèque</span>
                </div>
            </div>
        </div>
    </footer>
    @stack('scripts')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
