<?php

use Pest\ArchPresets\Custom;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingpageController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

// Route::get('/', function () {
//     return view('auth.login');
// });

Route::get('/', [LandingpageController::class, 'index'])->name('landingpage');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.auth');

Route::get('/register', [RegisterController::class, 'index'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.account');


Route::middleware(['authenticate'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); // di luar livewire

    // Middleware isAdmin
    Route::middleware(['isAdmin'])->group(function () {
        Route::get('/master/service', [ServiceController::class, 'index'])->name('master.service');
        
        //Route User
        Route::get('/user', [UserController::class, 'index'])->name('user');
    });

    //Route Customers
    Route::get('/master/customer', [CustomerController::class, 'index'])->name('master.customer');
    Route::post('/master/customer/store', [CustomerController::class, 'store'])->name('master.customer.store');

    //Route Service


    //Route Order
    Route::get('/transaction', [OrderController::class, 'index'])->name('order');
    Route::get('/transaction/print/{id}', [OrderController::class, 'print'])->name('order.print');



    //Route Logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout.auth');


    // Testing

});
