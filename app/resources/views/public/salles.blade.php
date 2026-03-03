@extends('layouts.public')

@section('content')

<section class="dark:bg-black mt-10">
<section class="dark:bg-black bg-gray-100 text-black py-12 mb-12">
    <div class="container mx-auto text-center">
        <h2 class="text-3xl font-bold dark:text-white mb-4">
            Découvrez notre salle et nos projections
        </h2>
        <div class="max-w-4xl mx-auto">
            <iframe width="100%" height="315"
                    src="https://www.youtube.com/embed/Y9eJDQD_d5Q?autoplay=1&mute=1&loop=1&playlist=Y9eJDQD_d5Q&rel=0&showinfo=0"
                    title="YouTube video player" frameborder="0"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
            </iframe>
        </div>
    </div>
</section>

<div class="container mx-auto px-4 py-8 text-center">
    <h2 class="text-3xl font-bold dark:text-white mb-4">
        Salles disponible
    </h2>

    <h3 class="text-ml font-bold dark:text-white mb-10">
        Clique sur ta salle pour plus d'information
    </h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
        @forelse ($salles as $salle)
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                <a href="{{ route('public.salles.films', $salle->id) }}" class="block transition duration-300">

                    {{-- Image plein espace --}}
                    @php
                        $imagePath = match($salle->id) {
                            1 => 'images/A.jpg',
                            2 => 'images/sal1.jpg',
                            3 => 'images/sal2.jpg',
                            4 => 'images/sal4.jpg',
                            5 => 'images/sal5.jpg',
                            default => 'images/default.jpg',
                        };
                    @endphp

                    <img src="{{ asset($imagePath) }}" alt="Image de {{ $salle->nom }}"
                         class="w-full h-48 object-cover">

                    {{-- Contenu --}}
                    <div class="p-4 text-center">
                        <h2 class="text-xl font-bold text-indigo-600 dark:text-indigo-400 mb-2">
                            {{ $salle->nom }}
                        </h2>
                        <p class="text-gray-700 dark:text-gray-300 text-sm mb-1">
                            <strong>Capacité :</strong> {{ $salle->capacite }} places
                        </p>
                        @if($salle->type)
                            <p class="text-gray-700 dark:text-gray-300 text-sm mb-1">
                                <strong>Type :</strong> {{ $salle->type }}
                            </p>
                        @endif
                        @if($salle->description)
                            <p class="text-gray-600 dark:text-gray-400 text-sm mt-2">
                                {{ Str::limit($salle->description, 80, '...') }}
                            </p>
                        @endif
                    </div>
                </a>
            </div>
        @empty
            <p class="text-center col-span-full text-lg text-gray-500 dark:text-gray-400">Aucune salle disponible pour le moment.</p>
        @endforelse
    </div>


</div>

</section>
</section>
@endsection
