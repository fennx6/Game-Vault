<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::query()->latest()->get();

        $stats = [
            'total' => $games->count(),
            'genres' => $games->pluck('genre')->unique()->count(),
            'platforms' => $games->pluck('platform')->unique()->count(),
            'average_rating' => $games->count() ? number_format((float) $games->avg('rating'), 1) : '0.0',
        ];

        return view('games.index', compact('games', 'stats'));
    }

    public function create()
    {
        return view('games.create');
    }

    public function store(Request $request)
    {
        Game::create($this->validateGame($request));

        return redirect()
            ->route('games.index')
            ->with('success', 'Game berhasil ditambahkan.');
    }

    public function show(Game $game)
    {
        return redirect()->route('games.index');
    }

    public function edit(Game $game)
    {
        return view('games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        $game->update($this->validateGame($request));

        return redirect()
            ->route('games.index')
            ->with('success', 'Data game berhasil diperbarui.');
    }

    public function destroy(Game $game)
    {
        $game->delete();

        return redirect()
            ->route('games.index')
            ->with('success', 'Game berhasil dihapus.');
    }

    private function validateGame(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'genre' => ['required', 'string', 'max:100'],
            'platform' => ['required', 'string', 'max:100'],
            'rating' => ['required', 'numeric', 'min:0', 'max:10'],
        ]);
    }
}
