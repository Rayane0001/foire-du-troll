@extends('layouts')

@section('content')
    <div class="container mx-auto my-6">
        <h1 class="text-4xl font-bold text-center mb-8 text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-yellow-500">Ajouter un Nouveau Jeu</h1>

        <!-- Affichage des erreurs globaux -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                <h2 class="text-lg font-bold mb-2">Veuillez corriger les erreurs ci-dessous :</h2>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('games.store') }}" method="POST" enctype="multipart/form-data" class="max-w-lg mx-auto bg-white p-8 rounded-lg shadow-lg">
            @csrf

            <!-- Nom -->
            <div class="mb-4">
                <label for="name" class="block text-lg font-medium text-gray-700">Nom du jeu</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" class="w-full px-4 py-2 mt-2 border @error('name') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring focus:ring-purple-300" required>
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Description -->
            <div class="mb-4">
                <label for="description" class="block text-lg font-medium text-gray-700">Description</label>
                <textarea name="description" id="description" rows="4" class="w-full px-4 py-2 mt-2 border @error('description') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring focus:ring-purple-300" required>{{ old('description') }}</textarea>
                @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Prix -->
            <div class="mb-4">
                <label for="price" class="block text-lg font-medium text-gray-700">Prix (€)</label>
                <input type="number" step="0.01" name="price" id="price" value="{{ old('price') }}" class="w-full px-4 py-2 mt-2 border @error('price') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring focus:ring-purple-300">
                @error('price') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Catégorie -->
            <div class="mb-4">
                <label for="category" class="block text-lg font-medium text-gray-700">Catégorie</label>
                <input type="text" name="category" id="category" value="{{ old('category') }}" class="w-full px-4 py-2 mt-2 border @error('category') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring focus:ring-purple-300" required>
                @error('category') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Nombre de joueurs -->
            <div class="mb-4">
                <label for="number_gamer" class="block text-lg font-medium text-gray-700">Nombre de joueurs</label>
                <input type="number" name="number_gamer" id="number_gamer" value="{{ old('number_gamer') }}" class="w-full px-4 py-2 mt-2 border @error('number_gamer') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring focus:ring-purple-300">
                @error('number_gamer') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Nombre de joueurs -->
            <div class="mb-4">
                <label for="playing_time" class="block text-lg font-medium text-gray-700">Temps de jeu</label>
                <input type="number" name="playing_time" id="playing_time" value="{{ old('playing_time') }}" class="w-full px-4 py-2 mt-2 border @error('playing_time') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring focus:ring-purple-300">
                @error('playing_time') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Complexité -->
            <div class="mb-4">
                <label for="complexity" class="block text-lg font-medium text-gray-700">Complexité (1 à 4)</label>
                <input type="number" step="0.1" name="complexity" id="complexity" value="{{ old('complexity') }}" class="w-full px-4 py-2 mt-2 border @error('complexity') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring focus:ring-purple-300">
                @error('complexity') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Date de publication -->
            <div class="mb-4">
                <label for="published_date" class="block text-lg font-medium text-gray-700">Date de publication</label>
                <input type="date" name="published_date" id="published_date" value="{{ old('published_date') }}" class="w-full px-4 py-2 mt-2 border @error('published_date') border-red-500 @else border-gray-300 @enderror rounded-lg focus:ring focus:ring-purple-300">
                @error('published_date') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Image -->
            <div class="mb-4">
                <label for="image" class="block text-lg font-medium text-gray-700">Image</label>
                <input type="file" name="image" id="image" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg focus:ring focus:ring-purple-300">
                <small class="text-gray-500">Si aucune image n'est téléchargée, une image par défaut sera utilisée.</small>
                @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Vidéo -->
            <div class="mb-4">
                <label for="video" class="block text-lg font-medium text-gray-700">Vidéo</label>
                <input type="file" name="video" id="video" class="w-full px-4 py-2 mt-2 border border-gray-300 rounded-lg focus:ring focus:ring-purple-300">
                @error('video') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>

            <!-- Bouton d'envoi -->
            <div class="text-center">
                <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600 transition duration-300 shadow-md focus:ring focus:ring-green-300">
                    Ajouter le Jeu
                </button>
            </div>
        </form>
    </div>
@endsection
