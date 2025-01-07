<?php

namespace App\Http\Controllers;

use App\Services\BoardgameApiService;
use Illuminate\Http\Request;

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

        if (!$game) {
            return redirect()->route('games.index')->with('error', 'Jeu introuvable.');
        }

        return view('boardgames.show', compact('game'));
    }

    public function create()
    {
        // Affiche la vue de création
        return view('boardgames.create');
    }

    public function store(Request $request)
    {
        // Validation des champs
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'number_gamer' => 'nullable|integer|min:1',
            'playing_time' => 'nullable|integer|min:1',
            'complexity' => 'nullable|numeric|min:1|max:5',
            'published_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video' => 'nullable|file|mimes:mp4,mov,avi|max:20480',
        ]);

        // Vérification de la complexité
        if ($request->complexity > 4.5) {
            return redirect()->back()->withErrors(['complexity' => 'La complexité est trop élevée. Veuillez choisir une valeur inférieure ou égale à 4.5.']);
        }

        // Traitement de l'image
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('images', 'public');
        }

        // Traitement de la vidéo
        if ($request->hasFile('video')) {
            $data['video'] = $request->file('video')->store('videos', 'public');
        }

        // Envoi des données via le service API
        $game = $this->apiService->createGame($data);

        if (!$game) {
            return redirect()->back()->withErrors(['error' => 'Une erreur est survenue lors de l\'ajout du jeu.']);
        }

        return redirect()->route('games.index')->with('success', 'Jeu ajouté avec succès!');
    }

    public function edit($id)
    {
        $game = $this->apiService->getGame($id);

        if (!$game) {
            return redirect()->route('games.index')->with('error', 'Jeu introuvable.');
        }

        return view('boardgames.edit', compact('game'));
    }

    public function update(Request $request, $id)
    {
        // Validation des champs
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'number_gamer' => 'nullable|integer|min:1',
            'playing_time' => 'nullable|integer|min:1',
            'complexity' => 'nullable|numeric|min:1|max:5',
            'published_date' => 'nullable|date',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video' => 'nullable|file|mimes:mp4,mov,avi|max:20480',
        ]);

        // Traitement de l'image
        if ($request->hasFile('image')) {
            $data['image'] = 'storage/' . $request->file('image')->store('images', 'public');
        } else {
            $existingGame = $this->apiService->getGame($id);
            $data['image'] = $existingGame['image'] ?? 'images/No_Images.gif'; // Conserve l'image actuelle ou par défaut
        }

        // Traitement de la vidéo
        if ($request->hasFile('video')) {
            $data['video'] = 'storage/' . $request->file('video')->store('videos', 'public');
        } else {
            $existingGame = $this->apiService->getGame($id);
            $data['video'] = $existingGame['video'] ?? null; // Conserve la vidéo actuelle ou null
        }

        // Envoi des données via le service API
        $game = $this->apiService->updateGame($id, $data);

        if (!$game) {
            return redirect()->route('games.index')->with('error', 'Mise à jour échouée.');
        }

        return redirect()->route('games.show', $id)->with('success', 'Jeu mis à jour avec succès!');
    }

    public function destroy($id)
    {
        $success = $this->apiService->deleteGame($id);

        if (!$success) {
            return redirect()->route('games.index')->with('error', 'Échec de la suppression du jeu.');
        }

        return redirect()->route('games.index')->with('success', 'Jeu supprimé avec succès!');
    }
}
