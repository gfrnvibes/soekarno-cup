<?php

use App\Models\Competition;
use App\Models\CompetitionMatch;
use App\Models\Faq;
use App\Models\Official;
use App\Models\Player;
use App\Models\SiteSetting;
use App\Models\Staff;
use App\Models\Team;
use App\Models\TournamentDocument;
use App\Services\QrCodeService;
use App\Services\StandingsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

Route::get('/', function () {
    $site = SiteSetting::current();

    $heroOfficial = null;
    $greetingOfficial = null;
    $gridOfficials = collect();
    $phases = collect();
    $documents = collect();
    $faqs = collect();
    $verifiedTeams = collect();
    $totalVerifiedTeams = 0;
    $latestMatches = collect();
    $bracketRounds = [];
    $standings = [];

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('officials')) {
            $heroOfficial = Official::where('is_active', true)
                ->where('placement', Official::PLACEMENT_HERO)
                ->orderBy('sort_order')
                ->first();

            $greetingOfficial = Official::where('is_active', true)
                ->where('placement', Official::PLACEMENT_GREETING)
                ->orderBy('sort_order')
                ->first();

            $gridOfficials = Official::where('is_active', true)
                ->where('placement', Official::PLACEMENT_GRID)
                ->orderBy('sort_order')
                ->get();
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('competition_phases')) {
            $phases = \App\Models\CompetitionPhase::with('competition')
                ->whereHas('competition', fn ($q) => $q->where('is_active', true))
                ->orderBy('start_date')
                ->get();

            if ($phases->isEmpty()) {
                $phases = \App\Models\CompetitionPhase::with('competition')
                    ->orderBy('start_date')
                    ->get();
            }
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('tournament_documents')) {
            $documents = TournamentDocument::where('is_active', true)
                ->orderBy('sort_order')
                ->latest()
                ->get();
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('faqs')) {
            $faqs = Faq::where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('teams')) {
            $teamQuery = Team::where('is_verified', true);
            $totalVerifiedTeams = (clone $teamQuery)->count();
            $verifiedTeams = $teamQuery
                ->select(['id', 'name', 'asal_daerah'])
                ->withCount([
                    'players as verified_players_count' => fn ($q) => $q->where('is_verified', true),
                    'staffs as verified_staffs_count' => fn ($q) => $q->where('is_verified', true),
                ])
                ->latest()
                ->take(6)
                ->get();
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('competition_matches')) {
            $allMatches = CompetitionMatch::with(['competition:id,name', 'homeTeam:id,name,asal_daerah', 'awayTeam:id,name,asal_daerah'])
                ->orderByRaw("CASE status WHEN 'live' THEN 1 WHEN 'scheduled' THEN 2 WHEN 'finished' THEN 3 ELSE 4 END")
                ->orderByDesc('match_date')
                ->get();

            $latestMatches = $allMatches->take(8)->values();

            $standings = StandingsService::compute($allMatches->where('stage', CompetitionMatch::STAGE_GROUP));
            if (empty($standings)) {
                $standings = StandingsService::compute($allMatches);
            }

            $knockoutMatches = $allMatches
                ->where('stage', CompetitionMatch::STAGE_KNOCKOUT)
                ->sortBy(['bracket_round', 'bracket_position']);

            if ($knockoutMatches->isNotEmpty()) {
                $bracketRounds = $knockoutMatches->groupBy('bracket_round')->all();
            }
        }
    } catch (\Throwable) {
        // Fallback cleanly if database is unavailable
    }

    return view('welcome', compact(
        'site',
        'heroOfficial',
        'greetingOfficial',
        'gridOfficials',
        'phases',
        'documents',
        'faqs',
        'verifiedTeams',
        'totalVerifiedTeams',
        'latestMatches',
        'bracketRounds',
        'standings',
    ));
});

Route::get('/pertandingan', function () {
    $site = SiteSetting::current();
    $competitionId = request('competition');
    $statusFilter = request('status');

    $competitions = collect();
    $matches = collect();
    $standings = [];
    $bracketRounds = [];

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('competitions')) {
            $competitions = Competition::orderByDesc('is_active')->orderByDesc('season_year')->get(['id', 'name', 'season_year', 'is_active']);
        }

        if (\Illuminate\Support\Facades\Schema::hasTable('competition_matches')) {
            $allForStandings = CompetitionMatch::with(['competition:id,name', 'homeTeam:id,name,asal_daerah', 'awayTeam:id,name,asal_daerah'])
                ->when($competitionId, fn ($q) => $q->where('competition_id', $competitionId))
                ->orderBy('match_date')
                ->get();

            $standings = StandingsService::compute($allForStandings->where('stage', CompetitionMatch::STAGE_GROUP));
            if (empty($standings)) {
                $standings = StandingsService::compute($allForStandings);
            }

            $bracketRounds = $allForStandings
                ->where('stage', CompetitionMatch::STAGE_KNOCKOUT)
                ->sortBy(['bracket_round', 'bracket_position'])
                ->groupBy('bracket_round')
                ->all();

            $matches = $statusFilter
                ? $allForStandings->where('status', $statusFilter)->values()
                : $allForStandings;
        }
    } catch (\Throwable) {
        // Safe fallback
    }

    return view('matches', compact('site', 'competitions', 'matches', 'standings', 'bracketRounds', 'competitionId', 'statusFilter'));
})->name('matches.index');

