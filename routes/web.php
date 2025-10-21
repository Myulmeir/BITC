<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuestController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- RUTE GUEST ---
// Tampilkan halaman statis
Route::get('/', [GuestController::class, 'home'])->name('home');

// Alur Pemesanan (Guest)
Route::get('/pesan-sekarang', [OrderController::class, 'createGuestOrder'])->name('order.guest.create');
Route::post('/pesan-store', [OrderController::class, 'storeGuestOrder'])->name('order.guest.store');
Route::get('/pesan-receipt/{order}', [OrderController::class, 'showReceipt'])->name('order.receipt');


// --- RUTE AUTENTIKASI (Login, Register, dll) ---
// Ini sudah dibuat oleh Laravel Breeze
require __DIR__.'/auth.php';


// --- RUTE USER (Yang sudah login) ---
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Tambahkan rute lain untuk user di sini
});


// --- RUTE ADMIN ---
Route::middleware(['auth', 'role:admin,superadmin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    // Tambahkan rute CRUD untuk Announcement, Testimoni, dll.
});

// --- RUTE SUPER ADMIN ---
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->group(function () {
    Route::get('/manage-users', [AdminController::class, 'manageUsers'])->name('superadmin.users');
    // Rute lain khusus Super Admin
});