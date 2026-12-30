<?php

namespace Database\Seeders;

use App\Models\Competition;
use App\Models\CompetitionMatch;
use App\Models\CompetitionPhase;
use App\Models\Faq;
use App\Models\Player;
use App\Models\Position;
use App\Models\SiteSetting;
use App\Models\Staff;
use App\Models\Team;
use App\Models\User;
use App\Services\TournamentGeneratorService;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class TournamentShowcaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Lengkapi kontak panitia pada SiteSetting
        $site = SiteSetting::current();
        $site->update([
            'contact_whatsapp' => $site->contact_whatsapp ?: '081234567890',
            'contact_email' => $site->contact_email ?: 'panitia@soekarnocup.id',
            'contact_address' => $site->contact_address ?: 'Jl. Pangeran Diponegoro No. 58, Menteng, Jakarta Pusat',
            'social_instagram' => $site->social_instagram ?: 'https://instagram.com/soekarnocup',
            'social_youtube' => $site->social_youtube ?: 'https://youtube.com/@soekarnocup',
        ]);

        // 2. Seed FAQ jika masih kosong
        if (Faq::count() === 0) {
            $faqs = [
                ['question' => 'Bagaimana cara mendaftarkan tim ke Soekarno Cup?', 'answer' => 'Klik tombol "Daftar Tim", buat akun penanggung jawab, lalu masuk ke dasbor untuk mengisi profil tim, data official, dan daftar pemain beserta dokumen pendukung.'],
                ['question' => 'Kapan Surat Keputusan (SK) & ID Card bisa diunduh?', 'answer' => 'Surat Keputusan (PDF) dan ID Card ber-QR Code dapat langsung diunduh setelah status Tim, seluruh Official, dan seluruh Pemain dinyatakan terverifikasi oleh panitia.'],
                ['question' => 'Bagaimana cara memeriksa keaslian ID Card di lapangan?', 'answer' => 'Scan QR Code yang tertera pada ID Card Pemain atau Official menggunakan kamera HP. Sistem otomatis menampilkan status akreditasi resmi tanpa menampilkan data NIK sensitif.'],
                ['question' => 'Bagaimana sistem klasemen dan bagan gugur bekerja?', 'answer' => 'Klasemen grup dihitung otomatis dari hasil pertandingan selesai (Menang 3 poin, Seri 1 poin), dan pemenang setiap laga gugur otomatis melaju ke babak berikutnya di bagan.'],
            ];
            foreach ($faqs as $idx => $faq) {
                Faq::create([
                    'question' => $faq['question'],
                    'answer' => $faq['answer'],
                    'sort_order' => $idx + 1,
                    'is_active' => true,
                ]);
            }
        }

        // 3. Pastikan posisi pemain tersedia
        if (Position::count() === 0) {
            $this->call(PositionSeeder::class);
        }
        $positions = Position::pluck('id')->all();
        $defaultPosId = $positions[0] ?? null;

        // 4. Pastikan role user tersedia & buat 8 tim terverifikasi
        $userRole = Role::firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        $demoTeams = [
            ['name' => 'Garuda Nusantara FC', 'asal_daerah' => 'DKI Jakarta', 'email' => 'garuda@soekarnocup.test'],
            ['name' => 'Banteng Muda FC', 'asal_daerah' => 'Jawa Tengah', 'email' => 'banteng@soekarnocup.test'],
            ['name' => 'Persib Muda U-20', 'asal_daerah' => 'Jawa Barat', 'email' => 'persibmuda@soekarnocup.test'],
            ['name' => 'Persebaya Junior', 'asal_daerah' => 'Jawa Timur', 'email' => 'persebaya@soekarnocup.test'],
            ['name' => 'Arema Singo U-20', 'asal_daerah' => 'Malang, Jawa Timur', 'email' => 'arema@soekarnocup.test'],
            ['name' => 'PSM Makassar Muda', 'asal_daerah' => 'Sulawesi Selatan', 'email' => 'psm@soekarnocup.test'],
            ['name' => 'Bali United Youth', 'asal_daerah' => 'Bali', 'email' => 'bali@soekarnocup.test'],
            ['name' => 'Persipura Muda', 'asal_daerah' => 'Papua', 'email' => 'persipura@soekarnocup.test'],
        ];

        $teamIds = [];
        foreach ($demoTeams as $tIdx => $info) {
            $user = User::firstOrCreate(
                ['email' => $info['email']],
                ['name' => 'Manajer ' . $info['name'], 'password' => bcrypt('password')]
            );
            if (! $user->hasRole('user')) {
                $user->assignRole($userRole);
            }

            $team = Team::firstOrCreate(
                ['name' => $info['name']],
                [
                    'user_id' => $user->id,
                    'asal_daerah' => $info['asal_daerah'],
                    'is_verified' => true,
                ]
            );
            if (! $team->is_verified) {
                $team->update(['is_verified' => true]);
            }

            if ($team->staffs()->count() === 0) {
                Staff::create(['team_id' => $team->id, 'name' => 'Pelatih ' . $info['name'], 'position' => 'Pelatih Kepala', 'is_verified' => true]);
                Staff::create(['team_id' => $team->id, 'name' => 'Ofisial ' . $info['name'], 'position' => 'Manajer Tim', 'is_verified' => true]);
            }

            if ($team->players()->count() === 0 && $defaultPosId) {
                for ($p = 1; $p <= 5; $p++) {
                    Player::create([
                        'team_id' => $team->id,
                        'position_id' => $positions[($p - 1) % count($positions)] ?? $defaultPosId,
                        'name' => 'Pemain ' . ($tIdx + 1) . '-' . $p . ' (' . explode(' ', $info['name'])[0] . ')',
                        'nik' => '3273' . str_pad((string) (($tIdx + 1) * 100 + $p), 12, '0', STR_PAD_LEFT),
                        'back_number' => $p * 2 + 1,
                        'is_verified' => true,
                    ]);
                }
            }

            $teamIds[] = $team->id;
        }

        // 5. Buat 1 kompetisi aktif dengan format Group + Knockout & 4 tahapan timeline
        $competition = Competition::firstOrCreate(
            ['name' => 'Soekarno Cup Nasional 2026'],
            [
                'level' => 'Nasional',
                'season_year' => 2026,
                'start_date' => now()->subDays(5),
                'end_date' => now()->addDays(25),
                'is_active' => true,
                'format' => Competition::FORMAT_GROUP_KNOCKOUT,
                'group_count' => 2,
                'advance_per_group' => 2,
            ]
        );

        $competition->update([
            'is_active' => true,
            'format' => Competition::FORMAT_GROUP_KNOCKOUT,
            'group_count' => 2,
            'advance_per_group' => 2,
        ]);

        // Daftarkan semua 8 tim ke kompetisi
        $syncPayload = [];
        foreach ($teamIds as $tid) {
            $syncPayload[$tid] = ['is_approved' => true];
        }
        $competition->teams()->syncWithoutDetaching($syncPayload);

        // Pastikan 4 tahapan timeline terisi
        if ($competition->phases()->count() === 0) {
            $phases = [
                ['phase_name' => 'Pendaftaran & Melengkapi Data', 'phase_code' => 'DATA_COMPLETION', 'start_date' => now()->subDays(14), 'end_date' => now()->subDays(7)],
                ['phase_name' => 'Verifikasi Berkas Tim', 'phase_code' => 'VERIFICATION_DATA', 'start_date' => now()->subDays(6), 'end_date' => now()->subDays(2)],
                ['phase_name' => 'Pendaftaran Kompetisi', 'phase_code' => 'COMPETITION_REGISTRATION', 'start_date' => now()->subDays(1), 'end_date' => now()->addDays(7)],
                ['phase_name' => 'Persetujuan & Technical Meeting', 'phase_code' => 'REGISTRATION_APPROVAL', 'start_date' => now()->addDays(8), 'end_date' => now()->addDays(12)],
            ];
            foreach ($phases as $ph) {
                CompetitionPhase::create(array_merge($ph, ['competition_id' => $competition->id]));
            }
        }

        // 6. Generate jadwal grup + bagan gugur menggunakan TournamentGeneratorService
        TournamentGeneratorService::generate($competition, false, true, 'Stadion Gelora Bung Karno');

        // Isi skor realistis pada semua pertandingan fase grup agar Klasemen Grup terisi penuh
        $groupMatches = $competition->matches()
            ->where('stage', CompetitionMatch::STAGE_GROUP)
            ->orderBy('id')
            ->get();

        $sampleScores = [
            [2, 1], [3, 0], [1, 1], [2, 0], [0, 1], [2, 2],
            [3, 1], [1, 0], [2, 1], [0, 2], [1, 1], [4, 1],
        ];

        foreach ($groupMatches as $idx => $gm) {
            [$hs, $as] = $sampleScores[$idx % count($sampleScores)];
            $gm->update([
                'home_score' => $hs,
                'away_score' => $as,
                'status' => CompetitionMatch::STATUS_FINISHED,
            ]);
        }

        // Isi otomatis Semifinal dari Klasemen Grup A & B!
        TournamentGeneratorService::seedKnockoutFromStandings($competition);

        // Simulasikan Semifinal 1 selesai (otomatis maju ke Final!) & Semifinal 2 sedang LIVE
        $semis = $competition->matches()
            ->where('stage', CompetitionMatch::STAGE_KNOCKOUT)
            ->where('bracket_round', 1)
            ->orderBy('bracket_position')
            ->get();

        if (isset($semis[0])) {
            $semis[0]->update([
                'home_score' => 2,
                'away_score' => 1,
                'status' => CompetitionMatch::STATUS_FINISHED,
                'venue' => 'Stadion Gelora Bung Karno',
            ]);
        }

        if (isset($semis[1])) {
            $semis[1]->update([
                'home_score' => 1,
                'away_score' => 1,
                'status' => CompetitionMatch::STATUS_LIVE,
                'venue' => 'Stadion Gelora Bung Karno',
            ]);
        }
    }
}
