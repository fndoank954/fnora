<?php

use App\Http\Controllers\Admin\MartialArtController;
use App\Http\Controllers\Admin\WeightClassController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnalysisController;
use App\Http\Controllers\AthleteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CoachController;
use App\Http\Controllers\CoachingController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\MatchController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\VideoAnalysisController;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Login dan registrasi Atlet/Pelatih
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');

    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

    Route::post('/forgot-password', function (Request $request) {
        $request->validate(['email' => ['required', 'email']]);
        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    })->name('password.email');
});

// Reset Password
Route::get('/reset-password/{token}', function (Request $request, string $token) {
    return view('auth.reset-password', [
        'token' => $token,
        'email' => $request->email,
    ]);
})->name('password.reset');

Route::post('/reset-password', function (Request $request) {
    $request->validate([
        'token' => ['required'],
        'email' => ['required', 'email'],
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => $password,
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));
        }
    );

    return $status === Password::PASSWORD_RESET
        ? redirect()->route('login')->with('status', __($status))
        : back()->withErrors(['email' => [__($status)]]);
})->name('password.update');

// Dashboard & fitur bersama Atlet + Coach
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function (Request $request) {
        $user = $request->user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'pelatih') {
            return app(CoachController::class)->dashboard($request);
        }

        return app(AthleteController::class)->dashboard($request);
    })->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil Atlet & Coach
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/tema', [ProfileController::class, 'updateTheme'])->name('profile.theme');

    // Pembinaan Atlet & Coach
    Route::get('/pembinaan', [CoachingController::class, 'index'])->name('coaching.index');
    Route::post('/pembinaan', [CoachingController::class, 'store'])->name('coaching.store');
    Route::patch('/pembinaan/{relation}/approve', [CoachingController::class, 'approve'])->name('coaching.approve');
    Route::patch('/pembinaan/{relation}/reject', [CoachingController::class, 'reject'])->name('coaching.reject');
    Route::delete('/pembinaan/{relation}', [CoachingController::class, 'destroy'])->name('coaching.destroy');
    Route::post('/pembinaan/kapasitas', [CoachingController::class, 'updateCapacity'])->name('coaching.capacity');

    // Jadwal Latihan (Atlet & Coach)
    Route::get('/jadwal-latihan', [TrainingController::class, 'index'])->name('training.index');
    // Coach: Program & Sesi Latihan
    Route::post('/jadwal-latihan/program', [TrainingController::class, 'storeProgram'])->name('training.program.store');
    Route::put('/jadwal-latihan/program/{program}', [TrainingController::class, 'updateProgram'])->name('training.program.update');
    Route::delete('/jadwal-latihan/program/{program}', [TrainingController::class, 'destroyProgram'])->name('training.program.destroy');
    Route::post('/jadwal-latihan/program/{program}/sesi', [TrainingController::class, 'storeSession'])->name('training.session.store');
    Route::put('/jadwal-latihan/sesi/{session}', [TrainingController::class, 'updateSession'])->name('training.session.update');
    Route::patch('/jadwal-latihan/sesi/{session}/move', [TrainingController::class, 'moveSession'])->name('training.session.move');
    Route::delete('/jadwal-latihan/sesi/{session}', [TrainingController::class, 'destroySession'])->name('training.session.destroy');
    // Atlet: Jadwal Mandiri & Ceklis
    Route::post('/jadwal-latihan/mandiri', [TrainingController::class, 'storeMandiri'])->name('training.mandiri.store');
    Route::put('/jadwal-latihan/mandiri/{session}', [TrainingController::class, 'updateMandiri'])->name('training.mandiri.update');
    Route::delete('/jadwal-latihan/mandiri/{session}', [TrainingController::class, 'destroyMandiri'])->name('training.mandiri.destroy');
    Route::patch('/jadwal-latihan/sesi/{session}/toggle', [TrainingController::class, 'toggleCompletion'])->name('training.session.toggle');

    // Analisis Video (Atlet & Coach)
    Route::get('/analisis-video', [VideoAnalysisController::class, 'index'])->name('video-analysis.index');
    Route::get('/analisis-video/status', [VideoAnalysisController::class, 'checkStatus'])->name('video-analysis.status');
    Route::get('/analisis-video/fetch-link', fn () => redirect()->route('video-analysis.create'));
    Route::post('/analisis-video/fetch-link', [VideoAnalysisController::class, 'fetchLinkVideo'])->name('video-analysis.fetch-link');
    Route::get('/analisis-video/temp-preview/{token}', [VideoAnalysisController::class, 'tempPreviewVideo'])
        ->where('token', '[0-9a-fA-F\-]{36}')
        ->name('video-analysis.temp-preview');
    Route::get('/analisis-video/create', [VideoAnalysisController::class, 'create'])->name('video-analysis.create');
    Route::post('/analisis-video', [VideoAnalysisController::class, 'store'])->name('video-analysis.store');
    Route::get('/analisis-video/atlet/{athlete}', [VideoAnalysisController::class, 'athleteVideos'])->whereNumber('athlete')->name('video-analysis.athlete');
    Route::get('/analisis-video/{id}', [VideoAnalysisController::class, 'show'])->whereNumber('id')->name('video-analysis.show');
    Route::delete('/analisis-video/{id}', [VideoAnalysisController::class, 'destroy'])->whereNumber('id')->name('video-analysis.destroy');
    Route::post('/analisis-video/{id}/komentar', [VideoAnalysisController::class, 'storeComment'])->whereNumber('id')->name('video-analysis.comment');
    Route::put('/analisis-video/komentar/{comment}', [VideoAnalysisController::class, 'updateComment'])->whereNumber('comment')->name('video-analysis.comment.update');
    Route::get('/analisis-video/stream/{matchId}/{videoId}', [VideoAnalysisController::class, 'streamVideo'])
        ->whereNumber('matchId')
        ->whereNumber('videoId')
        ->name('video-analysis.stream');
});

