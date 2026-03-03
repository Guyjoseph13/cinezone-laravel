@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-6">
    <h1 class="text-2xl font-bold mb-4">Liste des projections</h1>

    <a href="{{ route('projections.create') }}"
       class="mb-4 inline-block bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Nouvelle projection
    </a>

    <table class="w-full border text-left">
        <thead>
            <tr class="bg-gray-100">
                <th class="p-2">Film</th>
                <th class="p-2">Salle</th>
                <th class="p-2">Date</th>
                <th class="p-2">Heure</th>
                <th class="p-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($projections as $projection)
                <tr class="border-t">
                    <td class="p-2">{{ $projection->film?->titre ?? 'Film inconnu' }}</td>
                    <td class="p-2">{{ $projection->salle?->nom ?? 'Salle inconnue' }}</td>
                    <td class="p-2">{{ \Carbon\Carbon::parse($projection->date_projection)->format('d/m/Y') }}</td>
                    <td class="p-2">{{ \Carbon\Carbon::parse($projection->heure_projection)->format('H\hi') }}</td>
                    <td class="p-2">
                        <a href="{{ route('projections.edit', $projection) }}" class="text-blue-600">Modifier</a>

                        <form action="{{ route('projections.destroy', $projection) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 ml-2" onclick="return confirm('Supprimer cette projection ?')">
                                Supprimer
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
