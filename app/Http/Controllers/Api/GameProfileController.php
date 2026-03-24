<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GameProfile;
use Illuminate\Http\Request;

class GameProfileController extends Controller
{
    // getAll
    public function index(Request $request)
    {
        $profiles = GameProfile::with('game')
            ->where('user_id', $request->user()->id)
            ->get();
            
        return response()->json(['success' => true, 'data' => $profiles]);
    }

    // Create/Update
    public function updateOrCreate(Request $request)
    {
        //(validate)
        $request->validate([
            'game_id' => 'required|exists:games,id',
            'in_game_name' => 'required|string|max:255',
            'rank_tier' => 'nullable|string',
            'main_role' => 'nullable|string',
        ]);

        $profile = GameProfile::updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'game_id' => $request->game_id,
            ],
            [
                'in_game_name' => $request->in_game_name,
                'rank_tier' => $request->rank_tier,
                'main_role' => $request->main_role,
                'server_region' => $request->server_region,
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Hồ sơ game thủ đã được cập nhật!',
            'data' => $profile
        ]);
    }
}