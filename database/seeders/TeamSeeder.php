<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use App\Models\Staff;
use App\Models\Player;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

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
            'Arema FC', 'Bali United', 'PSM Makassar', 
            'Borneo FC', 'Madura United', 'PSS Sleman', 'PSIS Semarang'
        ];

        foreach ($liga1Teams as $teamName) {
            // 1. Buat User untuk Login Tim
            $user = User::create([
                'name' => "Official $teamName",
                'email' => strtolower(str_replace(' ', '', $teamName)) . '@liga.com',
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
            for ($i = 1; $i <= 11; $i++) {
                Player::create([
                    'team_id' => $team->id,
                    'name' => $faker->name('male'),
                    'nik' => $faker->nik(),
                    'back_number' => $faker->numberBetween(1, 99),
                    'is_verified' => fake()->boolean(),
                ]);
                // Catatan: Untuk Spatie Media Library (Dokumen Player), 
                // biasanya dilakukan di Controller saat upload nyata.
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
