@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Liste des Livres</h1>

    <form method="GET" action="{{ route('user.livres.index') }}" class="mb-4">
        <input type="text" name="search" class="form-control mb-2" placeholder="Rechercher un livre par titre..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Rechercher</button>
    </form>

    @if ($livres->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Image</th> <!-- Added column for image -->
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Catégorie</th>
                    <th>Disponible</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($livres as $livre)
                    <tr>
                        <td>
                            @if($livre->image)
                                <img src="{{ asset('storage/' . $livre->image) }}" alt="Image du livre" width="60" height="80">
                            @else
                                <span>Aucune image</span>
                            @endif
                        </td>
                        <td>{{ $livre->titre }}</td>
                        <td>{{ $livre->auteur }}</td>
                        <td>{{ $livre->categorie }}</td>
                        <td>
                            @if ($livre->disponible)
                                <span class="badge bg-success">Oui</span>
                            @else
                                <span class="badge bg-danger">Non</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $livres->links() }}
    @else
        <p>Aucun livre trouvé.</p>
    @endif
</div>
@endsection
