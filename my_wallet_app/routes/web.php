<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

// Registration Routes
Route::get('register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

// Password Reset Routes
Route::get('password/reset', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Dashboard
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// Topup routes
Route::prefix('topup')->middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\TopupController::class, 'index'])->name('topup.index');
    Route::get('/create', [App\Http\Controllers\TopupController::class, 'create'])->name('topup.create');
    Route::post('/', [App\Http\Controllers\TopupController::class, 'store'])->name('topup.store');
    Route::get('/{id}', [App\Http\Controllers\TopupController::class, 'show'])->name('topup.show');
});

// Expense routes
Route::prefix('expenses')->middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/create', [App\Http\Controllers\ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/', [App\Http\Controllers\ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/{id}', [App\Http\Controllers\ExpenseController::class, 'show'])->name('expenses.show');
    Route::get('/{id}/edit', [App\Http\Controllers\ExpenseController::class, 'edit'])->name('expenses.edit');
    Route::put('/{id}', [App\Http\Controllers\ExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/{id}', [App\Http\Controllers\ExpenseController::class, 'destroy'])->name('expenses.destroy');
});

// Expense Group routes
Route::prefix('expense-groups')->middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\ExpenseGroupController::class, 'index'])->name('expense-groups.index');
    Route::get('/create', [App\Http\Controllers\ExpenseGroupController::class, 'create'])->name('expense-groups.create');
    Route::post('/', [App\Http\Controllers\ExpenseGroupController::class, 'store'])->name('expense-groups.store');
    Route::delete('/{id}', [App\Http\Controllers\ExpenseGroupController::class, 'destroy'])->name('expense-groups.destroy');
});

// Profile routes
Route::prefix('profile')->middleware('auth')->group(function () {
    Route::get('/', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::get('/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.update.password');
});
