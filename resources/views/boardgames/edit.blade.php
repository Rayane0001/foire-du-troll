@extends('layouts')

@section('content')
    <div class="container mx-auto my-6">
        <h1 class="text-4xl font-bold text-center mb-8">Modifier le Jeu</h1>

        <form action="{{ route('games.update', $game['id']) }}" method="POST" enctype="multipart/form-data" class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow-lg">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-lg font-medium text-gray-700">Nom du jeu</label>
                <input type="text" name="name" id="name" value="{{ $game['name'] }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="description" class="block text-lg font-medium text-gray-700">Description</label>
                <textarea name="description" id="description" rows="4" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>{{ $game['description'] }}</textarea>
            </div>

            <div class="mb-4">
                <label for="price" class="block text-lg font-medium text-gray-700">Prix</label>
                <input type="number" step="0.01" name="price" id="price" value="{{ $game['price'] }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="category" class="block text-lg font-medium text-gray-700">Catégorie</label>
                <input type="text" name="category" id="category" value="{{ $game['category'] }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="number_gamer" class="block text-lg font-medium text-gray-700">Nombre de joueurs</label>
                <input type="number" name="number_gamer" id="number_gamer" value="{{ $game['number_gamer'] }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="playing_time" class="block text-lg font-medium text-gray-700">Durée de jeu (en minutes)</label>
                <input type="number" name="playing_time" id="playing_time" value="{{ $game['playing_time'] }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="complexity" class="block text-lg font-medium text-gray-700">Complexité</label>
                <input type="number" step="0.1" name="complexity" id="complexity" value="{{ $game['complexity'] }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="published_date" class="block text-lg font-medium text-gray-700">Date de publication</label>
                <input type="date" name="published_date" id="published_date" value="{{ $game['published_date'] }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="image" class="block text-lg font-medium text-gray-700">Image</label>
                <input type="file" name="image" id="image" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg">
                <small class="text-gray-500">
                    Image actuelle :
                    <img src="{{ asset($game['image']) }}"
                         onerror="this.src='{{ asset('images/No_Images.gif') }}';"
                         alt="Image actuelle"
                         class="h-12 w-auto inline-block">
                </small>
            </div>

            <div class="mb-4">
                <label for="video" class="block text-lg font-medium text-gray-700">Vidéo</label>
                <input type="file" name="video" id="video" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg">
                <small class="text-gray-500">
                    Vidéo actuelle :
                    @if ($game['video'])
                        <a href="{{ asset($game['video']) }}" target="_blank" class="text-blue-500 hover:underline">Voir la vidéo</a>
                    @else
                        Aucune vidéo disponible
                    @endif
                </small>
            </div>

            <div class="mb-4 text-center">
                <button type="submit" class="bg-yellow-500 text-white px-6 py-2 rounded-lg hover:bg-yellow-600">Enregistrer les modifications</button>
            </div>
        </form>
    </div>
@endsection

