<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RepositoryController;

use App\Http\Controllers\Auth\LoginController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/repositories', [RepositoryController::class, 'index']);
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::get('/password/reset', [LoginController::class, 'showLinkRequestForm'])->name('password.request');
