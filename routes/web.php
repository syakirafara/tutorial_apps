<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TutorialController;
use App\Http\Controllers\TutorialDetailController;
use App\Http\Controllers\PublicController;

// ══════════════════════════════════════════
// PUBLIC — tidak perlu login
// ══════════════════════════════════════════
Route::get('/', fn() => redirect()->route('login'));

Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// Mahasiswa akses tanpa login — HARUS di luar middleware
Route::get('/presentation/{slug}', [PublicController::class, 'presentation'])->name('presentation');
Route::get('/finished/{slug}',     [PublicController::class, 'finished'])->name('finished');

// ══════════════════════════════════════════
// PROTECTED — wajib login
// ══════════════════════════════════════════
Route::middleware('auth.token')->group(function () {

    Route::get('/logout',    [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Master Tutorial CRUD
    Route::resource('tutorials', TutorialController::class);

    // Detail Tutorial CRUD
    Route::resource('tutorials.details', TutorialDetailController::class)->except(['show']);

    // Reorder drag & drop
    Route::post('tutorials/{tutorial}/details/reorder',
        [TutorialDetailController::class, 'reorder'])
        ->name('tutorials.details.reorder');

    // Toggle show/hide
    Route::post('tutorials/{tutorial}/details/{detail}/toggle',
        [TutorialDetailController::class, 'toggleStatus'])
        ->name('tutorials.details.toggle');
});