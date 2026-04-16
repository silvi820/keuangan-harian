<?php

use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/transaksi', [TransaksiController::class, 'index']); 
Route::get('/transaksi/create', [TransaksiController::class, 'create']); 
Route::post('/transaksi', [TransaksiController::class, 'store']);