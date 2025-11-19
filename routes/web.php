<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AlumniController;
use App\Http\Controllers\MajorController;
use App\Http\Controllers\BatchController;
use App\Http\Controllers\AdminDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the Application's ServiceProvider and
| all of them will be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes (hanya bisa diakses oleh role 'admin')
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::resource('admin/alumnis', AlumniController::class)->except(['show']); // Alumni dikelola admin
    Route::resource('admin/majors', MajorController::class);
    Route::resource('admin/batches', BatchController::class);
});

// Alumni Routes (profil alumni bisa dilihat oleh semua authenticated users, tapi edit hanya oleh pemilik)
Route::middleware(['auth'])->group(function () {
    Route::get('/alumni/{alumni}', [AlumniController::class, 'show'])->name('alumni.show');
    Route::get('/profile/alumni', [AlumniController::class, 'editProfile'])->name('alumni.edit_profile');
    Route::patch('/profile/alumni', [AlumniController::class, 'updateProfile'])->name('alumni.update_profile');
});

require __DIR__.'/auth.php';