<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('teams')->truncate();

        $teams = [
            [
                'name' => 'Budi Santoso',
                'role' => 'Project Manager',
                'image' => 'images/team/team1.jpg',
                'facebook' => 'https://facebook.com',
                'twitter' => 'https://twitter.com',
                'linkedin' => 'https://linkedin.com',
            ],
            [
                'name' => 'Siti Aminah',
                'role' => 'Architect',
                'image' => 'images/team/team2.jpg',
                'facebook' => 'https://facebook.com',
                'twitter' => 'https://twitter.com',
                'linkedin' => 'https://linkedin.com',
            ],
            [
                'name' => 'Rudi Hartono',
                'role' => 'Civil Engineer',
                'image' => 'images/team/team3.jpg',
                'facebook' => 'https://facebook.com',
                'twitter' => 'https://twitter.com',
                'linkedin' => 'https://linkedin.com',
            ],
        ];

        foreach ($teams as $team) {
            DB::table('teams')->insert(array_merge($team, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));
        }
    }
}
