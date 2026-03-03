<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Categorie;
use App\Models\Salle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;






class FilmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $films = Film::with(['categorie', 'salle'])->get(); // Charger la catégorie et la salle associées
        return view('films.index', compact('films'));


    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Categorie::all(); // Récupérer toutes les catégories
        $salles = Salle::all(); // Récupérer toutes les salles

        return view('films.create', compact('categories', 'salles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required|unique:films',
            'categorie_id' => 'required|exists:categories,id', // Utiliser 'categorie_id' et s'assurer que la catégorie existe
            'duree' => 'required|integer|min:1',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'synopsis' => 'required|string',
            'trailer_url' => 'nullable|url',
        ]);

        $data = $request->all();

        // Gérer l'upload de l'image si présente
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('films', 'public');
        }

        // Créer le film avec les données validées
        Film::create([
            'titre' => $data['titre'],
            'categorie_id' => $data['categorie_id'], // Utiliser 'categorie_id' ici
            'salle_id' => $data['salle_id'],
            'duree' => $data['duree'],
            'image' => $data['image'] ?? null,
            'synopsis' => $request->synopsis, // <- Ajouté ici
            'trailer_url' => 'nullable|url'
        ]);

        $request->validate([
    'trailer_url' => 'nullable|url',  // Vérifie que l'URL est valide
]);

        return redirect()->route('films.index')->with('success', 'Film ajouté avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $film = Film::with('projections.salle', 'categorie')->findOrFail($id);
        $films = Film::latest()->take(10)->get(); // si tu as aussi besoin d'autres films pour un carrousel

        return view('films.show', compact('film', 'films'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Film $film)
    {
        $categories = Categorie::all(); // Récupérer toutes les catégories
        $salles = Salle::all(); // Récupérer toutes les salles

        return view('films.edit', compact('film', 'categories', 'salles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Film $film)
    {
        $request->validate([
            'titre' => 'required|unique:films,titre,' . $film->id,
            'categorie_id' => 'required|exists:categories,id',
            'duree' => 'required|integer|min:1',
            'synopsis' => 'required|string',
            'salle_id' => 'required|exists:salles,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'trailer_url' => 'nullable|url',
        ]);

        $film->titre = $request->titre;
        $film->duree = $request->duree;
        $film->categorie_id = $request->categorie_id;
        $film->salle_id = $request->salle_id;
        $film->synopsis = $request->synopsis;



        if ($request->hasFile('image')) {
            // Supprimer l’ancienne image
            if ($film->image && Storage::disk('public')->exists($film->image)) {
                Storage::disk('public')->delete($film->image);
            }

            // Enregistrer la nouvelle image
            $path = $request->file('image')->store('images', 'public');
            $film->image = $path;
        }

        $film->save();


        return redirect()->route('films.index')->with('success', 'Film mis à jour avec succès');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Film $film)
    {
        $film->delete(); // Supprimer le film

        return redirect()->route('films.index')->with('success', 'Film supprimé avec succès !');
    }
}
