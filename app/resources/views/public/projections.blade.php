@extends('layouts.public')

@section('content')
<section class="py-12 bg-white dark:bg-black mt-10">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center text-gray-800 dark:text-white mb-8">📅 Projections</h2>

        <div class="space-y-4">
            @foreach ($projections as $projection)
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow mb-4 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    @if ($projection->film?->image)
                        <img src="{{ asset('storage/' . $projection->film->image) }}" alt="Affiche du film" class="w-24 h-36 object-cover rounded">
                    @else
                        <div class="w-24 h-36 bg-gray-300 flex items-center justify-center text-sm text-gray-600 rounded">
                            Pas d'image
                        </div>
                    @endif
                    <div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                            🎬 {{ $projection->film?->titre ?? 'Film inconnu' }}
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300">
                            🏛️ Salle : {{ $projection->salle?->nom ?? 'Salle inconnue' }}<br>
                            📅 {{ \Carbon\Carbon::parse($projection->date_projection)->translatedFormat('d F Y à H\hi') }}
                        </p>
                    </div>
                </div>
                <a href="#"
                   class="mt-2 md:mt-0 bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 transition">
                    🎟️ Réserver
                </a>
            </div>
        @endforeach
        </div>
    </div>
</section>
@endsection
