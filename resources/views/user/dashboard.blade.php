{{-- resources/views/user/dashboard.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="user-dashboard-bg" style="min-height: 100vh;">
        <div class="container pt-5">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="card shadow-lg border-0 animate__animated animate__fadeInDown welcome-card mb-5" style="border-radius: 22px;">
                        <div class="card-body text-center py-5">
                            <h1 class="fw-bold mb-3" style="font-family: 'Pacifico', cursive; color:#343a40; letter-spacing:1px;">
                                <i class="bi bi-person-circle me-2" style="color:#2196f3;"></i>
                                Bienvenue {{ Auth::user()->name }}
                            </h1>
                            <p class="mb-4" style="color:#495057; font-size:1.15rem;">
                                Heureux de vous revoir !<br>
                                Vous pouvez consulter et rechercher les livres de notre bibliothèque ici.
                            </p>
                            <a href="{{ route('user.livres.index') }}" class="btn btn-primary btn-lg px-4 animate__animated animate__pulse animate__infinite">
                                <i class="bi bi-book me-2"></i>Voir tous les livres
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            
            <div class="row">
                <div class="col-12 mb-3">
                    <h3 class="fw-bold" style="color:#2196f3;">Exemple : Catégorie "Informatique"</h3>
                </div>
                @php
                    use App\Models\Livre;
                    $livres = Livre::where('categorie', 'Informatique')->take(6)->get();
                @endphp
                @forelse($livres as $livre)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <a href="{{ route('user.livres.show', $livre->id) }}" class="text-decoration-none">
                            <div class="card h-100 shadow-sm book-card animate__animated animate__fadeInUp" style="border-radius: 16px;">
                                @if($livre->image)
                                    <img src="{{ asset('storage/' . $livre->image) }}" class="card-img-top" alt="{{ $livre->titre }}" style="height: 180px; object-fit: cover; border-top-left-radius: 16px; border-top-right-radius: 16px;">
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title fw-bold" style="color:#343a40;">{{ $livre->titre }}</h5>
                                    <p class="card-text mb-1" style="color:#2196f3;"><i class="bi bi-person"></i> {{ $livre->auteur }}</p>
                                    <p class="card-text" style="color:#495057; font-size:0.98rem;">
                                        {{ \Illuminate\Support\Str::limit($livre->resume, 60, '...') }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info">Aucun livre "Informatique" trouvé.</div>
                    </div>
                @endforelse
            </div>

            {{-- Exemple catégorie Physique --}}
            <div class="row mt-5">
                <div class="col-12 mb-3">
                    <h3 class="fw-bold" style="color:#795548;">Exemple : Catégorie "Physique"</h3>
                </div>
                @php
                    $livresPhysique = Livre::where('categorie', 'like', '%Physique%')->take(6)->get();
                @endphp
                @forelse($livresPhysique as $livre)
                    <div class="col-md-6 col-lg-4 mb-4">
                        <a href="{{ route('user.livres.show', $livre->id) }}" class="text-decoration-none">
                            <div class="card h-100 shadow-sm book-card animate__animated animate__fadeInUp" style="border-radius: 16px;">
                                @if($livre->image)
                                    <img src="{{ asset('storage/' . $livre->image) }}" class="card-img-top" alt="{{ $livre->titre }}" style="height: 180px; object-fit: cover; border-top-left-radius: 16px; border-top-right-radius: 16px;">
                                @endif
                                <div class="card-body">
                                    <h5 class="card-title fw-bold" style="color:#343a40;">{{ $livre->titre }}</h5>
                                    <p class="card-text mb-1" style="color:#795548;"><i class="bi bi-person"></i> {{ $livre->auteur }}</p>
                                    <p class="card-text" style="color:#495057; font-size:0.98rem;">
                                        {{ \Illuminate\Support\Str::limit($livre->resume, 60, '...') }}
                                    </p>
                                </div>
                            </div>
                        </a>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info">Aucun livre "Physique" trouvé.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
    <style>
        body {
            background: none !important;
            overflow-x: hidden;
        }
        .user-dashboard-bg {
            min-height: 100vh;
            width: 100%;
            background: none !important;
            padding: 0;
            margin: 0;
        }
        .welcome-card {
            background: url('{{ asset('images/book.jpg') }}') center center / cover no-repeat fixed;
            background-blend-mode: lighten;
            background-color: rgba(255,255,255,0.93);
            border-radius: 22px;
            box-shadow: 0 8px 32px 0 rgba(52, 58, 64, 0.13), 0 2px 8px 0 rgba(33,150,243,0.10);
        }
        .card {
            background: rgba(255,255,255,0.97);
            border-radius: 22px;
        }
        .book-card {
            transition: transform 0.18s, box-shadow 0.18s;
        }
        .book-card:hover {
            transform: translateY(-4px) scale(1.03);
            box-shadow: 0 12px 36px 0 rgba(33,150,243,0.13);
        }
        .btn-primary {
            background: linear-gradient(90deg, #2196f3, #343a40);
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
    </style>
@endsection
