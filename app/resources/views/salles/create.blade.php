@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto bg-white p-6 rounded-lg shadow-md mt-10">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Ajouter une salle</h2>

    <form method="POST" action="{{ route('salles.store') }}">
        @csrf

        <div class="mb-4">
            <label for="nom" class="block text-gray-700 font-medium mb-1">Nom de la salle</label>
            <input type="text" name="nom" id="nom" required
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-4">
            <label for="capacite" class="block text-gray-700 font-medium mb-1">Capacité</label>
            <input type="number" name="capacite" id="capacite" required
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-4">
            <label for="type_ecran" class="block text-gray-700 font-medium mb-1">Type d'écran</label>
            <input type="text" name="type_ecran" id="type_ecran"
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="mb-6">
            <label for="sonorisation" class="block text-gray-700 font-medium mb-1">Sonorisation</label>
            <input type="text" name="sonorisation" id="sonorisation"
                class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="flex justify-end space-x-3">
            <a href="{{ route('salles.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-600 hover:bg-gray-100">Annuler</a>
            <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
