@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto py-6">
    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-semibold">Liste des tags</h2>
        <a href="{{ route('tags.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">Ajouter un tag</a>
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
            @foreach ($tags as $tag)
                <tr>
                    <td class="border px-4 py-2">{{ $tag->id }}</td>
                    <td class="border px-4 py-2">{{ $tag->nom }}</td>
                    <td class="border px-4 py-2">
                        <a href="{{ route('tags.edit', $tag) }}" class="text-blue-600">Modifier</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
