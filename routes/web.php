<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PizzaController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\UnauthController;
use App\Http\Controllers\ProfileController;

Route::get('/', [UnauthController::class, 'index'])->name('index');

Route::middleware('auth')->group(function () {
    Route::get('/', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/pizza', [PizzaController::class, 'index'])->name('pizza.view');
    Route::get('/pizza/data/{id}', [PizzaController::class, 'fetch'])->name('pizza.fetch');

    Route::get('/order', [OrderController::class, 'index'])->name('order.view');
    Route::get('/order/{id}', [OrderController::class, 'show'])->name('order.show');
    Route::post('/order/add', [OrderController::class, 'add'])->name('order.add');
    Route::post('/order/delivery', [OrderController::class, 'delivery'])->name('order.delivery');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/pizza/create', [PizzaController::class, 'create'])->name('pizza.create');
    Route::post('/pizza/store', [PizzaController::class, 'store'])->name('pizza.store');
    Route::get('/pizza/edit/{id?}', [PizzaController::class, 'edit'])->name('pizza.edit');
    Route::post('/pizza/update', [PizzaController::class, 'update'])->name('pizza.update');
    Route::get('/pizza/delete', [PizzaController::class, 'delete'])->name('pizza.delete');
    Route::post('/pizza/delete', [PizzaController::class, 'destroy'])->name('pizza.destroy');

    Route::get('/users', [UsersController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UsersController::class, 'create'])->name('users.create');
    Route::post('/users/create', [UsersController::class, 'store'])->name('users.store');
});

require __DIR__ . '/auth.php';