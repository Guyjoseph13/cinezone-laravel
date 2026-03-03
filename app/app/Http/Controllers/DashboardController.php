<?php

namespace App\Http\Controllers;
use App\Models\Film;
use App\Models\Salle;
use App\Models\Categorie;
use App\Models\Projection;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $nbFilms = Film::count();
        $nbSalles = Salle::count();
        $nbCategories = Categorie::count();
        $nbProjections = Projection::count();

        return view('dashboard', compact('nbFilms', 'nbSalles', 'nbCategories', 'nbProjections'));
    }
}
