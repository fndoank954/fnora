<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ResetDataSeeder extends Seeder
{
    public function run(): void
    {
        $tablesToReset = [
            'analysis_comments',
            'match_analyses',
            'match_videos',
            'match_rounds',
            'match_participants',
            'matches',
            'training_completions',
            'training_sessions',
            'training_program_athletes',
            'training_programs',
            'coaching_relations',
            'password_reset_tokens',
            'sessions',
            'users',
        ];

        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        foreach ($tablesToReset as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->truncate();
            }
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        User::create([
            'name' => 'Admin FNARO',
            'username' => 'fnaro0000',
            'email' => 'fnaro0000@gmail.com',
            'password' => '123456789',
            'role' => 'admin',
            'is_active' => true,
        ]);
    }
}
