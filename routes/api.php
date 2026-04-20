<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

/*
|─────────────────────────────────────────────────────
| API Routes — Webservice Server
| Semua endpoint publik, tanpa autentikasi
| Base URL: http://localhost:8080/api/
|─────────────────────────────────────────────────────
*/

// Semua tutorial semua mata kuliah
// GET /api/all
Route::get('/all', [ApiController::class, 'getAllTutorials']);

// Tutorial per kode mata kuliah
// GET /api/A11.64404
Route::get('/{kode_matkul}', [ApiController::class, 'getTutorialByMatkul']);