<?php

use App\Http\Controllers\Admin\AdminController;
use Illuminate\Support\Facades\Route;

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

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::group(['prefix' => 'admin', 'middleware' => 'web'], function () {
    Route::get('pulse-login', [AdminController::class, 'pulseAdminLoginPage'])->name('admin.pulse-login');
    Route::post('pulse-login', [AdminController::class, 'loginPulseAdmin'])->name('admin.pulse-login');
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::post('pulse-logout', [AdminController::class, 'logoutPulseAdmin'])->name('admin.pulse-logout');
});

Route::stripeWebhooks('payment-checkout-status');
