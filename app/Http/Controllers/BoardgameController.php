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

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
        ]);

        // Utilise l'API ou la base de données pour enregistrer le jeu
        // Par exemple, avec l'API :
        $game = $this->apiService->createGame($data);

        // Rediriger vers la liste des jeux après la création
        return redirect()->route('games.index')->with('success', 'Jeu ajouté avec succès!');
    }
}
