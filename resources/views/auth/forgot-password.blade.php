@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card shadow-lg p-4" style="max-width: 420px; width:100%; border-radius: 18px; background: linear-gradient(120deg, #f8fafc 80%, #e3f2fd 100%); border:2px solid #2196f3;">
        <h2 class="fw-bold mb-3 text-center" style="color:#2196f3;">
            <i class="bi bi-lock"></i> Mot de passe oublié
        </h2>
        <div class="mb-4 text-sm text-secondary text-center">
            {{ __('Mot de passe oublié ? Aucun problème. Indiquez votre adresse e-mail et nous vous enverrons un lien pour réinitialiser votre mot de passe.') }}
        </div>

        @if (session('status'))
            <div class="alert alert-success mb-3">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Adresse e-mail</label>
                <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="text-danger mt-2">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-gradient px-4">
                    <i class="bi bi-envelope"></i> Envoyer le lien
                </button>
            </div>
        </form>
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
</style>
@endsection
