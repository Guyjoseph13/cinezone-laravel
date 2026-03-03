@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-6">
    <h2 class="text-2xl font-semibold mb-4">
        {{ isset($categorie) ? 'Modifier la catégorie' : 'Ajouter une catégorie' }}
    </h2>

    <form action="{{ isset($categorie) ? route('categories.update', $categorie->id) : route('categories.store') }}" method="POST" class="space-y-4">
        @csrf
        @if(isset($categorie))
            @method('PUT')
        @endif

        <div>
            <label for="nom" class="block font-medium">Nom</label>
            <input type="text" name="nom" id="nom" class="w-full border px-3 py-2 rounded" value="{{ old('nom', $categorie->nom ?? '') }}">
        </div>

        <div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                {{ isset($categorie) ? 'Mettre à jour' : 'Créer' }}
            </button>
        </div>
    </form>
</div>
@endsection
