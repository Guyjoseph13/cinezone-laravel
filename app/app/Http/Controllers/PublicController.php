<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Projection;
use Illuminate\Http\Request;
use App\Models\Salle;


class PublicController extends Controller
{
    public function home()
    {
        $films = Film::with('tags')->get();  // Charger les films avec leurs tags

    // Vérification que la variable films n'est pas vide
    if (!$films) {
        dd('Aucun film trouvé');
    }

    return view('public.home', compact('films'));
    }

    public function projections()
    {
        $projections = Projection::all(); // Ou selon votre logique
        return view('public.projections', compact('projections'));
    }

    public function salles()
{
    $salles = Salle::all();
    return view('public.salles', compact('salles'));
}
public function filmsParSalle(Salle $salle)
{


    $films = $salle->films;
    $projections = $salle->projections()->with('film')->orderBy('date_projection')->get();
    ;

    return view('public.salles_films', compact('salle', 'films', 'projections'));

}

public function show($id)
{
    $film = Film::with('projections', 'categorie')->find($id);

    if (!$film) {
        return redirect()->route('public.home')->with('error', 'Film non trouvé');
    }

    $films = Film::take(5)->get();  // Prend 5 films pour le carrousel

    return view('public.show', compact('film', 'films'));
}



}
