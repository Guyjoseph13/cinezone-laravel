<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Admin Dashboard') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-200 shadow-sm z-10 relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-6">
                <a href="{{ route('dashboard') }}" class="text-lg font-semibold text-gray-800">🎬 CinéZone</a>
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-nav-link>
            </div>

            <div class="flex items-center space-x-4">
                @auth
    <span class="text-gray-600">{{ Auth::user()->name }}</span>
@endauth

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-red-500 hover:underline" type="submit">Déconnexion</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Layout global avec Sidebar et Main -->
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-blue-900 text-white p-5 min-h-screen">
            <h2 class="text-xl font-bold mb-4">Admin Panel</h2>
            <ul>
                <li class="py-2"><a href="{{ route('dashboard') }}" class="block">🏠 Dashboard</a></li>
                <li class="py-2"><a href="{{ route('salles.index') }}" class="block">📽️ Salles</a></li>
                <li class="py-2"><a href="{{ route('films.index') }}" class="block">🎬 Films</a></li>
                <li class="py-2"><a href="{{ route('projections.index') }}" class="block">🗓️ Projections</a></li>
                <li class="py-2"><a href="{{ route('categories.index') }}" class="block">🗂️ Catégories</a></li> {{-- ✅ Ajouté --}}
                <li class="py-2"><a href="{{ route('logout') }}" class="block text-red-400">🚪 Déconnexion</a></li>
            </ul>
        </aside>

        <!-- Contenu principal -->
        <main class="flex-1 p-8 mt-6">
            @yield('content')
        </main>
    </div>
</body>
</html>
