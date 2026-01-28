<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameRound;
use App\Models\Location;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GameController extends Controller
{
    public function dashboard()
    {
        return Inertia::render('dashboard');
    }

    public function start(Request $request)
    {
        $game = Game::create(['user_id' => $request->user()->id]);

        $locations = Location::inRandomOrder()->take(5)->get();

        foreach ($locations as $i => $location) {
            GameRound::create([
                'game_id' => $game->id,
                'location_id' => $location->id,
                'round_number' => $i + 1,
            ]);
        }

        return redirect("/game/{$game->id}/round/1");
    }

    public function showRound($gameId, $roundNumber)
    {
        $game = Game::findOrFail($gameId);
        $round = $game->rounds()->where('round_number', $roundNumber)->with('location')->firstOrFail();

        return Inertia::render('round', [
            'game_id' => $game->id,
            'round_number' => (int) $roundNumber,
            'total_rounds' => 5,
            'location_image' => $round->location->image_path,
            'location_name' => $round->location->name,
        ]);
    }

    public function submitGuess(Request $request, $gameId, $roundNumber)
    {
        $request->validate([
            'lat' => 'required|numeric',
            'lon' => 'required|numeric',
        ]);

        $game = Game::findOrFail($gameId);
        $round = $game->rounds()->where('round_number', $roundNumber)->with('location')->firstOrFail();

        $distance = GameRound::distance(
            $round->location->lat, $round->location->lon,
            $request->lat, $request->lon
        );
        $score = GameRound::calculateScore($distance);

        $round->update([
            'guess_lat' => $request->lat,
            'guess_lon' => $request->lon,
            'distance' => $distance,
            'score' => $score,
            'completed_at' => now(),
        ]);

        $game->update(['total_score' => $game->rounds()->sum('score')]);

        if ($roundNumber < 5) {
            return redirect("/game/{$gameId}/round/" . ($roundNumber + 1));
        }

        $game->update(['completed_at' => now()]);
        return redirect("/game/{$gameId}/results");
    }

    public function results($gameId)
    {
        $game = Game::with('rounds.location')->findOrFail($gameId);

        return Inertia::render('results', [
            'game' => [
                'id' => $game->id,
                'total_score' => $game->total_score,
                'rounds' => $game->rounds->sortBy('round_number')->values()->map(fn ($r) => [
                    'round_number' => $r->round_number,
                    'location_name' => $r->location->name,
                    'distance' => round($r->distance, 1),
                    'score' => $r->score,
                ]),
            ],
        ]);
    }

    public function leaderboard()
    {
        $games = Game::whereNotNull('completed_at')
            ->orderByDesc('total_score')
            ->with('user')
            ->take(20)
            ->get()
            ->map(fn ($g) => [
                'player' => $g->user->name,
                'total_score' => $g->total_score,
                'date' => $g->completed_at->format('Y-m-d'),
            ]);

        return Inertia::render('leaderboard', [
            'games' => $games,
        ]);
    }
}
