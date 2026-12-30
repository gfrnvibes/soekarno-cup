<?php

namespace Database\Seeders;

use App\Models\Competition;
use App\Models\CompetitionPhase;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CompetitionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $competitions = [
            [
                'name' => 'Soekarno Cup 2026',
                'level' => 'Provinsi - U17',
                'season_year' => 2026,
                'start_date' => Carbon::create(2026, 8, 5),
                'end_date' => Carbon::create(2026, 8, 20),
                'is_active' => true,
            ],
            [
                'name' => 'Soekarno Cup 2025',
                'level' => 'Kab/Kota - U15',
                'season_year' => 2025,
                'start_date' => Carbon::create(2024, 6, 10),
                'end_date' => Carbon::create(2024, 6, 25),
                'is_active' => false,
            ],
            [
                'name' => 'Soekarno Cup 2024',
                'level' => 'Kecamatan - U13',
                'season_year' => 2024,
                'start_date' => Carbon::create(2023, 7, 1),
                'end_date' => Carbon::create(2023, 7, 15),
                'is_active' => false,
            ],
        ];

        foreach ($competitions as $competitionData) {
            $competition = Competition::create($competitionData);

            CompetitionPhase::insert([
                [
                    'competition_id' => $competition->id,
                    'phase_name' => 'Pendaftaran & Melengkapi Data',
                    'phase_code' => 'DATA_COMPLETION',
                    'start_date' => Carbon::create(2026, 3, 1),
                    'end_date' => Carbon::create(2026, 4, 10),
                    'description' => 'Peserta melengkapi data tim dan pemain.',
                ],
                [
                    'competition_id' => $competition->id,
                    'phase_name' => 'Verifikasi Data',
                    'phase_code' => 'VERIFICATION_DATA',
                    'start_date' => Carbon::create(2026, 4, 11),
                    'end_date' => Carbon::create(2026, 5, 5),
                    'description' => 'Admin melakukan verifikasi data peserta.',
                ],
                [
                    'competition_id' => $competition->id,
                    'phase_name' => 'Pendaftaran Kompetisi',
                    'phase_code' => 'COMPETITION_REGISTRATION',
                    'start_date' => Carbon::create(2026, 5, 6),
                    'end_date' => Carbon::create(2026, 6, 10),
                    'description' => 'Tim yang lolos verifikasi mendaftar kompetisi.',
                ],
                [
                    'competition_id' => $competition->id,
                    'phase_name' => 'Persetujuan Petugas',
                    'phase_code' => 'REGISTRATION_APPROVAL',
                    'start_date' => Carbon::create(2026, 6, 11),
                    'end_date' => Carbon::create(2026, 6, 25),
                    'description' => 'Petugas melakukan approval akhir peserta.',
                ],
            ]);
        }
    }
}
