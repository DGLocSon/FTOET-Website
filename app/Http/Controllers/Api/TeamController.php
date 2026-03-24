<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\TeamMember;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function store(Request $request)
    {
        //(Validation)
        $request->validate([
            'name' => 'required|string|unique:teams,name|max:255',
            'description' => 'nullable|string',
        ]);

        //Find ID by Token
        $team = Team::create([
            'name' => $request->name,
            'leader_id' => $request->user()->id,
            'description' => $request->description,
        ]);

        //Add leader
        TeamMember::create([
            'team_id' => $team->id,
            'user_id' => $request->user()->id,
            'team_role' => 'leader'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đội hình đã được thiết lập thành công!',
            'team' => $team->load('leader')
        ], 201);
    }
    public function index()
    {
        $teams = Team::with('leader')->withCount('members')->get();
        return response()->json([
            'success' => true,
            'data' => $teams
        ]);
    }
    public function show($id)
    {
        $team = Team::with(['leader', 'members.user'])->find($id);

        if (!$team) {
            return response()->json(['message' => 'Không tìm thấy đội!'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $team
        ]);
    }
    public function join(Request $request, $id)
    {
        $team = Team::find($id);
        if (!$team) {
            return response()->json(['message' => 'Đội không tồn tại!'], 404);
        }

        // If exited
        $exists = TeamMember::where('team_id', $id)
                            ->where('user_id', $request->user()->id)
                            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Bạn đã là thành viên của đội này rồi!'], 400);
        }

        // add new Member
        TeamMember::create([
            'team_id' => $id,
            'user_id' => $request->user()->id,
            'team_role' => 'member'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Gia nhập đội thành công!'
        ]);
    }
    public function leave(Request $request, $id)
    {
        $userId = $request->user()->id;

        // find member exited
        $member = TeamMember::where('team_id', $id)
                            ->where('user_id', $userId)
                            ->first();

        if (!$member) {
            return response()->json(['message' => 'Bạn không thuộc đội này!'], 404);
        }

        // leader doesn't allow to leave
        if ($member->team_role === 'leader') {
            return response()->json(['message' => 'Đội trưởng không thể rời đội. Hãy giải tán đội hoặc nhượng quyền!'], 400);
        }

        $member->delete();

        return response()->json([
            'success' => true,
            'message' => 'Bạn đã rời đội thành công!'
        ]);
    }
    public function destroy(Request $request, $id)
    {
        $team = Team::find($id);

        if (!$team) {
            return response()->json(['message' => 'Đội không tồn tại!'], 404);
        }

        // if isnt leader
        if ($team->leader_id !== $request->user()->id) {
            return response()->json(['message' => 'Bạn không có quyền giải tán đội này!'], 403);
        }

        $team->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đội đã được giải tán thành công!'
        ]);
    }
}