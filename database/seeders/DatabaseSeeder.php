<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Game;
use App\Models\GameProfile;
use App\Models\Team;
use App\Models\TeamMember;
use App\Models\Tournament;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        Model::unguard();

        // 1. Tạo 10 User ảo (Laravel đã cấu hình sẵn User Factory mặc định)
        $users = User::factory(10)->create();

        // 2. Tạo dữ liệu gốc cho 2 tựa game
        $valorant = Game::create(['name' => 'Valorant', 'genre' => 'FPS', 'cover_image' => 'valorant.jpg']);
        $minecraft = Game::create(['name' => 'Minecraft', 'genre' => 'Sandbox', 'cover_image' => 'minecraft.jpg']);

        // 3. Tạo Game Profiles cho các user (Người chẵn chơi Valorant, người lẻ chơi Minecraft)
        foreach ($users as $index => $user) {
            GameProfile::create([
                'user_id' => $user->id,
                'game_id' => $index % 2 == 0 ? $valorant->id : $minecraft->id,
                'in_game_name' => 'Player' . $user->id . ($index % 2 == 0 ? '#VN1' : '_Steve'),
                'rank_tier' => $index % 2 == 0 ? 'Diamond' : null,
                'main_role' => $index % 2 == 0 ? 'Duelist' : 'Builder',
            ]);
        }

        // 4. Tạo 2 Đội thi đấu
        $teamA = Team::create([
            'name' => 'Cyber Ninjas',
            'leader_id' => $users[0]->id,
            'description' => 'Team try hard Valorant leo rank mỗi tối'
        ]);

        $teamB = Team::create([
            'name' => 'Block Masters',
            'leader_id' => $users[1]->id,
            'description' => 'Chuyên sinh tồn và xây dựng server Minecraft'
        ]);

        // Thêm đội trưởng vào đội
        TeamMember::create(['team_id' => $teamA->id, 'user_id' => $users[0]->id, 'team_role' => 'leader']);
        TeamMember::create(['team_id' => $teamB->id, 'user_id' => $users[1]->id, 'team_role' => 'leader']);

        // 5. Tạo 1 Giải đấu Valorant mẫu
        Tournament::create([
            'name' => 'Giải Vô Địch Valorant Mùa Hè 2026',
            'game_id' => $valorant->id,
            'max_teams' => 8,
            'prize_pool' => '10.000.000 VND',
            'status' => 'registration_open'
        ]);

        // Bật lại bảo vệ sau khi seed xong
        Model::reguard();
        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    }
}
