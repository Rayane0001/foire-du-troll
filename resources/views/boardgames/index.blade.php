@extends('layouts.app')

@section('content')
    <div class="container mx-auto my-6">
        <h1 class="text-4xl font-bold text-center mb-8">Liste des Jeux de Société</h1>

        <!-- Bouton Ajouter -->
        <div class="text-right mb-4">
            <a href="{{ route('games.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">Ajouter un jeu</a>
        </div>

        <!-- Liste des jeux -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($games as $game)
                <div class="bg-white p-6 rounded-lg shadow-lg hover:shadow-xl transition">
                    <h2 class="text-xl font-semibold">{{ $game['name'] }}</h2>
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
