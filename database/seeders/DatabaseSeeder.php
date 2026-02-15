<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use App\Models\Staff;
use App\Models\Player;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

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

        // 1. Buat Roles
        $adminRole = Role::create(['name' => 'admin']);
        $teamRole = Role::create(['name' => 'akun_tim']);

        // 2. Buat Admin Utama
        $admin = User::create([
            'name' => 'Admin Liga',
            'email' => 'admin@liga.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole($adminRole);

        // 3. Jalankan TeamSeeder
        // $this->call(TeamSeeder::class);
    }
}
