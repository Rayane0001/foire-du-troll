<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>La Foire du Troll - Accueil</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gradient-to-r from-purple-600 via-indigo-600 to-blue-600 text-white">

<!-- Header -->
<header class="bg-transparent p-8 text-center">
    <h1 class="text-5xl font-extrabold text-white drop-shadow-lg">Bienvenue à <span class="text-yellow-500">La Foire du Troll</span></h1>
    <p class="text-xl mt-4">Le rendez-vous des passionnés de jeux de société !</p>
</header>

<!-- Main Section -->
<div class="container mx-auto p-8 text-center">
    <h2 class="text-3xl font-bold text-white mb-4">Découvrez nos jeux de société</h2>
    <p class="mb-8 text-lg">Une large collection de jeux à explorer pour tous les goûts et âges.</p>
    <a href="/games" class="inline-block bg-yellow-500 text-black py-3 px-6 rounded-lg text-xl hover:bg-yellow-400 transition duration-300 transform hover:scale-105">
        Voir les jeux
    </a>
</div>

<!-- Footer -->
<footer class="bg-blue-800 text-white py-4">
    <div class="container mx-auto text-center">
        <p>&copy; 2024 La Foire du Troll. Tous droits réservés.</p>
        <p>Contactez-nous : contact@foiredutroll.com</p>
    </div>
</footer>

</body>
</html>
