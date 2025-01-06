<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class BoardgameApiService
{
    protected $apiUrl;

    public function __construct()
    {
        $this->apiUrl = env('BOARDGAME_API_URL')."/api"; // Utilise la variable d'environnement
    }

    public function getAllGames()
    {
        return Http::get("{$this->apiUrl}/board-games")->json();
    }

    public function getGame($id)
    {
        return Http::get("{$this->apiUrl}/board-games/{$id}")->json();
    }

    public function createGame($data)
    {
        return Http::post("{$this->apiUrl}/board-games", $data)->json();
    }

    public function updateGame($id, $data)
    {
        return Http::put("{$this->apiUrl}/board-games/{$id}", $data)->json();
    }

    public function deleteGame($id)
    {
        return Http::delete("{$this->apiUrl}/board-games/{$id}")->json();
    }
}
