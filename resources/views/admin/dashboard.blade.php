@extends('layouts.app')

@section('content')
<div class="dashboard-bg">
    <div class="dashboard-overlay"></div>
    <div class="dashboard-content">
        <div class="container-fluid py-5 d-flex justify-content-center align-items-center" style="min-height: 100vh;">
            <div class="row justify-content-center w-100">
                <div class="col-12 col-md-10 col-lg-7">
                    <div class="card shadow-lg animate__animated animate__fadeInDown" style="border-radius: 28px;">
                        <div class="card-body text-center py-5">
                            <h1 class="fw-bold mb-3 animate__animated animate__fadeInDown" style="color:#343a40; letter-spacing:1px; font-size:2.5rem;">
                                <span class="d-inline-block animate__animated animate__bounceIn">👋</span> Bienvenue Admin
                            </h1>
                            <p class="mb-4" style="color:#495057; font-size:1.18rem;">
                                Bienvenue dans le tableau de bord de l'admin.<br>
                                Vous pouvez gérer les livres et les utilisateurs de la bibliothèque.
                            </p>
                            <div class="d-flex flex-column flex-md-row justify-content-center gap-3 mt-4">
                                <a href="{{ route('admin.livres.index') }}" class="btn btn-primary btn-lg px-4 animate__animated animate__fadeInLeft">
                                    <i class="bi bi-book me-2"></i>Gérer les livres
                                </a>
                                <a href="{{ route('admin.users.index') }}" class="btn btn-secondary btn-lg px-4 animate__animated animate__fadeInRight">
                                    <i class="bi bi-people me-2"></i>Gérer les utilisateurs
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
    .dashboard-bg {
        min-height: 100vh;
        width: 100vw;
        position: relative;
        font-family: 'Poppins', sans-serif;
        overflow: hidden;
        background: linear-gradient(120deg, #e3f2fd 0%, #fffbe6 100%);
    }
    .dashboard-overlay {
        position: absolute;
        top: 0; left: 0;
        width: 100vw;
        height: 100vh;
        opacity: 0.08;
        z-index: 0;
        pointer-events: none;
    }
    .dashboard-content {
        position: relative;
        z-index: 1;
        width: 100vw;
    }
    .card {
        background: rgba(255,255,255,0.98);
        border: 2.5px solid #ffc107;
        border-radius: 28px;
        box-shadow: 0 8px 32px 0 rgba(52, 58, 64, 0.18), 0 2px 8px 0 rgba(255,193,7,0.12);
    }
    .btn-primary {
        background: linear-gradient(90deg, #343a40, #495057);
        border: none;
        font-weight: 600;
        letter-spacing: 1px;
        transition: background 0.3s, color 0.3s, transform 0.2s;
    }
    .btn-primary:hover {
        background: #ffc107;
        color: #343a40;
        transform: translateY(-2px) scale(1.04);
    }
    .btn-secondary {
        background: #ffc107;
        color: #343a40;
        border: none;
        font-weight: 600;
        letter-spacing: 1px;
        transition: background 0.3s, color 0.3s, transform 0.2s;
    }
    .btn-secondary:hover {
        background: #ffcd39;
        color: #343a40;
        transform: translateY(-2px) scale(1.04);
    }
    @media (max-width: 991.98px) {
        .card {
            border-radius: 18px;
        }
        .dashboard-content, .dashboard-bg, .dashboard-overlay {
            width: 100vw !important;
        }
        .container-fluid {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
    }
    @media (max-width: 767.98px) {
        .card-body {
            padding: 2rem 0.5rem !important;
        }
        .card {
            border-radius: 12px;
        }
        h1 {
            font-size: 2rem !important;
        }
    }
    @media (max-width: 575.98px) {
        .dashboard-content, .dashboard-bg, .dashboard-overlay {
            width: 100vw !important;
        }
        .card {
            border-radius: 8px;
        }
        .card-body {
            padding: 1.2rem 0.2rem !important;
        }
        h1 {
            font-size: 1.3rem !important;
        }
    }
</style>
@endsection
