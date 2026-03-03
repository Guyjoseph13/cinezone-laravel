@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-6">
    <h2 class="text-2xl font-bold mb-4">Modifier le film</h2>

    <form method="POST" action="{{ route('films.update', $film->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="titre" class="block text-gray-700">Titre</label>
            <input type="text" name="titre" id="titre" class="w-full border rounded px-3 py-2 mt-1"
                   value="{{ old('titre', $film->titre) }}" required>
        </div>

        <div class="mb-4">
            <label for="duree" class="block text-gray-700">Durée (en minutes)</label>
            <input type="number" name="duree" id="duree" class="w-full border rounded px-3 py-2 mt-1"
                   value="{{ old('duree', $film->duree) }}" required>
        </div>

        <div class="mb-4">
            <label for="image" class="block text-gray-700">Changer l'image (optionnel)</label>
            <input type="file" name="image" id="image" class="w-full border rounded px-3 py-2 mt-1" accept="image/*">
            @if ($film->image)
                <p class="mt-2 text-sm text-gray-500">Image actuelle :</p>
                <img src="{{ asset('storage/' . $film->image) }}" alt="Image actuelle" class="h-32 mt-1 rounded shadow">
            @endif
        </div>

        <div class="mb-4">
            <label for="categorie_id" class="block text-gray-700">Catégorie</label>
            <select name="categorie_id" id="categorie_id" class="w-full border rounded px-3 py-2 mt-1" required>
                @foreach($categories as $categorie)
                    <option value="{{ $categorie->id }}" @if($categorie->id == $film->categorie_id) selected @endif>
                        {{ $categorie->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label for="salle_id" class="block text-gray-700">Salle</label>
            <select name="salle_id" id="salle_id" class="w-full border rounded px-3 py-2 mt-1" required>
                @foreach($salles as $salle)
                    <option value="{{ $salle->id }}" @if($salle->id == $film->salle_id) selected @endif>
                        {{ $salle->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-4">
            <label for="synopsis" class="block text-gray-700">Synopsis</label>
            <textarea name="synopsis" ...>{{ old('synopsis', $film->synopsis) }}</textarea>
        </div>
        <div class="mb-4">
            <label for="trailer_url" class="block text-sm font-semibold">URL Bande-annonce</label>
            <input type="text" id="trailer_url" name="trailer_url" value="{{ old('trailer_url', $film->trailer_url ?? '') }}"
                   class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
        </div>



        <div class="flex justify-end space-x-2">
            <a href="{{ route('films.index') }}" class="text-gray-600 hover:underline">Annuler</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection
