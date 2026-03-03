<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CinéZone</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flowbite@1.4.0/dist/flowbite.min.js"></script>
</head>
<body class="bg-white text-gray-950 dark:bg-black dark:text-white transition duration-300">

    {{-- 🌐 Navbar --}}
    <nav class="fixed top-0 left-0 w-full z-50 bg-white dark:bg-black shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold text-yellow-400">CinéZone</a>

            <ul class="flex space-x-6 text-sm font-medium ml-auto">
                <li><a href="{{ route('public.home') }}" class="hover:text-yellow-400 transition">ACCUEIL</a></li>
                <li><a href="#filmer" class="hover:text-yellow-400 transition">FILMS</a></li>
                <li><a href="{{ route('public.salles') }}" class="hover:text-yellow-400 transition">SALLES</a></li>
                <li><a href="{{ route('public.projections') }}" class="hover:text-yellow-400 transition">PROJECTION</a></li>
            </ul>

            {{-- 🌙🔆 Dark Mode Toggle --}}
            <button id="theme-toggle" class="ml-6 text-gray-500 dark:text-gray-300 focus:outline-none">
                <i id="theme-toggle-dark-icon" class="fas fa-moon hidden"></i>
                <i id="theme-toggle-light-icon" class="fas fa-sun hidden"></i>
            </button>
        </div>
    </nav>


    {{-- 📦 Contenu principal --}}
    <main>
        @yield('content')
    </main>

    {{-- 🔻 Footer --}}
    <footer class="bg-gray-100 dark:bg-black text-gray-700 dark:text-gray-300 mt-16 border-t dark:border-gray-700">
        <div class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h2 class="text-2xl font-bold text-yellow-400 mb-2">CinéZone</h2>
                <p class="text-sm">
                    Votre destination cinéma. Découvrez les dernières sorties, bandes-annonces et horaires en un clic.
                </p>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-3">Navigation</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-yellow-400 transition">Accueil</a></li>
                    <li><a href="#" class="hover:text-yellow-400 transition">Films</a></li>
                    <li><a href="#" class="hover:text-yellow-400 transition">Contact</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-lg font-semibold mb-3">Suivez-nous</h3>
                <div class="flex space-x-4 text-xl">
                    <a href="#" class="hover:text-yellow-400 transition"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="hover:text-yellow-400 transition"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="hover:text-yellow-400 transition"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="hover:text-yellow-400 transition"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>

        <div class="border-t border-gray-200 dark:border-gray-700 mt-6">
            <div class="max-w-7xl mx-auto px-6 py-4 text-sm text-center text-gray-500 dark:text-gray-400">
                <a href="">©</a> {{ date('Y') }} CinéZone. Tous droits réservés.
            </div>
        </div>
    </footer>

    {{-- 🌗 Script Dark Mode --}}
    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');
        const darkIcon = document.getElementById('theme-toggle-dark-icon');
        const lightIcon = document.getElementById('theme-toggle-light-icon');

        if (
            localStorage.getItem('theme') === 'dark' ||
            (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches)
        ) {
            document.documentElement.classList.add('dark');
            darkIcon.classList.remove('hidden');
        } else {
            document.documentElement.classList.remove('dark');
            lightIcon.classList.remove('hidden');
        }

        themeToggleBtn.addEventListener('click', () => {
            darkIcon.classList.toggle('hidden');
            lightIcon.classList.toggle('hidden');

            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('theme', 'dark');
            }
        });
    </script>

</body>
</html>
