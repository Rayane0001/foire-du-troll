<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class BoardgameApiService
{
    protected $apiUrl;

    public function __construct()
    {
        $this->apiUrl = env('BOARDGAME_API_URL'); // Utilise la variable d'environnement
    }

    public function getAllGames()
    {
        return Http::get("{$this->apiUrl}/games")->json();
    }

    public function getGame($id)
    {
        return Http::get("{$this->apiUrl}/games/{$id}")->json();
    }

    public function createGame($data)
    {
        return Http::post("{$this->apiUrl}/games", $data)->json();
    }

    public function updateGame($id, $data)
    {
        return Http::put("{$this->apiUrl}/games/{$id}", $data)->json();
    }

    public function deleteGame($id)
    {
        return Http::delete("{$this->apiUrl}/games/{$id}")->json();
    }
}
