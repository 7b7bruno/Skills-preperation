<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameRound extends Model
{
    protected $fillable = [
        'game_id', 'location_id', 'round_number',
        'guess_lat', 'guess_lon', 'distance', 'score', 'completed_at',
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public static function distance($lat1, $lon1, $lat2, $lon2): float
    {
        $dLat = ($lat2 - $lat1) * 111;
        $dLon = ($lon2 - $lon1) * 60;
        return sqrt($dLat * $dLat + $dLon * $dLon);
    }

    public static function calculateScore(float $distance): int
    {
        return (int) max(0, round(500 * (1 - $distance / 50)));
    }
}
