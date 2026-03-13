<?php

namespace Database\Seeders;

use App\Models\Player;
use App\Models\Staff;
use App\Models\Team;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    
    /**
     * Seed the application's database.
    */
    public function run(): void
    {

        $adminRole = Role::firstOrCreate([
            'name' => 'admin'
        ]);

        $admin = User::firstOrCreate([
            'name' => 'Admin Liga',
            'email' => 'admin@liga.com',
            'password' => bcrypt('password'),
        ]);

        $admin->assignRole($adminRole);

        $userRole = Role::firstOrCreate(['name' => 'user']);

        $userRole->givePermissionTo([
            'ViewAny:Player',
            'View:Player',
            'Create:Player',
            'Update:Player',
            'Delete:Player',
            'ViewAny:Staff',
            'View:Staff',
            'Create:Staff',
            'Update:Staff',
            'Delete:Staff',
        ]);

        $this->call([
            PositionSeeder::class,
            // TeamSeeder::class,
            // CompetitionSeeder::class,
        ]);

        if (DB::table('provinces')->count() == 0) {
            $this->command->info('Mengimport data wilayah Indonesia...');
            DB::unprepared(file_get_contents(database_path('seeders/indonesia.sql')));
        } else {
            $this->command->warn('Tabel wilayah sudah berisi data, import dibatalkan untuk keamanan.');
        }

    }
}
