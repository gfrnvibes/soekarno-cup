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

        // $adminRole = Role::firstOrCreate([
        //     'name' => 'admin'
        // ]);

        // $admin = User::firstOrCreate([
        //     'name' => 'Admin Liga',
        //     'email' => 'admin@liga.com',
        //     'password' => bcrypt('password'),
        // ]);

        // $admin->assignRole($adminRole);

        // $userRole = Role::firstOrCreate(['name' => 'user']);

        // $userPermissions = \Spatie\Permission\Models\Permission::whereIn('name', [
        //     'ViewAny:Player',
        //     'View:Player',
        //     'Create:Player',
        //     'Update:Player',
        //     'Delete:Player',
        //     'ViewAny:Staff',
        //     'View:Staff',
        //     'Create:Staff',
        //     'Update:Staff',
        //     'Delete:Staff',
        //     'View:MyTeam',
        //     'View:Laporan',
        //     'View:ListRegistration',
        //     'View:CreateRegistration',
        //     'View:DetailRegistration',
        //     'View:EditProfilePage',
        //     'View:StatsOverview',
        //     'View:LatestPlayer',
        //     'View:LatestStaff',
        // ])->pluck('name')->all();

        // $userRole->syncPermissions($userPermissions);

        // $this->call([
        //     PositionSeeder::class,
        //     CompetitionSeeder::class,
        //     TeamSeeder::class,
        // ]);

        $this->call([
            IndonesiaRegionSeeder::class,
        ]);

    }
}
