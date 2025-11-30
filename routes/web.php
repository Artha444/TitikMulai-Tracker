<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\HabitController;

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

// Register Routes
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'postRegister']);

// Login Routes
Route::get('/login', [AuthController::class, 'login'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'postLogin']);

// Logout Route
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Main Application Routes (Requires Authentication)
|--------------------------------------------------------------------------
*/

// Hanya user yang sudah login yang bisa mengakses halaman ini
Route::middleware('auth')->group(function () {

    // Route untuk Home
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // ROUTES UNTUK KELOLA KEBIASAAN
    Route::resource('habits', HabitController::class);
    // Menggunakan Route::resource() lebih efisien, tapi kita buat manual sesuai yang diminta
    Route::get('/habits', [HabitController::class, 'index'])->name('habits.index'); // Menampilkan daftar & form tambah
    Route::post('/habits', [HabitController::class, 'store'])->name('habits.store'); // Menyimpan kebiasaan baru
    Route::delete('/habits/{habit}', [HabitController::class, 'destroy'])->name('habits.destroy'); // Menghapus kebiasaan
});

// Redirect root URL ke halaman Home jika sudah login, atau Login jika belum
Route::get('/', function () {
    if (Auth::check()) {
        return redirect('/home');
    }
    return redirect('/login');
});
Route::patch('/habits/{habit}/track', [\App\Http\Controllers\HabitController::class, 'track'])->name('habits.track');

Route::middleware('auth')->group(function () {

    // Route untuk Home
    Route::get('/home', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');

    // ROUTES KELOLA KEBIASAAN (CRUD)
    Route::get('/habits', [\App\Http\Controllers\HabitController::class, 'index'])->name('habits.index');      // Daftar & Form Tambah
    Route::post('/habits', [\App\Http\Controllers\HabitController::class, 'store'])->name('habits.store');      // Menyimpan baru
    Route::delete('/habits/{habit}', [\App\Http\Controllers\HabitController::class, 'destroy'])->name('habits.destroy'); // Menghapus

    // FITUR BARU: EDIT DAN UPDATE
    Route::get('/habits/{habit}/edit', [\App\Http\Controllers\HabitController::class, 'edit'])->name('habits.edit'); // Tampilan Edit
    Route::patch('/habits/{habit}', [\App\Http\Controllers\HabitController::class, 'update'])->name('habits.update'); // Proses Update

    // FITUR BARU: TRACKING DAN RESET
    Route::patch('/habits/{habit}/track', [\App\Http\Controllers\HabitController::class, 'track'])->name('habits.track'); // Menandai Selesai
    Route::patch('/habits/{habit}/reset', [\App\Http\Controllers\HabitController::class, 'resetStreak'])->name('habits.reset'); // Reset Streak
});

Route::get('/calendar/{year?}/{month?}', [\App\Http\Controllers\HomeController::class, 'calendar'])->name('calendar.index');

Route::get('/about', [\App\Http\Controllers\HomeController::class, 'about'])->name('pages.about');

Route::get('/api/calendar/completions/{date}', [HomeController::class, 'getDailyCompletions']);