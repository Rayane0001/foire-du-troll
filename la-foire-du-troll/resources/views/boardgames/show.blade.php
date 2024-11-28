<x-layout>
    <h1 class="text-2xl font-bold">{{ $game['name'] }}</h1>
    <p>Catégorie : {{ $game['category'] }}</p>
    <p>Joueurs : {{ $game['min_players'] }} - {{ $game['max_players'] }}</p>
    <p>Durée : {{ $game['duration'] }} minutes</p>
</x-layout>
