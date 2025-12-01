<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LivreController extends Controller
{
    // Constructeur pour appliquer le middleware d'authentification
    public function dashboard()
{
    $totalLivres = Livre::count();
    $livresDisponibles = Livre::where('disponible', true)->count();
    $livresEmpruntes = Livre::where('disponible', false)->count();

    return view('admin.dashboard', compact('totalLivres', 'livresDisponibles', 'livresEmpruntes'));
}
    // Afficher la liste des livres
    public function index()
    {
        $livres = Livre::all();
        return view('admin.livres.index', compact('livres'));
    }

    // Afficher le formulaire de création de livre
    public function create()
    {
        return view('admin.livres.create');
    }

    // Enregistrer un nouveau livre
    public function store(Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'auteur' => 'required|string|max:255',
            'auteur_description' => 'nullable|string',
            'categorie' => 'required|string|max:255',
            'resume' => 'nullable|string',
            'disponible' => 'required|boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('livres', 'public');
        }

        \App\Models\Livre::create($validated);

        return redirect()->route('admin.livres.index')->with('success', 'Livre ajouté avec succès !');
    }

    // Afficher le formulaire de modification d'un livre
    public function edit(Livre $livre)
    {
        return view('admin.livres.edit', compact('livre'));
    }

    // Mettre à jour un livre
    public function update(Request $request, $id)
    {
        $livre = \App\Models\Livre::findOrFail($id);

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'auteur' => 'required|string|max:255',
            'auteur_description' => 'nullable|string',
            'categorie' => 'required|string|max:255',
            'resume' => 'nullable|string',
            'disponible' => 'required|boolean',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('livres', 'public');
        }

        $livre->update($validated);

        return redirect()->route('admin.livres.index')->with('success', 'Livre modifié avec succès !');
    }

    // Supprimer un livre
    public function destroy(Livre $livre)
    {
        if ($livre->image && Storage::exists('public/' . $livre->image)) {
            Storage::delete('public/' . $livre->image);
        }

        $livre->delete();

        return redirect()->route('admin.livres.index');
    }
}




