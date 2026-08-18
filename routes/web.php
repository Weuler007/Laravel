<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;

// Página inicial pública do template Start Bootstrap.
Route::get('/', function () {
    return view('startbootstrap.index');
});

// Rotas de cadastro: exibem o formulário e salvam o usuário validado.
Route::get('/register', [UsersController::class, 'create'])->name('register.create');
Route::post('/register', [UsersController::class, 'store'])->name('register');

// Rotas de autenticação. O throttle reduz tentativas repetidas de força bruta.
Route::get('/login', [UsersController::class, 'loginForm'])->name('login');
Route::post('/login', [UsersController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.store');
Route::post('/logout', [UsersController::class, 'logout'])->name('logout');
