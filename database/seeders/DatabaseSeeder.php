<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use App\Models\Staff;
use App\Models\Player;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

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
            // $user->assignRole('Akun Tim');

            // 2. Buat Data Tim
            $team = Team::create([
                'user_id' => $user->id,
                'name' => $teamName,
                'is_verified' => true,
            ]);

            // 3. Buat 11 Pemain (CRUD Player) per Tim
            for ($i = 1; $i <= 11; $i++) {
                Player::create([
                    'team_id' => $team->id,
                    'name' => $faker->name('male'),
                    'nik' => $faker->nik(),
                    'back_number' => $faker->numberBetween(1, 99),
                    'is_verified' => true,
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
                    'is_verified' => true,
                ]);
            }
        }
    }
}
