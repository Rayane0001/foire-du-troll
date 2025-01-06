@extends('layouts')

@section('title', $game['name'])

@section('content')
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-4">
                <img src="{{ asset('images/' . $game['image']) }}" alt="{{ $game['name'] }}" class="img-fluid">
            </div>
            <div class="col-md-8">
                <h1 class="text-2xl font-bold">{{ $game['name'] }}</h1>
                <p><strong>Description :</strong> {{ $game['description'] }}</p>
                <p><strong>Prix :</strong> {{ number_format($game['price'], 2) }} €</p>
                <p><strong>Catégorie :</strong> {{ $game['category'] }}</p>
                <p><strong>Nombre de joueurs :</strong> {{ $game['number_gamer'] }}</p>
                <p><strong>Durée de jeu :</strong> {{ $game['playing_time'] }} minutes</p>
                <p><strong>Complexité :</strong> {{ $game['complexity'] }} / 5</p>
                <p><strong>Date de publication :</strong> {{ \Carbon\Carbon::parse($game['published_date'])->format('d/m/Y') }}</p>
                <a href="{{ asset('videos/' . $game['video']) }}" target="_blank" class="btn btn-primary">Voir la vidéo</a>
            </div>
        </div>
    </div>
@endsection

