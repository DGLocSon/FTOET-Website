<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GameProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'game_id', 
        'in_game_name', 
        'rank_tier', 
        'main_role', 
        'server_region'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}