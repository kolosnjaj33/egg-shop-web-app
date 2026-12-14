<?php

use App\Catalog\EggPackageCatalog;
use App\Http\Controllers\CartController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome', [
        'packages' => EggPackageCatalog::all(),
    ]);
})->name('home');

Route::get('/packages', [PackageController::class, 'index'])->name('packages.index');
Route::view('/subscribe', 'subscribe')->name('subscribe');
Route::view('/farm', 'farm')->name('farm');
Route::view('/questions', 'questions')->name('questions');
Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
Route::post('/cart', [CartController::class, 'store'])->name('cart.store');
Route::patch('/cart/{package}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{package}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

Route::get('/locale/{locale}', LocaleController::class)->name('locale.switch');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
