<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $salles = Salle::all();
        return view('salles.index', compact('salles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('salles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'nom' => 'required|unique:salles',
            'capacite' => 'required|integer|min:1',
            'type_ecran' => 'required',
            'sonorisation' => 'required',
        ]);

        Salle::create($request->all());

        return redirect()->route('salles.index')->with('success', 'Salle ajoutée avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Salle $salle)
    {
        return view('salles.edit', compact('salle'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Salle $salle)
    {
        $request->validate([
            'nom' => 'required|unique:salles,nom,' . $salle->id,
            'capacite' => 'required|integer|min:1',
            'type_ecran' => 'required',
            'sonorisation' => 'required',
        ]);

        $salle->update($request->all());

        return redirect()->route('salles.index')->with('success', 'Salle mise à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Salle $salle)
    {
        $salle->delete();

        return redirect()->route('salles.index')->with('success', 'Salle supprimée avec succès !');
    }
}
