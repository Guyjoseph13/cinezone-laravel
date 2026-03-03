@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-6">
    <h2 class="text-2xl font-bold mb-4">Modifier la salle</h2>

    <form method="POST" action="{{ route('salles.update', $salle->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label for="nom" class="block text-gray-700">Nom de la salle</label>
            <input type="text" name="nom" id="nom" class="w-full border rounded px-3 py-2 mt-1"
                   value="{{ old('nom', $salle->nom) }}" required>
        </div>

        <div class="mb-4">
            <label for="capacite" class="block text-gray-700">Capacité</label>
            <input type="number" name="capacite" id="capacite" class="w-full border rounded px-3 py-2 mt-1"
                   value="{{ old('capacite', $salle->capacite) }}" required>
        </div>

        <div class="mb-4">
            <label for="type_ecran" class="block text-gray-700">Type d'écran</label>
            <input type="text" name="type_ecran" id="type_ecran" class="w-full border rounded px-3 py-2 mt-1"
                   value="{{ old('type_ecran', $salle->type_ecran) }}" required>
        </div>

        <div class="mb-4">
            <label for="sonorisation" class="block text-gray-700">Sonorisation</label>
            <input type="text" name="sonorisation" id="sonorisation" class="w-full border rounded px-3 py-2 mt-1"
                   value="{{ old('sonorisation', $salle->sonorisation) }}" required>
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('salles.index') }}" class="text-gray-600 hover:underline">Annuler</a>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Mettre à jour</button>
        </div>
    </form>
</div>
@endsection
