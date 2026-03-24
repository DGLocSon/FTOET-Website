<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tournament;

class TournamentController extends Controller
{
    public function index()
    {
        $tournaments = Tournament::with('game')->get();

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách giải đấu thành công!',
            'data' => $tournaments
        ], 200);
    }
}
