<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Film;
use App\Models\Categorie;


class FilmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $films = Film::with('categorie')->get(); // Récupère tous les films avec leur catégorie

        return view('films.index', compact('films'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Categorie::all(); // Pour remplir le champ de sélection de catégorie

        return view('films.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'affiche' => 'nullable|url',
            'duree' => 'nullable|string',
            'acteurs' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'bande_annonce' => 'nullable|url',
        ]);

        Film::create([
            'titre' => $request->titre,
            'description' => $request->description,
            'categorie_id' => $request->categorie_id,
            'affiche' => $request->affiche,
            'duree' => $request->duree,
            'acteurs' => $request->acteurs,
            'bande_annonce' => $request->bande_annonce,
        ]);

        return redirect()->route('films.index')->with('success', 'Film ajouté avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        // Trouver le film par son ID
        $film = Film::findOrFail($id);

        // Retourner la vue avec les détails du film
        return view('films.show', compact('film'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $film = Film::findOrFail($id);
        $categories = Categorie::all();

        return view('films.edit', compact('film', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'description' => 'nullable|string',
            'categorie_id' => 'required|exists:categories,id',
            'affiche' => 'nullable|url',
            'duree' => 'nullable|string',
            'acteurs' => 'nullable|string',
            'bande_annonce' => 'nullable|url',
        ]);

        $film = Film::findOrFail($id);
        $film->update($request->all());

        return redirect()->route('films.index')->with('success', 'Film mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $film = Film::findOrFail($id);
        $film->delete();

        return redirect()->route('films.index')->with('success', 'Film supprimé avec succès !');
    }
}
