<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CatalogController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogController as Catalog;
use App\Http\Controllers\OrdersController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/aboussst', [HomeController::class, 'indexAbdawout'])->name('catalogs.index');
Route::get('/about', [HomeController::class, 'indexAbout'])->name('about');
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [Catalog::class, 'index'])->name('catalogs');
Route::get('/catalogs/{catalog}', [Catalog::class, 'show'])->name('catalogs.show');


Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Forgot Password
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});


Route::prefix('admin')->middleware('auth')->middleware('admin.access')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('catalogs', [CatalogController::class, 'index'])->name('catalogs.index');
    Route::get('catalogs/{catalog}/edit', [CatalogController::class, 'edit'])->name('catalogs.edit');
    Route::get('catalogs/create', [CatalogController::class, 'create'])->name('catalogs.create');
    Route::put('catalogs/{catalog}/update', [CatalogController::class, 'update'])->name('catalogs.update');
    Route::post('catalogs/store', [CatalogController::class, 'store'])->name('catalogs.store');
    Route::delete('catalogs/{catalog}/destroy', [CatalogController::class, 'destroy'])->name('catalogs.destroy');

    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::get('orders-report', [OrderController::class, 'report'])->name('orders.report');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});



Route::get('/order', [OrdersController::class, 'create'])->name('order.create');
Route::post('/order', [OrdersController::class, 'store'])->name('order.store');
Route::get('/order/success/{id}', [OrdersController::class, 'success'])->name('order.success');


Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
