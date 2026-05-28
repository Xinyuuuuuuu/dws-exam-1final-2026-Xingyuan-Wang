<?php

namespace Database\Seeders;

use App\Models\Championship;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ChampionshipTeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kopa = Championship::find(1);
        $liga = Championship::find(2);


        $kopa->teams()->attach(1, ['points' => 19]);
        $kopa->teams()->attach(2, ['points' => 24]);
        $kopa->teams()->attach(3, ['points' => 12]);
        $kopa->teams()->attach(5, ['points' => 9]);
        
        $liga->teams()->attach(2, ['points' => 30]);
        $liga->teams()->attach(4, ['points' => 21]);
        $liga->teams()->attach(5, ['points' => 15]);
        $liga->teams()->attach(6, ['points' => 27]);

    }
}
