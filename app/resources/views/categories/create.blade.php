@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto py-10">
    <h2 class="text-2xl font-bold mb-6">Ajouter une catégorie</h2>

    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('categories.store') }}" class="bg-white shadow rounded p-6 space-y-4">
        @csrf

        <div>
            <label for="nom" class="block text-gray-700 font-semibold mb-1">Nom de la catégorie</label>
            <input type="text" name="nom" id="nom"
                   class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                   value="{{ old('nom') }}" required>
        </div>

        <div class="flex justify-end space-x-2">
            <a href="{{ route('categories.index') }}" class="text-gray-600 hover:underline">Annuler</a>
            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">Enregistrer</button>
        </div>
    </form>
</div>
@endsection
