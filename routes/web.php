<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\DashboardSiswaController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth','role:admin'])->group(function () {

    // Dashboard Admin (pakai controller)
    Route::get('/admin/dashboard', [DashboardAdminController::class, 'index'])
        ->name('admin.dashboard');

    // CRUD Buku & Kategori
    Route::resource('books', BookController::class);
    Route::resource('categories', CategoryController::class);

    // Laporan
    Route::get('/admin/laporan', [LoanController::class, 'laporan'])
        ->name('admin.laporan');

        // CREATE
    Route::get('/admin/laporan/create', [LoanController::class, 'create'])
        ->name('loan.create');

    // STORE
    Route::post('/admin/laporan', [LoanController::class, 'storeAdmin'])
        ->name('loan.store');

    // EDIT
    Route::get('/admin/laporan/{loan}/edit', [LoanController::class, 'edit'])
        ->name('loan.edit');

    // UPDATE
    Route::put('/admin/laporan/{loan}', [LoanController::class, 'update'])
        ->name('loan.update');

    // DELETE
    Route::delete('/admin/laporan/{loan}', [LoanController::class, 'destroy'])
        ->name('loan.destroy');

    // Approve Pinjam & Return
    Route::patch('/admin/loan/{loan}/approve', [LoanController::class, 'approve'])
        ->name('loan.approve');

    Route::patch('/admin/loan/{loan}/approve-return', [LoanController::class, 'approveReturn'])
        ->name('loan.approveReturn');

    // Data Member
    Route::get('/members', [MemberController::class, 'index'])
        ->name('members.index');

    Route::get('/members/create', [MemberController::class, 'createAdmin'])
        ->name('members.create');

    Route::post('/members', [MemberController::class, 'storeAdmin'])
        ->name('members.store');

    Route::get('/members/{member}/edit', [MemberController::class, 'edit'])
        ->name('members.edit');

    Route::put('/members/{member}', [MemberController::class, 'update'])
        ->name('members.update');

    Route::delete('/members/{member}', [MemberController::class, 'destroy'])
        ->name('members.destroy');
});


Route::middleware(['auth','role:siswa'])->group(function () {

    // Dashboard Siswa
    Route::get('/member/dashboard', [DashboardSiswaController::class, 'index'])
        ->middleware('member') // wajib sudah daftar anggota
        ->name('member.dashboard');

    // List Buku
    Route::get('/buku', [BookController::class, 'listForSiswa'])
        ->middleware('member')
        ->name('siswa.buku');

    // Pinjam Buku
    Route::post('/pinjam/{book}', [LoanController::class, 'store'])
        ->middleware('member')
        ->name('loans.store');

    // Buku Saya
    Route::get('/buku-saya', [LoanController::class, 'index'])
        ->middleware('member')
        ->name('loans.index');

    // Kembalikan Buku
    Route::patch('/kembalikan/{loan}', [LoanController::class, 'returnBook'])
        ->middleware('member')
        ->name('loans.return');

    // Daftar Anggota
    Route::get('/daftar-anggota', [MemberController::class, 'create'])
        ->name('member.create');

    Route::post('/daftar-anggota', [MemberController::class, 'store'])
        ->name('member.store');
});

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';