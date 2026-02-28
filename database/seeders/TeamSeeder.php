<?php

namespace Database\Seeders;

use App\Models\Player;
use App\Models\Position;
use App\Models\Staff;
use App\Models\Team;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        
        $liga1Teams = [
            'Persija Jakarta', 'Persib Bandung', 'Persebaya Surabaya', 
            'Arema FC', 'Bali United', 'Borneo FC'
        ];

        foreach ($liga1Teams as $teamName) {
            // 1. Buat User untuk Login Tim
            $user = User::create([
                'name' => "Official $teamName",
                'email' => strtolower(str_replace(' ', '', $teamName)) . '@gmail.com',
                'password' => bcrypt('password'),
            ]);
            $user->assignRole('akun_tim');

            // 2. Buat Data Tim
            $team = Team::create([
                'user_id' => $user->id,
                'name' => $teamName,
                'asal_daerah' => fake()->city(),
                'is_verified' => fake()->boolean(),
            ]);

            // 3. Buat 11 Pemain (CRUD Player) per Tim
            $positionIds = Position::pluck('id')->toArray();

            for ($i = 1; $i <= 11; $i++) {
                Player::create([
                    'team_id' => $team->id,
                    'position_id' => fake()->randomElement($positionIds),
                    'name' => $faker->name('male'),
                    'nik' => $faker->nik(),
                    'back_number' => $faker->numberBetween(1, 99),
                    'is_verified' => fake()->boolean(),
                ]);
            }

            // 4. Buat 3 Staf per Tim
            $positions = ['Pelatih Kepala', 'Asisten Pelatih', 'Manajer'];
            foreach ($positions as $pos) {
                Staff::create([
                    'team_id' => $team->id,
                    'name' => $faker->name('male'),
                    'position' => $pos,
                    'is_verified' => fake()->boolean(),
                ]);
            }
        }
    }
}
