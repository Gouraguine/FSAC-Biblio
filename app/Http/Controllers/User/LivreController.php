<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Livre;

class LivreController extends Controller
{
    public function index(Request $request)
    {
        $query = Livre::query();

        if ($request->has('search')) {
            $query->where('titre', 'like', '%' . $request->search . '%');
        }

        $livres = $query->paginate(10);

        return view('user.livres.index', compact('livres'));
    }
    public function show($id)
    {
        $livre = Livre::findOrFail($id);
        return view('user.livres.show', compact('livre'));
    }
}


