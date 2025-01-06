<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'La Foire du Troll')</title>
    @vite('resources/css/app.css') <!-- Assure-toi que TailwindCSS est bien chargé -->
</head>
<body class="bg-gray-100 text-gray-900 min-h-screen flex flex-col">

<!-- Header -->
<header class="bg-gradient-to-r from-purple-600 to-blue-600 text-white shadow-md">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">
        <a href="{{ route('home') }}" class="text-2xl font-bold">La Foire du Troll</a>
        <nav class="space-x-4">
            <a href="{{ route('home') }}" class="hover:text-yellow-300">Accueil</a>
            <a href="/games" class="hover:text-yellow-300">Jeux</a>
            <!-- Ajoute d'autres liens de navigation si nécessaire -->
        </nav>
    </div>
</header>

<!-- Main Content -->
<main class="flex-grow container mx-auto px-6 py-8">
    @yield('content')
</main>

<!-- Footer -->
<footer class="bg-blue-800 text-white">
    <div class="container mx-auto px-6 py-4 text-center">
        <p>&copy; 2024 La Foire du Troll. Tous droits réservés.</p>
        <p>Contactez-nous : contact@foiredutroll.com</p>
    </div>
</footer>

</body>
</html>
