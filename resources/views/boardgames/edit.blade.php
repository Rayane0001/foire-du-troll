@extends('layouts.app')

@section('content')
    <div class="container mx-auto my-6">
        <h1 class="text-4xl font-bold text-center mb-8">Modifier le Jeu</h1>

        <form action="{{ route('games.update', $game['id']) }}" method="POST" class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow-lg">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-lg font-medium text-gray-700">Nom du jeu</label>
                <input type="text" name="name" id="name" value="{{ $game['name'] }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="category" class="block text-lg font-medium text-gray-700">Catégorie</label>
                <input type="text" name="category" id="category" value="{{ $game['category'] }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="players" class="block text-lg font-medium text-gray-700">Nombre de joueurs</label>
                <input type="number" name="players" id="players" value="{{ $game['players'] }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="duration" class="block text-lg font-medium text-gray-700">Durée</label>
                <input type="text" name="duration" id="duration" value="{{ $game['duration'] }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4 text-center">
                <button type="submit" class="bg-yellow-500 text-white px-6 py-2 rounded-lg hover:bg-yellow-600">Modifier</button>
            </div>
        </form>
    </div>
@endsection
