<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - FSAC Biblio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        html, body {
            height: 100%;
            min-height: 100%;
        }
        body {
            min-height: 100vh;
            height: 100%;
            background: linear-gradient(120deg, #e3f2fd 60%, #fffbe6 100%);
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            padding-top: 0;
            margin: 0;
        }
        .navbar-custom {
            background: linear-gradient(90deg, #343a40, #495057);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            font-family: 'Poppins', sans-serif;
            border-radius: 0;
            margin: 0;
            width: 100vw;
            max-width: 100vw;
            position: relative;
            top: 0;
            left: 0;
            z-index: 100;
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
        .login-container {
            min-height: 80vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        @keyframes border-gradient-move {
            0% {
                border-color: #ffc107;
                box-shadow: 0 0 24px 6px #ffc107cc;
            }
            33% {
                border-color: #795548;
                box-shadow: 0 0 32px 10px #795548cc;
            }
            66% {
                border-color: #2196f3;
                box-shadow: 0 0 32px 10px #2196f3cc;
            }
            100% {
                border-color: #ffc107;
                box-shadow: 0 0 24px 6px #ffc107cc;
            }
        }
        .login-card {
            animation: border-gradient-move 1.7s linear infinite;
            border-width: 5px;
            border-style: solid;
            border-color: #ffc107;
            transition: box-shadow 0.3s, transform 0.3s;
            background: rgba(255,255,255,0.97);
            border-radius: 32px;
            box-shadow: 0 8px 32px 0 rgba(52, 58, 64, 0.18), 0 2px 8px 0 rgba(255,193,7,0.12);
            padding: 2.5rem 2.2rem 2rem 2.2rem;
            max-width: 420px;
            width: 100%;
            margin: 40px auto 0 auto;
            backdrop-filter: blur(2px);
            z-index: 2;
        }
        .login-card .card-header {
            background: linear-gradient(90deg, #343a40, #495057);
            color: #ffc107;
            border-top-left-radius: 22px;
            border-top-right-radius: 22px;
            font-weight: 600;
            letter-spacing: 1px;
        }
        .login-card .btn-primary {
            background: linear-gradient(90deg, #343a40, #495057);
            border: none;
            font-weight: 600;
            letter-spacing: 1px;
            transition: background 0.3s, color 0.3s, transform 0.2s;
        }
        .login-card .btn-primary:hover {
            background: #ffc107;
            color: #343a40;
            transform: translateY(-2px) scale(1.04);
        }
        .form-label {
            font-weight: 500;
            color: #343a40;
        }
        .form-control {
            border-radius: 30px;
            padding: 0.75rem 1.2rem;
            border: 2px solid #ffc107;
            box-shadow: 0 2px 8px rgba(255,193,7,0.08);
            transition: border-color 0.3s, box-shadow 0.3s;
            font-size: 1.05rem;
            background: #fdfdfd;
        }
        .form-control:focus {
            border-color: #343a40;
            box-shadow: 0 0 0 0.18rem rgba(52,58,64,.18);
            background: #fffbe6;
        }
        .form-check-label {
            font-size: 0.97rem;
            color: #495057;
        }
        .login-card .text-decoration-none {
            color: #495057;
            font-size: 0.97rem;
        }
        .login-card .text-decoration-none:hover {
            color: #ffc107;
            text-decoration: underline;
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-40px);}
            to { opacity: 1; transform: translateY(0);}
        }
        .footer-custom {
            background: linear-gradient(90deg, #343a40, #495057);
            box-shadow: 0 -2px 10px rgba(0,0,0,0.08);
            font-size: 1.05rem;
            border-radius: 0;
            margin-top: 60px;
            width: 100vw;
            max-width: 100vw;
            margin-left: 0;
            margin-right: 0;
        }
        .footer-custom a:hover {
            color: #ffc107 !important;
            text-decoration: underline;
        }
        @media (max-width: 600px) {
            .navbar-custom, .footer-custom {
                max-width: 100vw;
                border-radius: 0;
                margin: 0;
            }
            .login-card {
                max-width: 98vw;
            }
        }
        .welcome-message {
            background: rgba(255,255,255,0.93);
            border-radius: 24px;
            box-shadow: 0 2px 12px rgba(52,58,64,0.07);
            padding: 1.2rem 2rem 1rem 2rem;
            margin-bottom: 1.5rem;
            max-width: 600px; /* plus large que le form */
            width: 100%;
        }
        @media (max-width: 700px) {
            .welcome-message {
                max-width: 98vw;
                padding: 1rem 0.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar en haut, toute largeur -->
    <nav class="navbar navbar-expand-lg navbar-custom px-4 py-3 shadow-sm w-100">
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
    <!-- Fin navbar -->

    <div class="login-container flex-column">
        <!-- Message de bienvenue stylé -->
        <div class="welcome-message mb-4 text-center animate__animated animate__fadeInDown">
            <h2 class="fw-bold" style="color:#343a40; letter-spacing:1px;">
                👋 Bonjour dans notre bibliothèque !
            </h2>
            <p style="color:#495057; font-size:1.13rem;">
                Connectez-vous pour accéder à tous nos services.
            </p>
        </div>
        <div class="card login-card w-100 animate__animated animate__fadeInDown" style="max-width: 400px;">
            <div class="card-header text-center">
                <h3 class="mb-0"><i class="bi bi-person-circle me-2"></i>Connexion</h3>
            </div>
            <div class="card-body">
                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('Email') }}</label>
                        <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('Password') }}</label>
                        <input id="password" type="password" name="password" class="form-control" required>
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <!-- Remember Me -->
                    <div class="form-check mb-3">
                        <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                        <label for="remember_me" class="form-check-label">{{ __('Remember me') }}</label>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        @if (Route::has('password.request'))
                            <a class="text-decoration-none" href="{{ route('password.request') }}">
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif

                        <button type="submit" class="btn btn-primary px-4">
                            {{ __('Log in') }}
                        </button>
                    </div>
                    <div class="text-center mt-3">
                        <span>Vous n'avez pas de compte ?</span>
                        <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color:#ffc107;">
                            S’inscrire
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer designé -->
    <footer class="footer-custom text-white py-4 mt-5 w-100">
        <div class="container-fluid px-4">
            <div class="row align-items-center">
                <div class="col-md-4 text-center text-md-start mb-3 mb-md-0">
                    <img src="{{ asset('images/LOGO.jpg') }}" alt="Logo" style="height:32px;vertical-align:middle;border-radius:6px;">
                    <span class="ms-2 fw-bold">FSAC Biblio</span>
                </div>
                <div class="col-md-4 text-center mb-3 mb-md-0">
                    <a href="{{ route('about') }}" class="text-white me-3 text-decoration-none"><i class="bi bi-info-circle"></i> À propos</a>
                    <a href="{{ route('contact') }}" class="text-white me-3 text-decoration-none"><i class="bi bi-envelope"></i> Contact</a>
                    <a href="{{ route('register') }}" class="text-white text-decoration-none"><i class="bi bi-person-plus"></i> S’inscrire</a>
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