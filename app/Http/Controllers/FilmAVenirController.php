<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FilmAVenir;

class FilmAVenirController extends Controller
{
    /**
     * Afficher la liste des films à venir.
     */
    public function index()
    {
        $filmsAvenir = FilmAVenir::latest()->get();
        return view('films_avenir.index', compact('filmsAvenir'));
    }

    /**
     * Afficher le formulaire de création.
     */
    public function create()
    {
        return view('films_avenir.create');
    }

    /**
     * Enregistrer un nouveau film à venir.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'mois' => 'required|string',
            'annee' => 'required|integer',
            'affiche' => 'nullable|url',
        ]);

        $date_sortie = $request->mois . ' ' . $request->annee;

        FilmAVenir::create([
            'titre' => $request->titre,
            'date_sortie' => $date_sortie,
            'affiche' => $request->affiche,
        ]);

        return redirect()->route('films-avenir.index')->with('success', 'Film à venir ajouté avec succès.');
    }

    /**
     * Afficher le formulaire d'édition.
     */
    public function edit(FilmAVenir $films_avenir)
    {
        return view('films_avenir.edit', ['filmAvenir' => $films_avenir]);
    }

    /**
     * Mettre à jour un film à venir.
     */
    public function update(Request $request, FilmAVenir $films_avenir)
    {
        $request->validate([
            'titre' => 'required|string|max:255',
            'mois' => 'required|string',
            'annee' => 'required|integer',
            'affiche' => 'nullable|url',
        ]);

        $date_sortie = $request->mois . ' ' . $request->annee;

        $films_avenir->update([
            'titre' => $request->titre,
            'date_sortie' => $date_sortie,
            'affiche' => $request->affiche,
        ]);

        return redirect()->route('films-avenir.index')->with('success', 'Film à venir modifié avec succès.');
    }

    /**
     * Supprimer un film à venir.
     */
    public function destroy(FilmAVenir $films_avenir)
    {
        $films_avenir->delete();
        return redirect()->route('films-avenir.index')->with('success', 'Film à venir supprimé avec succès.');
    }
}
