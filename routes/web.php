<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
// user
Route::resource('users', UserController::class)->middleware('auth');


// Home / Dashboard
Route::get('/', function () {
    return view('welcome');
});

// Auth routes (jika menggunakan Laravel Breeze / Jetstream)
// Route::middleware(['auth'])->group(function () {
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// CRUD Users (hanya admin bisa akses controller)
Route::resource('users', UserController::class);

// CRUD Categories (Admin saja)
Route::resource('categories', CategoryController::class);

// CRUD Suppliers (Admin saja)
Route::resource('suppliers', SupplierController::class);

// CRUD Items (Admin saja)
Route::resource('items', ItemController::class);

// CRUD Transactions (Admin & Staff bisa akses, tapi controller cek role)
Route::resource('transactions', TransactionController::class);

// Jika ingin menambahkan login/logout manual (jika tidak pakai Breeze/Jetstream)
// Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
// Route::post('login', [AuthController::class, 'login']);
// Route::post('logout', [AuthController::class, 'logout'])->name('logout');
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

use App\Http\Controllers\DashboardController;

// Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');


Route::middleware(['auth'])->group(function () {
    Route::get('/admin', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::get('/staff/dashboard', function () {
        return view('staff.dashboard');
    })->name('staff.dashboard');

    Route::get('/home', function () {
        return view('home');
    })->name('home');
});
Route::resource('users', App\Http\Controllers\UserController::class);
Route::resource('categories', App\Http\Controllers\CategoryController::class);
Route::resource('suppliers', App\Http\Controllers\SupplierController::class);
Route::resource('transactions', App\Http\Controllers\TransactionController::class);


Route::resource('users', UserController::class)->middleware('auth');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
