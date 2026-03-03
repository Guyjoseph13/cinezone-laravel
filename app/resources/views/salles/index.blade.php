@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Liste des salles</h2>
        <a href="{{ route('salles.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Ajouter une salle</a>
    </div>

    <table class="w-full border">
        <thead>
            <tr class="bg-gray-100">
                <th class="border px-4 py-2">ID</th>
                <th class="border px-4 py-2">Nom</th>
                <th class="border px-4 py-2">Capacité</th>
                <th class="border px-4 py-2">Type d'écran</th>
                <th class="border px-4 py-2">Sonorisation</th>
                <th class="border px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($salles as $salle)
                <tr>
                    <td class="border px-4 py-2">{{ $salle->id }}</td>
                    <td class="border px-4 py-2">{{ $salle->nom }}</td>
                    <td class="border px-4 py-2">{{ $salle->capacite }}</td>
                    <td class="border px-4 py-2">{{ $salle->type_ecran }}</td>
                    <td class="border px-4 py-2">{{ $salle->sonorisation }}</td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('salles.edit', $salle->id) }}" class="text-blue-600 hover:underline">Modifier</a>

                        <form action="{{ route('salles.destroy', $salle->id) }}" method="POST" onsubmit="return confirm('Supprimer cette salle ?')" class="inline-block">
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
