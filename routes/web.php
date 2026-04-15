<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AduanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AdminController;

Route::middleware(['auth','role:admin'])->group(function () {

    Route::get('/admin/aduan', [AdminController::class, 'index'])->name('admin.aduan');

    Route::post('/admin/aduan/{id}/update', [AdminController::class, 'update'])->name('admin.aduan.update');
     Route::delete('/admin/aduan/{id}', [AduanController::class, 'destroyByAdmin'])
        ->name('admin.aduan.delete');
});

Route::get('/', function () {
    return view('landing');
});


Route::middleware(['auth'])->group(function(){

  
    Route::get('/dashboard', function () {
    return redirect()->route('aduan.index');
});

   
    Route::resource('aduan', AduanController::class);

    
    Route::get('/kategori', [KategoriController::class, 'index']);
    Route::post('/kategori', [KategoriController::class, 'store']);

    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth','role:admin'])->group(function () {

    Route::get('/admin', function () {
        return view('admin.dashboard');
    });

    Route::post('/aduan/{id}/status', [AduanController::class, 'updateStatus']);
});

require __DIR__.'/auth.php';