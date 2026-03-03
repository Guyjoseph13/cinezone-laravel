@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto py-6">
    <h2 class="text-2xl font-semibold mb-4">
        {{ isset($tag) ? 'Modifier le tag' : 'Ajouter un tag' }}
    </h2>

    <form action="{{ isset($tag) ? route('tags.update', $tag) : route('tags.store') }}" method="POST" class="space-y-4">
        @csrf
        @if(isset($tag))
            @method('PUT')
        @endif

        <div>
            <label for="nom" class="block font-medium">Nom</label>
            <input type="text" name="nom" id="nom" class="w-full border px-3 py-2 rounded" value="{{ old('nom', $tag->nom ?? '') }}">
        </div>

        <div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                {{ isset($tag) ? 'Mettre à jour' : 'Créer' }}
            </button>
        </div>
    </form>
</div>
@endsection
