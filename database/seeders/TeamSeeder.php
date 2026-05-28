<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Team::create([
            'name' => 'Bilbao Basket',
            'country' => 'Spain',
            'sport' => 'basketball',
            'category' => 'senior',
        ]);

        Team::create([
            'name' => 'Baskonia Stars',
            'country' => 'Spain',
            'sport' => 'basketball',
            'category' => 'senior',
        ]);

        Team::create([
            'name' => 'San Miguel Riders',
            'country' => 'Spain',
            'sport' => 'basketball',
            'category' => 'sub-21',
        ]);

        Team::create([
            'name' => 'Lagun Aro Eagles',
            'country' => 'Spain',
            'sport' => 'basketball',
            'category' => 'senior',
        ]);

        Team::create([
            'name' => 'Donostia Lions',
            'country' => 'Spain',
            'sport' => 'basketball',
            'category' => 'sub-21',
        ]);

        Team::create([
            'name' => 'Irun Thunder',
            'country' => 'Spain',
            'sport' => 'basketball',
            'category' => 'senior',
        ]);
        Team::create([
            'name' => 'Athletic Legends',
            'country' => 'Spain',
            'sport' => 'football',
            'category' => 'senior',
        ]);
        Team::create([
            'name' => 'Real Sociedad Youth',
            'country' => 'Spain',
            'sport' => 'football',
            'category' => 'sub-21',
        ]);
    }
}
