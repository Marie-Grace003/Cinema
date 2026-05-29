<?php

namespace App\Http\Controllers;

use App\Models\Film;

use App\Models\FilmAvenir;

use App\Models\Salle;

use App\Models\Projection;

use Carbon\Carbon;

use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function accueil()
    {
        $films = Film::with('categorie')->get(); // on prépare les films avec catégories
        $filmsAvenir = FilmAvenir::all(); // tu peux ajouter ->latest() si tu veux par date

        return view('public.accueil', compact('films', 'filmsAvenir')); // on envoie les films à la vue

    }

    public function showFilm(Film $film)
    {
        $film->load(['categorie', 'projections.salle']);
        return view('public.films.show', compact('film'));
    }

    public function reserver(\App\Models\Projection $projection)
    {
        $projection->load(['film', 'salle']);
        return view('public.reservations.create', compact('projection'));
    }



    public function projectionsParSalle($salleId)
    {
        // Trouver la salle
        $salle = Salle::findOrFail($salleId);

        // Récupérer toutes ses projections + films associés
        $projections = $salle->projections()->with('film')->get();

        return view('public.projections_par_salle', compact('salle', 'projections'));
    }

    public function projections(Request $request)
    {
        $query = Projection::with(['film', 'salle']); // Charger aussi le film et la salle pour éviter les requêtes en boucle

        if ($request->filled('date')) {
            $query->whereDate('date_projection', $request->input('date'));
        }

        $projections = $query->orderBy('date_projection')
            ->orderBy('heure_projection')
            ->get();

        return view('public.projections.index', compact('projections'));
    }

    public function projection()
    {
        // Récupérer la date sélectionnée depuis l'URL ou utiliser la date d'aujourd'hui par défaut
        $selectedDate = request()->query('date') ?
            Carbon::parse(request()->query('date')) :
            Carbon::today();

        // Si une date est spécifiée, rechercher les projections pour cette date précise
        // Sinon, récupérer toutes les projections futures
        if (request()->has('date')) {
            $projections = Projection::whereDate('date', $selectedDate)
                ->orderBy('heure', 'asc')
                ->get();
        } else {
            $projections = Projection::whereDate('date', '>=', Carbon::today())
                ->orderBy('date', 'asc')
                ->orderBy('heure', 'asc')
                ->get();
        }

        return view('public.projections.index', compact('projections', 'selectedDate'));
    }

    public function tarifs()
    {
        return view('public.tarifs');
    }
}
