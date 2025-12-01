@extends('layouts.app')

@section('content')
<div class="container-fluid py-5" style="min-height:80vh;">
    <div class="card shadow-lg animate__animated animate__fadeInUp w-100" style="border-radius: 24px; overflow: hidden; background: linear-gradient(120deg, #f8fafc 80%, #e3f2fd 100%); border:2px solid #2196f3;">
        <div class="row g-0">
            @if($livre->image)
                <div class="col-12 col-md-5 d-flex align-items-stretch p-0" style="background: #f5f5f5;">
                    <img src="{{ asset('storage/' . $livre->image) }}"
                         alt="{{ $livre->titre }}"
                         class="img-fluid w-100 h-100 shadow"
                         style="border-radius: 0 0 0 24px; object-fit: contain; height:100%; min-height:260px;">
                </div>
            @endif
            <div class="col-12 col-md-7">
                <div class="card-body p-4">
                    <h2 class="fw-bold mb-3" style="color:#2196f3; font-family: 'Pacifico', cursive; letter-spacing:1px;">
                        <i class="bi bi-bookmark-star" style="color:#ffc107;"></i>
                        {{ $livre->titre }}
                    </h2>
                    <p class="mb-2" style="font-size:1.1rem;">
                        <span class="fw-semibold" style="color:#2196f3;"><i class="bi bi-person"></i> Auteur :</span>
                        <span style="color:#343a40;">{{ $livre->auteur }}</span>
                    </p>
                    @if($livre->auteur_description)
                    <p class="mb-2" style="font-size:1rem; color:#6c757d;">
                        <span class="fw-semibold"><i class="bi bi-info-circle"></i> À propos de l'auteur :</span>
                        <span>{{ $livre->auteur_description }}</span>
                    </p>
                    @endif
                    <p class="mb-2" style="font-size:1.1rem;">
                        <span class="fw-semibold" style="color:#795548;"><i class="bi bi-tag"></i> Thème :</span>
                        <span style="color:#343a40;">{{ $livre->categorie }}</span>
                    </p>
                    @if($livre->resume)
                    <p class="mb-2" style="font-size:1rem; color:#495057;">
                        <span class="fw-semibold"><i class="bi bi-file-earmark-text"></i> Résumé :</span>
                        <span>{{ $livre->resume }}</span>
                    </p>
                    @endif
                    <p class="mb-3" style="font-size:1.1rem;">
                        <span class="fw-semibold"><i class="bi bi-check-circle"></i> Disponible :</span>
                        <span class="badge {{ $livre->disponible ? 'bg-success' : 'bg-danger' }}">
                            {{ $livre->disponible ? 'Oui' : 'Non' }}
                        </span>
                    </p>
                    <a href="{{ route('user.dashboard') }}" class="btn btn-gradient mt-3 px-4 py-2">
                        <i class="bi bi-arrow-left"></i> Retour au tableau de bord
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
<style>
    .btn-gradient {
        background: linear-gradient(90deg, #2196f3, #343a40);
        color: #fff;
        border: none;
        border-radius: 8px;
        font-weight: 600;
        letter-spacing: 1px;
        transition: background 0.3s, color 0.3s, transform 0.2s;
        box-shadow: 0 2px 8px 0 rgba(33,150,243,0.10);
    }
    .btn-gradient:hover {
        background: #ffc107;
        color: #343a40;
        transform: translateY(-2px) scale(1.04);
    }
    .card {
        border: 2px solid #2196f3;
    }
    .card img {
        max-height: none !important;
        min-height: 260px;
        height: 100%;
        object-fit: contain !important;
        background: #fff;
    }
    @media (max-width: 767.98px) {
        .card .col-md-5,
        .card .col-md-7 {
            flex: 0 0 100%;
            max-width: 100%;
        }
        .card img {
            border-radius: 0 0 24px 24px !important;
            min-height: 180px;
        }
    }
</style>
@endsection