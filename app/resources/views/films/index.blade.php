@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto py-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Liste des films</h2>
        <a href="{{ route('films.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Ajouter
        </a>
    </div>

    <table class="w-full border text-sm table-auto">
        <thead>
            <tr class="bg-gray-100 text-left">
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Image</th>
                <th class="border px-4 py-2">Titre</th>
                <th class="border px-4 py-2">Durée</th>
                <th class="border px-4 py-2">Catégorie</th>
                <th class="border px-4 py-2">Salle</th>
                <th class="border px-4 py-2">Synopsis</th> <!-- ✅ Ajouté -->
                <th class="border px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($films as $film)
            <tr class="hover:bg-gray-50">
                <td class="border px-4 py-2">{{ $film->id }}</td>

                <td class="border px-4 py-2">
                    @if ($film->image)
                        <img src="{{ asset('storage/' . $film->image) }}" alt="Affiche"
                             class="w-16 h-auto rounded shadow">
                    @else
                        <span class="text-gray-400 italic">Aucune image</span>
                    @endif
                </td>

                <td class="border px-4 py-2">{{ $film->titre }}</td>
                <td class="border px-4 py-2">{{ $film->duree ?? '—' }} min</td>
                <td class="border px-4 py-2">{{ $film->categorie->nom ?? '—' }}</td>
                <td class="border px-4 py-2">{{ $film->salle->nom ?? '_' }}</td>
                <td class="border px-4 py-2">
                    @if ($film->image)
                        <img src="{{ asset('storage/' . $film->image) }}" alt="Affiche" class="w-16 h-auto rounded shadow">
                    @else
                        <span class="text-gray-400 italic">Aucune image</span>
                    @endif
                </td>

                <td class="border px-4 py-2">
                    {{ Str::limit($film->synopsis, 80, '...') ?? '—' }}
                </td>

                <td class="border px-4 py-2 space-x-2">
                    <a href="{{ route('films.edit', $film->id) }}"
                       class="text-blue-600 hover:underline">Modifier</a>
                    <form action="{{ route('films.destroy', $film->id) }}" method="POST" onsubmit="return confirm('Supprimer ce film ?')" class="inline-block">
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
