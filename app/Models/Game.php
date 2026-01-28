<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = ['user_id', 'total_score', 'completed_at'];

    protected $casts = [
        'completed_at' => 'datetime',
    ];

    public function rounds()
    {
        return $this->hasMany(GameRound::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
