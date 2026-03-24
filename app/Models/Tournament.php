<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Tournament extends Model
{
    use HasFactory;

    // Khai báo: Một giải đấu sẽ thuộc về một tựa Game
    public function game()
    {
        return $this->belongsTo(Game::class);
    }
}
