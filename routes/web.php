<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MedicineController;    
use App\Http\Controllers\BatchController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('home');
});

// Authentication Routes
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes (Require Authentication)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Medicine Routes
    Route::resource('medicines', MedicineController::class);

    // Batch Routes
    Route::resource('batches', BatchController::class);

    // Order Routes
    Route::resource('orders', OrderController::class);
    Route::post('/orders/{order}/verify', [OrderController::class, 'verify'])->name('orders.verify');

    // Order Item Routes
    Route::resource('order_items', OrderItemController::class)->only(['store', 'destroy']);
});



