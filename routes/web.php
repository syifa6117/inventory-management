<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\GudangController;

Route::get('/', [GudangController::class, 'index'])->name('gudang.index');

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function(){

    Route::get('/admin', function(){
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::resource('barang', BarangController::class);
    Route::resource('supplier', SupplierController::class);
});

Route::get('/gudang/index', [GudangController::class, 'index'])->name('gudang.index');