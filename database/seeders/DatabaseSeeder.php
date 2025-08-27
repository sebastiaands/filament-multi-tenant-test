<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('teams')->insert([
            'name' => 'Test Team A',
        ]);

        DB::table('teams')->insert([
            'name' => 'Test Team B',
        ]);

        DB::table('users')->insert([
            'team_id' => 1,
            'name' => 'Test user',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        for ($i = 1; $i <= 20; $i++) {
            DB::table('cars')->insert([
                'team_id' => 1,
                'make' => "Test Car A $i",
                'model' => "Test Model $i",
                'year' => 2025,
            ]);
        }

        for ($i = 1; $i <= 20; $i++) {
            DB::table('cars')->insert([
                'team_id' => 2,
                'make' => "Test Car B $i",
                'model' => "Test Model $i",
                'year' => 2025,
            ]);
        }
    }
}
