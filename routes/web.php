<?php

use App\Models\Team;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Support\Facades\Route;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

Route::get('/', function () {
    return view('welcome');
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

    // Pastikan user sudah login, jika tidak return 403 atau redirect
    if (!$user) {
        abort(403, 'Unauthorized action.');
    }

    $query = Team::with(['staffs', 'players', 'user']);

    // Menggunakan method Spatie 'hasRole'
    // Ganti 'admin' dengan nama role yang Anda buat (misal: 'super-admin' atau 'Admin')
    if (!$user->hasRole('admin')) {
        // Jika BUKAN admin, filter hanya milik user tersebut
        $query->where('user_id', $user->id);
    }

    $teams = $query->get();

    // Opsional: Cek jika data kosong agar tidak error saat render PDF
    if ($teams->isEmpty()) {
         return "Tidak ada data tim yang ditemukan untuk diekspor.";
    }

    $pdf = Pdf::loadView('exports.laporan-pdf', [
        'teams' => $teams,
    ])->setPaper('a4', 'landscape');

    return response($pdf->output(), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="laporan-tim.pdf"');
})->name('teams.print')->middleware('auth'); // Pastikan middleware auth terpasang



