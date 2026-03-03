@extends('layouts.public')

@section('content')
<section class="dark:bg-gray-900 mt-12">
<div class="container mx-auto px-4 py-6 g-white dark:bg-gray-900">
    <h1 class="text-3xl font-bold mb-6 text-center text-gray-800 dark:text-white">
        Films dans la salle : {{ $salle->nom }}
    </h1>

    @if($films->isEmpty())
        <p class="text-center text-gray-600 dark:text-gray-400">Aucun film dans cette salle.</p>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($films as $film)
                <div class="bg-white dark:bg-gray-800 border dark:border-gray-700 rounded-lg p-4 shadow hover:shadow-lg transition-transform duration-300 ease-in-out">
                    @if($film->image)
                        <img src="{{ asset('storage/' . $film->image) }}" alt="{{ $film->titre }}" class="w-full h-48 object-cover rounded mb-4">
                    @else
                        <div class="w-full h-48 bg-gray-200 dark:bg-gray-700 rounded mb-4 flex items-center justify-center text-gray-400">
                            Pas d'image
                        </div>
                    @endif

                    <h2 class="text-xl font-semibold text-indigo-600 dark:text-indigo-400 mb-2">{{ $film->titre }}</h2>
                    <p class="text-gray-700 dark:text-gray-300">{{ \Illuminate\Support\Str::limit($film->description, 100) }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Durée : {{ $film->duree }} min</p>
                </div>
            @endforeach
        </div>
    @endif
    <hr class="my-12 border-gray-300 dark:border-gray-600">

<h2 class="text-3xl font-bold mb-12 text-center text-gray-800 dark:text-white">
    Projections à venir dans cette salle
</h2>

@if($projections->isEmpty())
    <p class="text-center text-gray-500 dark:text-gray-400">Aucune projection prévue pour le moment.</p>
@else
    <div class="max-w-7xl mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @foreach($projections as $projection)
            <div class="bg-gradient-to-r from-indigo-500 via-indigo-600 to-indigo-700 p-8 rounded-lg shadow-xl hover:scale-105 transform transition duration-300 ease-in-out">
                <div class="text-center">
                    <h3 class="text-2xl font-bold text-white mb-4">
                        {{ $projection->film->titre }}
                    </h3>
                    <p class="text-lg text-gray-200 mb-6">
                        <strong>{{ \Carbon\Carbon::parse($projection->date_projection)->format('d/m/Y') }}</strong><br>
                        <span class="font-semibold">{{ $projection->heure }} | Salle : {{ $projection->salle->nom }}</span>
                    </p>
                    <a href="#" class="text-white bg-transparent border-2 border-white rounded-full py-3 px-8 text-lg font-semibold hover:bg-white hover:text-indigo-600 transition-colors">
                        Réserver
                    </a>
                </div>
            </div>
        @endforeach
    </div>
@endif

</div>

</section>
@endsection
