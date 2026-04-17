<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tournament;
use App\Models\Team;
use Inertia\Inertia;

class EsportsController extends Controller
{
    public function index(Request $request)
    {

        $tournaments = Tournament::with('game')->get();

        $myTeams = [];
        if ($request->user()) {
            $myTeams = Team::where('leader_id', $request->user()->id)->get();
        }

        return Inertia::render('TournamentList', [
            'tournaments' => $tournaments,
            'myTeams' => $myTeams 
        ]);
    }
}