<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductsController;


Route::get('/', [AuthController::class, 'showLogin'])->name('login');

Route::post('/login', [AuthController::class, 'login']);


Route::post('/logout', [AuthController::class, 'logout']);


Route::middleware('auth')->group(function () {

    
    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    Route::resource('/products', ProductsController::class);

});
