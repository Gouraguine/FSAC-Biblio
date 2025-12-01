<!-- filepath: c:\xampp\htdocs\biblioFSAC\resources\views\admin\users\index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4" style="font-family: 'Pacifico', cursive; font-size:2.2rem; color:#343a40; letter-spacing:1px; text-align:center;">
        <i class="bi bi-people-fill me-2" style="color:#ffc107;"></i>
        Liste des utilisateurs
    </h1>
    <div class="table-responsive">
        <table class="table table-bordered table-hover shadow-sm bg-white animate__animated animate__fadeInUp" style="border-radius: 14px; overflow: hidden;">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Date d'inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->created_at->format('d/m/Y') }}</td>
                    <td>
                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" style="display:inline;" onsubmit="return confirmDeleteUser(this);">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">
                                <i class="bi bi-trash"></i> Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
<!-- Google Fonts Pacifico pour le titre -->
<link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<style>
    .table {
        border-radius: 14px;
        overflow: hidden;
        background: #fff;
    }
    .table thead th {
        background: linear-gradient(90deg, #343a40, #495057);
        color: #ffc107;
        border: none;
        font-weight: 600;
        letter-spacing: 1px;
        font-size: 1.07rem;
    }
    .table-bordered > :not(caption) > * > * {
        border-color: #ffc107;
    }
    .btn-warning, .btn-danger {
        font-weight: 600;
        letter-spacing: 0.5px;
    }
    .btn-warning {
        background: #ffc107;
        color: #343a40;
        border: none;
    }
    .btn-warning:hover {
        background: #ffcd39;
        color: #343a40;
    }
    .btn-danger {
        background: linear-gradient(90deg, #d9534f, #b52a1b);
        border: none;
    }
    .btn-danger:hover {
        background: #b52a1b;
        color: #fff;
    }
</style>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function confirmDeleteUser(form) {
        Swal.fire({
            title: 'Suppression',
            text: "Admin, est-ce que tu veux vraiment supprimer cet utilisateur ?",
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