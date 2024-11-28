<?php

namespace App\Http\Controllers;

use App\Services\BoardgameApiService;

class BoardgameController extends Controller
{
    protected $apiService;

    public function __construct(BoardgameApiService $apiService)
    {
        $this->apiService = $apiService;
    }

    public function index()
    {
        $games = $this->apiService->getAllGames();
        return view('boardgames.index', compact('games'));
    }

    public function show($id)
    {
        $game = $this->apiService->getGame($id);
        return view('boardgames.show', compact('game'));
    }
}
