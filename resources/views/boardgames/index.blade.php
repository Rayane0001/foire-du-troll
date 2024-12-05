@extends('layouts.app')

@section('content')
    <div class="container mx-auto my-6">

        <h1 class="text-4xl font-bold text-center mb-8 text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-yellow-500">Liste des Jeux de Société</h1>

        <!-- Bouton Ajouter -->
        <div class="text-right mb-4">
            <a href="{{ route('games.create') }}" class="bg-yellow-500 text-black px-6 py-3 rounded-lg hover:bg-yellow-400 transition duration-300 transform hover:scale-105">Ajouter un jeu</a>
        </div>

        <!-- Liste des jeux -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach ($games as $game)
                <div class="bg-white p-6 rounded-lg shadow-xl hover:shadow-2xl transition duration-300 transform hover:scale-105">
                    <img src="{{ $game->image_url }}" alt="Image de {{ $game->name }}" class="h-48 w-full object-cover rounded-lg mb-4">
                    <h2 class="text-2xl font-semibold text-blue-600">{{ $game['name'] }}</h2>
                    <p class="mt-2 text-gray-600">{{ $game['category'] }}</p>
                    <div class="mt-4 flex justify-between items-center">
                        <a href="{{ route('games.show', $game['id']) }}" class="text-blue-500 hover:underline">Voir</a>
                        <a href="{{ route('games.edit', $game['id']) }}" class="text-yellow-500 hover:underline">Modifier</a>
                        <form action="{{ route('games.destroy', $game['id']) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce jeu ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline">Supprimer</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
