@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-6">
    <h2 class="text-2xl font-bold mb-4">Ajouter un film</h2>

    @if ($errors->any())
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('films.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-4">
            <label for="titre" class="block text-gray-700 font-semibold">Titre</label>
            <input type="text" name="titre" id="titre"
                   class="w-full border rounded px-3 py-2 mt-1"
                   value="{{ old('titre') }}" required>
        </div>

        <div class="mb-4">
            <label for="duree" class="block text-gray-700 font-semibold">Durée (en minutes)</label>
            <input type="number" name="duree" id="duree"
                   class="w-full border rounded px-3 py-2 mt-1"
                   value="{{ old('duree') }}" required>
        </div>

        <div class="mb-4">
            <label for="image" class="block text-gray-700 font-semibold">Image (affiche)</label>
            <input type="file" name="image" id="image"
                   accept="image/*"
                   class="w-full border rounded px-3 py-2 mt-1">
        </div>

        <div class="mb-4">
            <label for="categorie_id" class="block text-gray-700 font-semibold">Catégorie</label>
            <select name="categorie_id" id="categorie_id"
                    class="w-full border rounded px-3 py-2 mt-1" required>
                <option value="">-- Choisir --</option>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
                        {{ $categorie->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="salle_id" class="block text-gray-700 font-semibold">Salle</label>
            <select name="salle_id" id="salle_id"
                    class="w-full border rounded px-3 py-2 mt-1" required>
                <option value="">-- Choisir --</option>
                @foreach ($salles as $salle)
                    <option value="{{ $salle->id }}" {{ old('salle_id') == $salle->id ? 'selected' : '' }}>
                        {{ $salle->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label for="synopsis" class="block text-gray-700">Synopsis</label>
            <textarea name="synopsis" class="form-input w-full" required>{{ old('synopsis', $film->synopsis ?? '') }}</textarea>

        </div>
        <div class="mb-4">
            <label for="trailer_url" class="block text-sm font-semibold">URL Bande-annonce</label>
            <input type="text" id="trailer_url" name="trailer_url" value="{{ old('trailer_url', $film->trailer_url ?? '') }}"
                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
        </div>



        <div class="flex justify-end space-x-2">
            <a href="{{ route('films.index') }}" class="text-gray-600 hover:underline">Annuler</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Enregistrer
            </button>
        </div>
    </form>
</div>
@endsection
