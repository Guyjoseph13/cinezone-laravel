<?php

namespace App\Http\Controllers;

use App\Models\Projection;
use App\Models\Film;
use App\Models\Salle;
use Illuminate\Http\Request;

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
        $films = Film::all();
        $salles = Salle::all();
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
            'heure_projection' => 'required',
        ]);

        Projection::create($request->all());

        return redirect()->route('projections.index')->with('success', 'Projection ajoutée avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Projection $projection)
    {
        $films = Film::all();
        $salles = Salle::all();
        return view('projections.edit', compact('projection', 'films', 'salles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Projection $projection)
    {
        $request->validate([
            'film_id' => 'required|exists:films,id',
            'salle_id' => 'required|exists:salles,id',
            'date_projection' => 'required|date',
            'heure_projection' => 'required',
        ]);

        $projection->update($request->all());

        return redirect()->route('projections.index')->with('success', 'Projection mise à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Projection $projection)
    {
        $projection->delete();

        return redirect()->route('projections.index')->with('success', 'Projection supprimée avec succès !');

    }

}
