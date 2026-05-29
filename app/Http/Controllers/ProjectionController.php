<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Projection;
use App\Models\Salle;
use App\Models\Film;

class ProjectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projections = Projection::with(['film', 'salle'])->get();
        return view('projections.index', compact('projections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $films = Film::all();  // Si tu as une liste de films à associer à une projection
        $salles = Salle::all();  // Si tu as une liste de salles à associer à une projection
        return view('projections.create', compact('films', 'salles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'film_id' => 'required|exists:films,id',
            'salle_id' => 'required|exists:salles,id',
            'date_projection' => 'required|date',
            'heure_projection' => 'required|date_format:H:i',
        ]);

        Projection::create($request->all());
        return redirect()->route('projections.index')->with('success', 'Projection créée avec succès!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $projection = Projection::with(['film', 'salle'])->findOrFail($id);
        
        return view('projections.show', compact('projection'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $projection = Projection::findOrFail($id);
        $films = Film::all();
        $salles = Salle::all();
        return view('projections.edit', compact('projection', 'films', 'salles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'film_id' => 'required|exists:films,id',
            'salle_id' => 'required|exists:salles,id',
            'date_projection' => 'required|date',
            'heure_projection' => 'required|date_format:H:i',
        ]);

        $projection = Projection::findOrFail($id);
        $projection->update($request->all());
        return redirect()->route('projections.index')->with('success', 'Projection mise à jour avec succès!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $projection = Projection::findOrFail($id);
        $projection->delete();
        return redirect()->route('projections.index')->with('success', 'Projection supprimée avec succès!');
    }
}
