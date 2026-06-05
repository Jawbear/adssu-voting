<?php

use Illuminate\Support\Facades\Http;

Route::get('/face-models/{filename}', function ($filename) {
    if (!preg_match('/^[a-zA-Z0-9_\-\.]+$/', $filename)) {
        abort(404);
    }
    $url = 'https://justadudewhohacks.github.io/face-api.js/models/' . $filename;
    $response = Http::timeout(30)->get($url);
    if (!$response->successful()) {
        abort(404);
    }
    $type = str_ends_with($filename, '.json') ? 'application/json' : 'application/octet-stream';
    return response($response->body(), 200, [
        'Content-Type' => $type,
        'Cache-Control' => 'public, max-age=31536000',
    ]);
})->name('face-models');

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ElectionController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\CandidateController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VoteController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/register/verify-otp', [AuthController::class, 'showOtpForm'])->name('register.otp');
    Route::post('/register/verify-otp', [AuthController::class, 'verifyOtp'])->name('register.verifyOtp');
    Route::post('/register/resend-otp', [AuthController::class, 'resendOtp'])->name('register.resendOtp');

    // Face registration (after OTP verified)
    Route::get('/register/face', [\App\Http\Controllers\FaceAuthController::class, 'showRegisterForm'])->name('register.face');
    Route::post('/register/face', [\App\Http\Controllers\FaceAuthController::class, 'register'])->name('register.face.store');


    // Forgot Password
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.forgot');
    Route::post('/forgot-password', [AuthController::class, 'sendResetOtp'])->name('password.sendOtp');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.showReset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.reset');
    Route::post('/reset-password/resend-otp', [AuthController::class, 'resendResetOtp'])->name('password.resendOtp');

    // Login face step (Step 2 for voters with face registered)
    Route::get('/login/face', [\App\Http\Controllers\FaceAuthController::class, 'showVerifyForm'])->name('login.face');
    Route::post('/login/face', [\App\Http\Controllers\FaceAuthController::class, 'verify'])->name('login.face.verify');

    // Google OAuth (students auto-register via Google)
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
    Route::get('/access-denied', [AuthController::class, 'accessDenied'])->name('google.denied');

    // Google sign-up OTP verification
    Route::get('/auth/google/verify-otp', [AuthController::class, 'showGoogleOtpForm'])->name('google.otp');
    Route::post('/auth/google/verify-otp', [AuthController::class, 'verifyGoogleOtp'])->name('google.verifyOtp');
    Route::post('/auth/google/resend-otp', [AuthController::class, 'resendGoogleOtp'])->name('google.resendOtp');
});

// Temporary: Seed elections (remove after use)
Route::get('/seed-elections-x9k2m', function () {
    (new \Database\Seeders\ElectionSeeder())->run();
    return 'Seeded 10 elections with positions and candidates!';
});

// Public verification route
Route::get('/verify-receipt', [VoteController::class, 'verifyReceipt'])->name('verify.receipt');

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [ElectionController::class, 'dashboard'])->name('dashboard');

    // Profile (all authenticated users)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password/send-otp', [ProfileController::class, 'sendPasswordOtp'])->name('profile.password.sendOtp');
    Route::post('/profile/password/verify-otp', [ProfileController::class, 'verifyPasswordOtp'])->name('profile.password.verifyOtp');

    // Elections (all authenticated users)
    Route::get('/elections', [ElectionController::class, 'index'])->name('elections.index');

    // Election management (admin + super_admin)
    Route::middleware('role:super_admin,admin')->group(function () {
        Route::post('/elections', [ElectionController::class, 'store'])->name('elections.store');
        Route::get('/elections/{election}', [ElectionController::class, 'show'])->name('elections.show');
        Route::put('/elections/{election}', [ElectionController::class, 'update'])->name('elections.update');
        Route::delete('/elections/{election}', [ElectionController::class, 'destroy'])->name('elections.destroy');

        // Positions
        Route::post('/positions', [PositionController::class, 'store'])->name('positions.store');
        Route::delete('/positions/{position}', [PositionController::class, 'destroy'])->name('positions.destroy');

        // Candidates
        Route::post('/candidates', [CandidateController::class, 'store'])->name('candidates.store');
        Route::delete('/candidates/{candidate}', [CandidateController::class, 'destroy'])->name('candidates.destroy');

        // Audit Logs
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });

    // Voting (voters only)
    Route::middleware('role:voter')->group(function () {
        Route::get('/vote/{election}', [VoteController::class, 'showBallot'])->name('elections.vote');
        Route::post('/vote/{election}', [VoteController::class, 'submitVote'])->name('elections.submitVote');
        Route::get('/vote/{election}/receipt', [VoteController::class, 'receipt'])->name('elections.receipt');
    });

    // Results (all authenticated users)
    Route::get('/results', [VoteController::class, 'results'])->name('results.index');
    Route::get('/results/{election}', [VoteController::class, 'showResults'])->name('results.show');

    // User management (super_admin only)
    Route::middleware('role:super_admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    });
});
