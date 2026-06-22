<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VoterController;
use Illuminate\Support\Facades\Route;

// ===== AUTH ROUTES =====
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.redirect');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ===== PUBLIC VOTER ROUTES (Tidak perlu login) =====
Route::get('/', [VoterController::class, 'home'])->name('voter.home');
Route::get('/kontestan', [VoterController::class, 'contestants'])->name('voter.contestants');
Route::get('/kontestan/{contestant}', [VoterController::class, 'contestantDetail'])->name('voter.contestant.detail');
Route::get('/hasil-voting', [VoterController::class, 'results'])->name('voter.results');

// ===== VOTER ROUTES (Perlu login) =====
Route::middleware('auth')->group(function () {
    Route::get('/profil', [VoterController::class, 'myProfile'])->name('voter.profile');
    Route::post('/vote', [VoterController::class, 'vote'])->name('voter.vote');
    Route::post('/ulasan', [VoterController::class, 'storeReview'])->name('voter.review.store');
    Route::put('/profil', [VoterController::class, 'updateProfile'])->name('voter.profile.update');
    Route::put('/profil/password', [VoterController::class, 'updatePassword'])->name('voter.profile.password');
    Route::get('/buat-password', [VoterController::class, 'showSetPassword'])->name('voter.set.password');
    Route::post('/buat-password', [VoterController::class, 'setPassword'])->name('voter.set.password.store');
});

// ===== ADMIN ROUTES =====
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Contestants Management
    Route::get('/kontestan', [AdminController::class, 'contestants'])->name('contestants');
    Route::get('/kontestan/tambah', [AdminController::class, 'createContestant'])->name('contestants.create');
    Route::post('/kontestan', [AdminController::class, 'storeContestant'])->name('contestants.store');
    Route::get('/kontestan/{contestant}/edit', [AdminController::class, 'editContestant'])->name('contestants.edit');
    Route::put('/kontestan/{contestant}', [AdminController::class, 'updateContestant'])->name('contestants.update');
    Route::delete('/kontestan/{contestant}', [AdminController::class, 'deleteContestant'])->name('contestants.delete');
    Route::patch('/kontestan/{contestant}/toggle', [AdminController::class, 'toggleContestant'])->name('contestants.toggle');

    // Reviews Management
    Route::get('/ulasan', [AdminController::class, 'reviews'])->name('reviews');
    Route::patch('/ulasan/{review}/approve', [AdminController::class, 'approveReview'])->name('reviews.approve');
    Route::patch('/ulasan/{review}/reject', [AdminController::class, 'rejectReview'])->name('reviews.reject');
    Route::delete('/ulasan/{review}', [AdminController::class, 'deleteReview'])->name('reviews.delete');

    // Voters Management
    Route::get('/pemirsa', [AdminController::class, 'voters'])->name('voters');
    Route::delete('/pemirsa/{user}', [AdminController::class, 'deleteVoter'])->name('voters.delete');

    // Votes Management
    Route::get('/voting', [AdminController::class, 'votes'])->name('votes');
    Route::post('/voting/reset', [AdminController::class, 'resetVotes'])->name('votes.reset');

    // Voting Settings (Tenggat Waktu)
    Route::get('/pengaturan-voting', [AdminController::class, 'votingSettings'])->name('voting.settings');
    Route::post('/pengaturan-voting', [AdminController::class, 'updateVotingSettings'])->name('voting.settings.update');

    // Reset Password Pemirsa
    Route::patch('/pemirsa/{user}/reset-password', [AdminController::class, 'resetVoterPassword'])->name('voters.reset-password');
});