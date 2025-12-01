@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <h1 class="mb-4" style="font-family: 'Pacifico', cursive; font-size:2.4rem; color:#343a40; letter-spacing:1px; text-align:center;">
            <i class="bi bi-journal-bookmark-fill me-2" style="color:#ffc107;"></i>
            Liste des livres
        </h1>
        <div class="d-flex justify-content-center mb-4">
            <a href="{{ route('admin.livres.create') }}" class="btn btn-primary btn-lg shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Ajouter un livre
            </a>
        </div>
        <div class="row justify-content-center">
            @foreach ($livres as $livre)
                <div class="col-12 mb-4">
                    <div class="card flex-row align-items-stretch shadow-lg animate__animated animate__fadeInUp" style="border-radius: 18px; overflow: hidden;">
                        @if ($livre->image)
                            <div class="col-md-4 p-0 d-flex align-items-stretch">
                                <img src="{{ asset('storage/' . $livre->image) }}" class="img-fluid h-100 w-100" alt="{{ $livre->titre }}" style="object-fit: cover; min-height: 220px;">
                            </div>
                        @else
                            <div class="col-md-4 d-flex align-items-center justify-content-center" style="background: #f8f9fa; min-height: 220px;">
                                <span class="text-muted"><i class="bi bi-image" style="font-size:2rem;"></i> Aucune image disponible</span>
                            </div>
                        @endif
                        <div class="col-md-8 card-body d-flex flex-column justify-content-between">
                            <div>
                                <h5 class="card-title fw-bold mb-2" style="color:#343a40; font-size:1.5rem;">
                                    <i class="bi bi-bookmark-star" style="color:#ffc107;"></i>
                                    {{ $livre->titre }}
                                </h5>
                                <p class="mb-1" style="font-size:1.1rem;">
                                    <span class="fw-semibold" style="color:#2196f3;"><i class="bi bi-person"></i> Auteur :</span>
                                    <span style="color:#343a40;">{{ $livre->auteur }}</span>
                                </p>
                                @if($livre->auteur_description)
                                <p class="mb-1" style="font-size:1rem; color:#6c757d;">
                                    <span class="fw-semibold"><i class="bi bi-info-circle"></i> À propos de l'auteur :</span>
                                    <span>
                                        {{ \Illuminate\Support\Str::limit(strip_tags($livre->auteur_description), 60, '...') }}
                                    </span>
                                </p>
                                @endif
                                <p class="mb-1" style="font-size:1.1rem;">
                                    <span class="fw-semibold" style="color:#795548;"><i class="bi bi-tag"></i> Thème :</span>
                                    <span style="color:#343a40;">{{ $livre->categorie }}</span>
                                </p>
                                @if($livre->resume)
                                <p class="mb-1" style="font-size:1rem; color:#495057;">
                                    <span class="fw-semibold"><i class="bi bi-file-earmark-text"></i> Résumé :</span>
                                    <span>
                                        {{ \Str::limit(strip_tags($livre->resume), 70, '...') }}
                                    </span>
                                </p>
                                @endif
                                <p class="mb-2" style="font-size:1.1rem;">
                                    <span class="fw-semibold"><i class="bi bi-check-circle"></i> Disponible :</span>
                                    <span class="badge {{ $livre->disponible ? 'bg-success' : 'bg-danger' }}">
                                        {{ $livre->disponible ? 'Oui' : 'Non' }}
                                    </span>
                                </p>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <a href="{{ route('admin.livres.edit', $livre) }}" class="btn btn-warning">
                                    <i class="bi bi-pencil-square"></i> Modifier
                                </a>
                                <form action="{{ route('admin.livres.destroy', $livre) }}" method="POST" class="d-inline" onsubmit="return confirmDelete(this);">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-trash"></i> Supprimer
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <!-- Google Fonts Pacifico pour le titre -->
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        .card.flex-row {
            flex-direction: row;
            min-height: 220px;
        }
        @media (max-width: 767.98px) {
            .card.flex-row {
                flex-direction: column;
            }
            .card.flex-row > .col-md-4,
            .card.flex-row > .col-md-8 {
                width: 100%;
                min-height: 160px;
            }
        }
        .card {
            border: 2px solid #ffc107;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 8px 32px 0 rgba(52, 58, 64, 0.10), 0 2px 8px 0 rgba(255,193,7,0.10);
            transition: transform 0.18s;
        }
        .card:hover {
            transform: translateY(-6px) scale(1.02);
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
        .btn-warning, .btn-danger {
            font-weight: 600;
        }
    </style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDelete(form) {
        Swal.fire({
            title: 'Suppression',
            text: "Admin, est-ce que tu veux vraiment supprimer ce livre ?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler',
            customClass: {
                confirmButton: 'btn btn-danger mx-2',
                cancelButton: 'btn btn-secondary mx-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
        return false;
    }
</script>
@endpush
