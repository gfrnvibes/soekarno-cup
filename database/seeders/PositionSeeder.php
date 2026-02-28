<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = [
            ['code' => 'GK',  'name' => 'Goalkeeper'],
            ['code' => 'CB',  'name' => 'Center Back'],
            ['code' => 'LB',  'name' => 'Left Back'],
            ['code' => 'RB',  'name' => 'Right Back'],
            ['code' => 'DMF', 'name' => 'Defensive Midfielder'],
            ['code' => 'CMF', 'name' => 'Central Midfielder'],
            ['code' => 'AMF', 'name' => 'Attacking Midfielder'],
            ['code' => 'LWF', 'name' => 'Left Winger'],
            ['code' => 'RWF', 'name' => 'Right Winger'],
            ['code' => 'CF',  'name' => 'Center Forward'],
            ['code' => 'SS',  'name' => 'Second Striker'],
        ];

        foreach ($positions as $position) {
            Position::updateOrCreate(
                ['code' => $position['code']],
                ['name' => $position['name']]
            );
        }
    }
}
