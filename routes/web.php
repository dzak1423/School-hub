<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\TeacherController;
use Illuminate\Support\Facades\Route;

// ---------- Public website (hanya membaca data) ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');

Route::resource('programs', ProgramController::class)->only(['index', 'show']);
Route::resource('teachers', TeacherController::class)->only(['index']);
Route::resource('facilities', FacilityController::class)->only(['index', 'show']);
Route::resource('activities', ActivityController::class)->only(['index', 'show']);
Route::resource('blog', PostController::class)->only(['index', 'show']);

// ---------- Management Area (CRUD, tanpa login) ----------
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [HomeController::class, 'admin'])->name('dashboard');

    Route::resource('programs', ProgramController::class)->except('show');
    Route::resource('teachers', TeacherController::class)->except('show');
    Route::resource('facilities', FacilityController::class)->except('show');
    Route::resource('activities', ActivityController::class)->except('show');
    Route::resource('posts', PostController::class)->except('show');
});
