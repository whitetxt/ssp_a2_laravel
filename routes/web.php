<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PizzaController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\UnauthController;
use App\Http\Controllers\ProfileController;

Route::get('/', [UnauthController::class, 'index'])->name('index');

Route::middleware('auth')->group(function () {
    Route::get('/', [OrderController::class, 'index'])->name('dashboard');
    Route::permanentRedirect('/', '/order');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/pizza', [PizzaController::class, 'index'])->name('pizza.view');
    Route::get('/pizza/data/{id}', [PizzaController::class, 'fetch'])->name('pizza.fetch');

    Route::get('/order', [OrderController::class, 'index'])->name('order.view');
    Route::get('/order/{id}', [OrderController::class, 'show'])->name('order.show');
    Route::post('/order/add', [OrderController::class, 'add'])->name('order.add');
    Route::post('/order/delivery', [OrderController::class, 'delivery'])->name('order.delivery');
    Route::post('/order/submit', [OrderController::class, 'submit'])->name('order.submit');
    Route::post('/order/reorder', [OrderController::class, 'reorder'])->name('order.reorder');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/pizza', [PizzaController::class, 'adminIndex'])->name('pizza.admin.view');
    Route::get('/admin/pizza/create', [PizzaController::class, 'create'])->name('pizza.admin.create');
    Route::post('/admin/pizza/store', [PizzaController::class, 'store'])->name('pizza.admin.store');
    Route::get('/admin/pizza/edit/{id?}', [PizzaController::class, 'edit'])->name('pizza.admin.edit');
    Route::post('/admin/pizza/update', [PizzaController::class, 'update'])->name('pizza.admin.update');
    //Route::get('/admin/pizza/delete', [PizzaController::class, 'delete'])->name('pizza.admin.delete');
    Route::get('/admin/pizza/delete/{id?}', [PizzaController::class, 'delete'])->name('pizza.admin.delete');
    Route::post('/admin/pizza/delete', [PizzaController::class, 'destroy'])->name('pizza.admin.destroy');

    Route::get('/admin/users', [UsersController::class, 'index'])->name('users.index');
    Route::get('/admin/users/create', [UsersController::class, 'create'])->name('users.create');
    Route::post('/admin/users/create', [UsersController::class, 'store'])->name('users.store');
});

require __DIR__ . '/auth.php';
