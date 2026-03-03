@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Liste des catégories</h2>
        <a href="{{ route('categories.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Ajouter une catégorie</a>
    </div>

    <table class="w-full border">
        <thead class="bg-gray-100">
            <tr>
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Nom</th>
                <th class="border px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $categorie)
                <tr>
                    <td class="border px-4 py-2">{{ $categorie->id }}</td>
                    <td class="border px-4 py-2">{{ $categorie->nom }}</td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('categories.edit', $categorie) }}" class="text-blue-600">Modifier</a>
                        <form action="{{ route('categories.destroy', $categorie->id) }}" method="POST" onsubmit="return confirm('Supprimer cette salle ?')" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
