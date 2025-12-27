<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RepositoryController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController; 

Route::get('/', function () {
    return view('welcome');
});

// ユーザー登録処理
Route::post('signup', [RegisterController::class, 'register'])->name('signup');

// ログイン処理
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::get('/login', function () {
    if (Auth::check()) {
        return redirect()->route('repositories.dashboard');
    }
    return view('welcome');
})->name('login.form');

// パスワードリセット（仮）
Route::get('/password/reset', [LoginController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/password/email', [LoginController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('/password/reset/{token}', [LoginController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [LoginController::class, 'reset'])->name('password.update');


Route::get('/repositories/dashboard', function () {
    return view('repositories.dashboard');
})->middleware('auth')->name('repositories.login');

// リポジトリ関連
Route::middleware('auth')->group(function () {

    Route::get('/repositories/dashboard', [RepositoryController::class, 'index'])
    ->middleware('auth')
    ->name('repositories.dashboard');

    // 新規リポジトリ登録処理
    Route::post('/repositories', [RepositoryController::class, 'store'])->name('repositories.store');

    // リポジトリ詳細画面表示
    Route::get('/repositories/{repository}', [RepositoryController::class, 'show'])->name('repositories.show');

    //リポジトリ更新処理
    Route::put('/repositories/{repository}', [RepositoryController::class, 'update'])->name('repositories.update');

    // リポジトリ削除（リソースルートがあれば不要ですが、念のため記述）
    Route::delete('/repositories/{repository}', [RepositoryController::class, 'destroy'])->name('repositories.destroy');

    // リポジトリ復元（Undo機能用）
    Route::post('/repositories/{id}/restore', [RepositoryController::class, 'restore'])->name('repositories.restore');
    
    //プロフィール画面表示
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    // GitHub連携処理 
    Route::post('/profile/github', [ProfileController::class, 'updateGithubToken'])->name('profile.github.store');

    //GitHub連携解除処理
    Route::delete('/profile/github', [ProfileController::class, 'destroyGithubToken'])->name('profile.github.destroy');
});
