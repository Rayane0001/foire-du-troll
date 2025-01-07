@extends('layouts')

@section('content')
    <div class="container mx-auto my-6">
        <h1 class="text-4xl font-bold text-center mb-8">Ajouter un Nouveau Jeu</h1>

        <form action="{{ route('games.store') }}" method="POST" enctype="multipart/form-data" class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow-lg">
            @csrf

            <div class="mb-4">
                <label for="name" class="block text-lg font-medium text-gray-700">Nom du jeu</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="description" class="block text-lg font-medium text-gray-700">Description</label>
                <textarea name="description" id="description" rows="4" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>{{ old('description') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="price" class="block text-lg font-medium text-gray-700">Prix</label>
                <input type="number" step="0.01" name="price" id="price" value="{{ old('price') }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg">
            </div>

            <div class="mb-4">
                <label for="category" class="block text-lg font-medium text-gray-700">Catégorie</label>
                <input type="text" name="category" id="category" value="{{ old('category') }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg" required>
            </div>

            <div class="mb-4">
                <label for="number_gamer" class="block text-lg font-medium text-gray-700">Nombre de joueurs</label>
                <input type="number" name="number_gamer" id="number_gamer" value="{{ old('number_gamer') }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg">
            </div>

            <div class="mb-4">
                <label for="playing_time" class="block text-lg font-medium text-gray-700">Durée de jeu (en minutes)</label>
                <input type="number" name="playing_time" id="playing_time" value="{{ old('playing_time') }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg">
            </div>

            <div class="mb-4">
                <label for="complexity" class="block text-lg font-medium text-gray-700">Complexité</label>
                <input type="number" step="0.1" name="complexity" id="complexity" value="{{ old('complexity') }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg">
            </div>

            <div class="mb-4">
                <label for="published_date" class="block text-lg font-medium text-gray-700">Date de publication</label>
                <input type="date" name="published_date" id="published_date" value="{{ old('published_date') }}" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg">
            </div>

            <div class="mb-4">
                <label for="image" class="block text-lg font-medium text-gray-700">Image</label>
                <input type="file" name="image" id="image" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg">
                <small class="text-gray-500">
                    Si aucune image n'est téléchargée, une image par défaut sera utilisée.
                </small>
            </div>

            <div class="mb-4">
                <label for="video" class="block text-lg font-medium text-gray-700">Vidéo</label>
                <input type="file" name="video" id="video" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg">
            </div>

            <div class="mb-4 text-center">
                <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600">Ajouter le Jeu</button>
            </div>
        </form>
    </div>
@endsection
