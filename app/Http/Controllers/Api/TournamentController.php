<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tournament;
use App\Models\Team;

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
    public function registerTeam(Request $request, $id)
    {
        $tournament = Tournament::findOrFail($id);
        
        $request->validate([
            'team_id' => 'required|exists:teams,id'
        ]);

        $team = Team::find($request->team_id);

        if ($team->leader_id !== $request->user()->id) {
            return response()->json(['message' => 'Chỉ đội trưởng mới có quyền đăng ký thi đấu!'], 403);
        }

        if ($tournament->teams()->where('team_id', $team->id)->exists()) {
            return response()->json(['message' => 'Đội của bạn đã đăng ký giải này rồi!'], 400);
        }

        $tournament->teams()->attach($team->id, ['status' => 'pending']);

        return response()->json([
            'success' => true,
            'message' => 'Đăng ký giải đấu thành công! Vui lòng chờ ban tổ chức phê duyệt.',
        ]);
    }
}