// Login Admin
Route::get('/loginadminFNARO954', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/loginadminFNARO954', [AdminController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.process');

// Halaman khusus Admin
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::delete('/users/{user}', [AdminController::class, 'deleteUser'])->name('users.delete');

        Route::get('/atlet', [AdminController::class, 'athletes'])->name('athletes.index');
        Route::patch('/atlet/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('athletes.toggle');

        Route::get('/coach', [AdminController::class, 'coaches'])->name('coaches.index');
        Route::patch('/coach/{user}/toggle', [AdminController::class, 'toggleUserStatus'])->name('coaches.toggle');

        Route::get('/profil', [AdminController::class, 'profile'])->name('profile');
        Route::put('/profil', [AdminController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profil/password', [AdminController::class, 'updatePassword'])->name('profile.password');

        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    });

// Master Data Admin (Cabang Bela Diri & Kelas Tanding)
Route::prefix('master')
    ->name('master.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
        Route::get('/cabang-bela-diri', [MartialArtController::class, 'index'])->name('martial-arts.index');
        Route::get('/cabang-bela-diri/create', [MartialArtController::class, 'create'])->name('martial-arts.create');
        Route::post('/cabang-bela-diri', [MartialArtController::class, 'store'])->name('martial-arts.store');
        Route::get('/cabang-bela-diri/{martialArt}/edit', [MartialArtController::class, 'edit'])->name('martial-arts.edit');
        Route::put('/cabang-bela-diri/{martialArt}', [MartialArtController::class, 'update'])->name('martial-arts.update');
        Route::patch('/cabang-bela-diri/{martialArt}/toggle', [MartialArtController::class, 'toggle'])->name('martial-arts.toggle');
        Route::delete('/cabang-bela-diri/{martialArt}', [MartialArtController::class, 'destroy'])->name('martial-arts.destroy');

        Route::get('/kelas-tanding', [WeightClassController::class, 'index'])->name('weight-classes.index');
        Route::get('/kelas-tanding/create', [WeightClassController::class, 'create'])->name('weight-classes.create');
        Route::post('/kelas-tanding', [WeightClassController::class, 'store'])->name('weight-classes.store');
        Route::get('/kelas-tanding/{weightClass}/edit', [WeightClassController::class, 'edit'])->name('weight-classes.edit');
        Route::put('/kelas-tanding/{weightClass}', [WeightClassController::class, 'update'])->name('weight-classes.update');
        Route::patch('/kelas-tanding/{weightClass}/toggle', [WeightClassController::class, 'toggle'])->name('weight-classes.toggle');
        Route::delete('/kelas-tanding/{weightClass}', [WeightClassController::class, 'destroy'])->name('weight-classes.destroy');
    });

// Halaman khusus Atlet (Pertandingan, Analisis lama, Riwayat)
Route::middleware(['auth', 'atlet'])->group(function () {
    Route::get('/pertandingan', [MatchController::class, 'index'])->name('matches.index');
    Route::get('/pertandingan/tambah', [MatchController::class, 'create'])->name('matches.create');
    Route::post('/pertandingan', [MatchController::class, 'store'])->name('matches.store');

    Route::get('/analisis', [AnalysisController::class, 'index'])->name('analysis.index');
    Route::get('/analisis/{id}', [AnalysisController::class, 'show'])->whereNumber('id')->name('analysis.show');
    Route::post('/analisis/{id}/mulai', [AnalysisController::class, 'store'])->whereNumber('id')->name('analysis.store');
    Route::get('/analisis/{matchId}/video/{videoId}', [AnalysisController::class, 'video'])
        ->whereNumber('matchId')
        ->whereNumber('videoId')
        ->name('analysis.video');
    Route::get('/analisis/hasil/{id}', [AnalysisController::class, 'result'])->whereNumber('id')->name('analysis.result');

    Route::get('/riwayat', [HistoryController::class, 'index'])->name('history.index');
});
