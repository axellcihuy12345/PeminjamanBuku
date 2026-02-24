<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;


Route::get('/', function () {
    return redirect()->route('login');
});



Route::middleware(['auth','role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('books', BookController::class);
    Route::resource('categories', CategoryController::class);

    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::delete('/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');

});


Route::middleware(['auth','role:siswa'])->group(function () {

    Route::get('/member/dashboard', function () {
        return view('siswa.dashboard');
    })->middleware('member')   // wajib sudah daftar anggota
      ->name('member.dashboard');

    Route::get('/daftar-anggota', [MemberController::class, 'create'])
        ->name('member.create');

    Route::post('/daftar-anggota', [MemberController::class, 'store'])
        ->name('member.store');

});



Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';