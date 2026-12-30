<?php

use App\Models\Official;
use App\Models\SiteSetting;
use App\Models\Team;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

Route::get('/', function () {
    $site = SiteSetting::current();

    $heroOfficial = null;
    $greetingOfficial = null;
    $gridOfficials = collect();
    $phases = collect();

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
    } catch (\Throwable) {
        // Fallback to empty slots if database is unavailable
    }

    return view('welcome', compact('site', 'heroOfficial', 'greetingOfficial', 'gridOfficials', 'phases'));
});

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
