@extends('layouts.public')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-3xl font-bold mb-6 text-yellow-400">Horaires des Projections</h1>

    <div class="overflow-x-auto">
        <table class="w-full table-auto border border-gray-200 dark:border-gray-700">
            <thead class="bg-yellow-400 text-white">
                <tr>
                    <th class="p-3 text-left">Date</th>
                    <th class="p-3 text-left">Heure</th>
                    <th class="p-3 text-left">Film</th>
                    <th class="p-3 text-left">Salle</th>
                    <th class="p-3 text-left">Action</th>
                </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-200">
                @forelse($projections as $projection)
                <tr class="border-b border-gray-200 dark:border-gray-700">
                    <td class="p-3">{{ \Carbon\Carbon::parse($projection->date)->format('d/m/Y') }}</td>
                    <td class="p-3">{{ \Carbon\Carbon::parse($projection->heure)->format('H:i') }}</td>
                    <td class="p-3">{{ $projection->film->titre }}</td>
                    <td class="p-3">{{ $projection->salle->nom }}</td>
                    <td class="p-3">
                        <a href="{{ route('projections.show', $projection->id) }}"
                           class="bg-yellow-400 text-white px-4 py-2 rounded hover:bg-yellow-500 transition">
                            Voir détails
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center p-4">Aucune projection disponible.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
