<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RepositoryController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/repositories', [RepositoryController::class, 'index']);