Route::get('/verifikasi/{type}/{id}/{token}', function (string $type, int $id, string $token) {
    $site = SiteSetting::current();
    $validSignature = in_array($type, ['player', 'staff'], true) && QrCodeService::verifyToken($type, $id, $token);

    $record = null;
    if ($validSignature) {
        $record = $type === 'player'
            ? Player::with(['team:id,name,asal_daerah,is_verified', 'position:id,name,code'])->find($id)
            : Staff::with(['team:id,name,asal_daerah,is_verified'])->find($id);
    }

    $isValid = $validSignature && $record !== null && (bool) $record->is_verified;

    return view('verify-member', compact('site', 'type', 'record', 'validSignature', 'isValid'));
})->name('verify.member');

Route::get('/peserta', function () {
    $site = SiteSetting::current();
    $search = trim((string) request('q', ''));
    $teams = collect();

    try {
        if (\Illuminate\Support\Facades\Schema::hasTable('teams')) {
            $teams = Team::where('is_verified', true)
                ->select(['id', 'name', 'asal_daerah'])
                ->when($search !== '', function ($q) use ($search) {
                    $q->where(function ($inner) use ($search) {
                        $inner->where('name', 'ilike', "%{$search}%")
                            ->orWhere('asal_daerah', 'ilike', "%{$search}%");
                    });
                })
                ->with([
                    'players' => fn ($q) => $q->where('is_verified', true)
                        ->select(['id', 'team_id', 'position_id', 'name', 'back_number'])
                        ->with('position:id,name,code')
                        ->orderBy('back_number'),
                    'staffs' => fn ($q) => $q->where('is_verified', true)
                        ->select(['id', 'team_id', 'name', 'position'])
                        ->orderBy('name'),
                ])
                ->orderBy('name')
                ->get();
        }
    } catch (\Throwable) {
        $teams = collect();
    }

    return view('teams-directory', compact('site', 'teams', 'search'));
})->name('teams.directory');

Route::get('/dokumen/{document}/download', function (TournamentDocument $document) {
    abort_unless($document->is_active, 404);
    abort_unless($document->file_path && Storage::disk('public')->exists($document->file_path), 404);

    $document->increment('download_count');

    $ext = pathinfo($document->file_path, PATHINFO_EXTENSION);
    $filename = str($document->title)->slug() . ($ext ? ".{$ext}" : '');

    return Storage::disk('public')->download($document->file_path, $filename);
})->name('documents.download');

// Health check route untuk Koyeb
Route::get('/health', function () {
    try {
        \Illuminate\Support\Facades\DB::connection()->getPdo();

        return response()->json([
            'status' => 'healthy',
            'timestamp' => now()->toISOString(),
            'app' => config('app.name'),
            'env' => config('app.env'),
        ], 200);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 'unhealthy',
            'error' => $e->getMessage(),
            'timestamp' => now()->toISOString(),
        ], 503);
    }
});

Route::get('/media/{media}', function (Media $media) {
    return response()->file($media->getPath());
})->name('media.show');

// Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
//     $request->fulfill();

//     return redirect('/admin');
// })->middleware(['auth', 'signed'])->name('verification.verify');

use Illuminate\Support\Facades\Auth;

Route::get('/teams/print', function () {
    $user = Auth::user();

    if (!$user) {
        abort(403, 'Unauthorized action.');
    }

    $query = Team::with(['staffs', 'players', 'user']);

    if (!$user->hasRole('admin')) {
        $query->where('user_id', $user->id);
    }

    $teams = $query->get();

    if ($teams->isEmpty()) {
        return 'Tidak ada data tim yang ditemukan untuk diekspor.';
    }

    $pdf = Pdf::loadView('exports.laporan-pdf', [
        'teams' => $teams,
    ])->setPaper('a4', 'landscape');

    return response($pdf->output(), 200)->header('Content-Type', 'application/pdf')->header('Content-Disposition', 'inline; filename="laporan-tim.pdf"');
})
    ->name('teams.print')
    ->middleware('auth');
