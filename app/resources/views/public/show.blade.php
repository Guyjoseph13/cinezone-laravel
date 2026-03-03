@extends('layouts.public')

@section('content')
<div class="bg-[#141414] text-white min-h-screen py-12 px-6 md:px-12 mt-10">
    <div class="max-w-6xl mx-auto flex flex-col md:flex-row gap-10 items-start">
        <!-- Affiche -->
        <div class="md:w-1/3 cursor-pointer" onclick="openTrailerModal('{{ $film->trailer_url }}')">
            <img src="{{ asset('storage/' . $film->image) }}" alt="Affiche {{ $film->titre }}"
                 class="rounded-xl shadow-lg w-full transition duration-300 hover:opacity-80">
        </div>  


        <!-- Infos film -->
        <div class="flex-1">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $film->titre }}</h1>

            <div class="flex flex-wrap gap-3 text-sm text-gray-400 mb-4">
                <span>{{ $film->annee }}</span>
                <span>•</span>
                <span>{{ $film->categorie->nom }}</span>
                <span>•</span>
                <span>{{ $film->duree }} min</span>
                @if ($film->note)
                    <span>•</span>
                    <span>⭐ {{ $film->note }}/10</span>
                @endif
            </div>

            <p class="text-gray-300 mb-6 leading-relaxed">
                {{ $film->synopsis }}
            </p>

            <div class="flex flex-wrap gap-3">
                <a href="#" class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-full text-sm transition">
                    ▶️ Voir bande-annonce
                </a>
                <a href="{{ route('public.home') }}" class="bg-gray-700 hover:bg-gray-600 text-white px-5 py-2 rounded-full text-sm transition">
                    ⬅️ Retour à l'accueil
                </a>
            </div>
        </div>
    </div>

    <!-- Séances -->
    <div class="max-w-6xl mx-auto mt-12">
        <h2 class="text-2xl font-semibold mb-4">Séances</h2>
        @forelse ($film->projections->groupBy('date') as $date => $projections)
            <div class="mb-6">
                <div class="text-gray-300 font-medium mb-2">
                    📅 {{ \Carbon\Carbon::parse($date)->translatedFormat('l d F Y') }}
                </div>
                <div class="flex flex-wrap gap-3">
                    @foreach ($projections as $projection)
                        <span class="bg-gray-800 px-4 py-2 rounded-lg text-sm">
                            {{ \Carbon\Carbon::parse($projection->heure)->format('H:i') }} – {{ $projection->salle->nom }}
                        </span>
                    @endforeach
                </div>
            </div>
        @empty
            <p class="text-gray-500">Aucune projection prévue pour ce film.</p>
        @endforelse
    </div>
</div>

<div class="max-w-4xl mx-auto">
    <iframe width="100%" height="315"
            src="https://www.youtube.com/embed/Y9eJDQD_d5Q?autoplay=1&mute=1&loop=1&playlist=Y9eJDQD_d5Q&rel=0&showinfo=0"
            title="YouTube video player" frameborder="0"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
    </iframe>
</div>
<!-- Modal Bande-annonce -->
<div id="trailerModal" class="fixed inset-0 z-50 hidden bg-black bg-opacity-80 flex items-center justify-center">
    <div class="relative bg-black w-full max-w-4xl rounded-xl overflow-hidden shadow-2xl">
        <button onclick="closeTrailerModal()"
                class="absolute top-3 right-4 text-white text-3xl font-bold hover:text-red-600">&times;</button>
        <div class="aspect-video">
            <iframe id="trailerIframe" width="100%" height="100%" src=""
                    frameborder="0"
                    allow="autoplay; encrypted-media"
                    allowfullscreen></iframe>
        </div>
    </div>
</div>

<script>
    function openTrailerModal() {
        const url = @json($film->trailer_url);
        if (url) {
            document.getElementById('trailerIframe').src = url + "?autoplay=1";
            document.getElementById('trailerModal').classList.remove('hidden');
        }
    }

    function closeTrailerModal() {
        document.getElementById('trailerIframe').src = "";
        document.getElementById('trailerModal').classList.add('hidden');
    }
</script>


@endsection
