<?php

namespace Database\Seeders;

use App\Models\Championship;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChampionshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          Championship::create([
            'name' => 'Liga Escolar 2026',
            'sport' => 'Basketball',
            'start_date' => '2025-01-10',
            'end_date' => '2025-03-20',
            'city' => 'Bilbao',
        ]);

        Championship::create([
            'name' => 'Torneo Basket Txurdinaga',
            'sport' => 'Basketball',
            'start_date' => '2025-02-01',
            'end_date' => '2025-05-30',
            'city' => 'Victoria-Gasteiz',
        ]);
    }
}
