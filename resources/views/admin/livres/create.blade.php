@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h1 class="mb-4" style="font-family: 'Pacifico', cursive; font-size:2.2rem; color:#343a40; letter-spacing:1px; text-align:center;">
            <i class="bi bi-journal-plus me-2" style="color:#ffc107;"></i>
            Ajouter un livre
        </h1>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow-lg animate__animated animate__fadeInUp" style="border-radius: 18px;">
                    <div class="card-body p-4">
                        <form action="{{ route('admin.livres.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="titre" class="form-label fw-semibold">Titre</label>
                                <input type="text" name="titre" id="titre" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="auteur" class="form-label fw-semibold">Auteur</label>
                                <input type="text" name="auteur" id="auteur" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="auteur_description" class="form-label fw-semibold">Description de l'auteur</label>
                                <textarea name="auteur_description" id="auteur_description" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="categorie" class="form-label fw-semibold">Catégorie</label>
                                <input type="text" name="categorie" id="categorie" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label for="resume" class="form-label fw-semibold">Résumé</label>
                                <textarea name="resume" id="resume" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="disponible" class="form-label fw-semibold">Disponible</label>
                                <select name="disponible" id="disponible" class="form-control" required>
                                    <option value="1">Disponible</option>
                                    <option value="0">Indisponible</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label fw-semibold">Image</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            </div>
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-plus-circle me-1"></i> Ajouter
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Google Fonts Pacifico pour le titre -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        .card {
            border: 2px solid #ffc107;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 8px 32px 0 rgba(52, 58, 64, 0.10), 0 2px 8px 0 rgba(255,193,7,0.10);
            transition: transform 0.18s;
        }
        .card:hover {
            transform: translateY(-4px) scale(1.01);
            box-shadow: 0 12px 36px 0 rgba(52, 58, 64, 0.16), 0 4px 12px 0 rgba(255,193,7,0.13);
        }
        .btn-primary {
            background: linear-gradient(90deg, #343a40, #495057);
            border: none;
            font-weight: 600;
            letter-spacing: 1px;
        }
        .btn-primary:hover {
            background: #ffc107;
            color: #343a40;
        }
        .form-label {
            color: #343a40;
        }
    </style>
@endsection
