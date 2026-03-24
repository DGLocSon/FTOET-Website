<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tournament;
use Inertia\Inertia;

class EsportsController extends Controller
{
    public function index()
    {
        return Inertia::render('TournamentList', [
            'tournaments' => Tournament::with('game')->get()
        ]);
    }
}
