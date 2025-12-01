<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - FSAC Biblio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: url('{{ asset('images/library.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
            padding-top: 90px;
        }
        .navbar-custom {
            background: linear-gradient(90deg, #343a40, #495057) !important;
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
        .footer-custom {
            background: linear-gradient(90deg, #343a40, #495057);
            box-shadow: 0 -2px 10px rgba(0,0,0,0.08);
            font-size: 1.05rem;
        }
        .footer-custom a:hover {
            color: #ffc107 !important;
            text-decoration: underline;
        }
        .form-control {
            border-radius: 30px;
            border: 2px solid #ffc107;
            box-shadow: 0 2px 8px rgba(255,193,7,0.08);
            font-size: 1.05rem;
            background: #fdfdfd;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        .form-control:focus {
            border-color: #343a40;
            box-shadow: 0 0 0 0.18rem rgba(52,58,64,.18);
            background: #fffbe6;
        }
        @keyframes border-gradient-move {
            0% {
                border-color: #ffc107;
                box-shadow: 0 0 16px 2px #ffc10788;
                transform: scale(1);
            }
            33% {
                border-color: #795548;
                box-shadow: 0 0 24px 4px #79554888;
                transform: scale(1);
            }
            66% {
                border-color: #2196f3;
                box-shadow: 0 0 24px 4px #2196f388;
                transform: scale(1);
            }
            100% {
                border-color: #ffc107;
                box-shadow: 0 0 16px 2px #ffc10788;
                transform: scale(1);
            }
        }
        .register-card {
            animation: border-gradient-move 2.2s linear infinite;
            border-width: 4px;
            border-style: solid;
            border-color: #ffc107;
            transition: box-shadow 0.3s, transform 0.3s;
            background: rgba(255,255,255,0.92);
            border-radius: 32px;
            box-shadow: 0 8px 32px 0 rgba(52, 58, 64, 0.18), 0 2px 8px 0 rgba(255,193,7,0.12);
            padding: 2.5rem 2.2rem 2rem 2.2rem;
            max-width: 420px;
            width: 100%;
            margin: 40px auto 0 auto;
            backdrop-filter: blur(2px);
            z-index: 2;
            margin-top: 90px;
        }
        .welcome-message {
            background: rgba(255,255,255,0.93);
            border-radius: 24px;
            box-shadow: 0 2px 12px rgba(52,58,64,0.07);
            padding: 1.2rem 2rem 1rem 2rem;
            margin-bottom: 1.5rem;
            max-width: 600px; /* plus large que le form */
            min-width: 420px;
            width: 100%;
        }
        @media (max-width: 700px) {
            .welcome-message {
                max-width: 98vw;
                min-width: unset;
                padding: 1rem 0.5rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar designée et fixe -->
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
                    <a class="nav-link d-flex align-items-center" href="{{ route('contact') }}">
                        <i class="bi bi-envelope me-1"></i> Contactez-nous
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a class="btn btn-outline-light d-flex align-items-center" href="{{ route('login') }}">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Se connecter
                    </a>
                </li>
            </ul>
        </div>
    </nav>
    <!-- Fin navbar -->

    <div class="d-flex justify-content-center align-items-center min-vh-100 flex-column">
        <!-- Message de bienvenue stylé -->
        <div class="welcome-message mb-4 text-center animate__animated animate__fadeInDown">
            <h2 class="fw-bold" style="color:#343a40; letter-spacing:1px;">
                👋 Bonjour dans notre bibliothèque !
            </h2>
            <p style="color:#495057; font-size:1.13rem;">
                Inscrivez-vous pour profiter de tous nos services.
            </p>
        </div>
        <form method="POST" action="{{ route('register') }}" class="register-card">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input id="name" class="form-control" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" />
                @error('name')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- Email Address -->
            <div class="mt-4">
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" />
                @error('email')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password -->
            <div class="mt-4">
                <label for="password" class="form-label">{{ __('Password') }}</label>
                <input id="password" class="form-control" type="password" name="password" required autocomplete="new-password" />
                @error('password')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <label for="password_confirmation" class="form-label">{{ __('Confirm Password') }}</label>
                <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password" />
                @error('password_confirmation')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">
                <a class="text-decoration-none" href="{{ route('login') }}">
                    {{ __('Already registered?') }}
                </a>
                <button type="submit" class="btn btn-primary px-4">
                    {{ __('Register') }}
                </button>
            </div>
        </form>
    </div>

    <!-- Footer designé -->
    <footer class="footer-custom text-white py-4 mt-5">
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
