@extends('layouts')

@section('title', $game['name'])

@section('content')
    <div class="container mx-auto mt-8 bg-white p-8 rounded-lg shadow-lg">
        <!-- Titre du jeu -->
        <h1 class="text-4xl font-bold text-center text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-yellow-500 mb-8">
            {{ $game['name'] }}
        </h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            <!-- Image -->
            <div class="col-span-1">
                <img src="{{ asset('images/' . $game['image']) }}"
                     onerror="this.src='{{ asset('images/No_Images.gif') }}';"
                     alt="{{ $game['name'] }}"
                     class="w-full h-auto rounded-lg shadow-md">
            </div>

            <!-- Informations sur le jeu -->
            <div class="col-span-2 space-y-4">
                <p class="text-lg">
                    <strong class="font-semibold text-blue-600">Description :</strong> {{ $game['description'] }}
                </p>
                <p class="text-lg">
                    <strong class="font-semibold text-blue-600">Prix :</strong> {{ number_format($game['price'], 2) }} €
                </p>
                <p class="text-lg">
                    <strong class="font-semibold text-blue-600">Catégorie :</strong> {{ $game['category'] }}
                </p>
                <p class="text-lg">
                    <strong class="font-semibold text-blue-600">Nombre de joueurs :</strong> {{ $game['number_gamer'] }}
                </p>
                <p class="text-lg">
                    <strong class="font-semibold text-blue-600">Durée de jeu :</strong> {{ $game['playing_time'] }} minutes
                </p>
                <p class="text-lg">
                    <strong class="font-semibold text-blue-600">Complexité :</strong> {{ $game['complexity'] }} / 5
                </p>
                <p class="text-lg">
                    <strong class="font-semibold text-blue-600">Date de publication :</strong> {{ \Carbon\Carbon::parse($game['published_date'])->format('d/m/Y') }}
                </p>
                <a href="{{ asset('videos/' . $game['video']) }}" target="_blank" class="inline-block bg-purple-600 text-white px-6 py-3 rounded-lg shadow-lg hover:bg-purple-500 hover:shadow-xl transition duration-300">
                    Voir la Vidéo
                </a>
            </div>
        </div>
    </div>
@endsection
