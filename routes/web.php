<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\RepositoryController;
use App\Http\Controllers\ProfileController; 
use App\Http\Controllers\MethodologyController; // ← 追加

Route::get('/', function () {
    return view('welcome');
});

// ユーザー登録処理
Route::post('signup', [RegisterController::class, 'register'])->name('signup');

// ログイン処理
Route::post('/login', [LoginController::class, 'login'])->name('login');

// パスワードリセット（仮）
Route::get('/password/reset', [LoginController::class, 'showLinkRequestForm'])->name('password.request');

// ログイン後の機能グループ
Route::middleware('auth')->group(function () {

    // ダッシュボード
    Route::get('/repositories.dashboard', [RepositoryController::class, 'index'])->name('repositories.dashboard');

    // 新規リポジトリ登録処理
    Route::post('/repositories', [RepositoryController::class, 'store'])->name('repositories.store');

    // リポジトリ詳細画面表示
    Route::get('/repositories/{repository}', [RepositoryController::class, 'show'])->name('repositories.show');

    // プロフィール画面表示
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    // GitHub連携処理 
    Route::post('/profile/github', [ProfileController::class, 'updateGithubToken'])->name('profile.github.store');

    // GitHub連携解除処理
    Route::delete('/profile/github', [ProfileController::class, 'destroyGithubToken'])->name('profile.github.destroy');

    // 1. 方法書作成の準備（PR選択画面）
    Route::get('/repositories/{id}/methodologies/create', [MethodologyController::class, 'create'])->name('methodologies.create');

    // 2. 方法書作成の実行（Gemini呼び出し）
    Route::post('/methodologies', [MethodologyController::class, 'store'])->name('methodologies.store');

    // 3. 作成された方法書の表示
    Route::get('/methodologies/{id}', [MethodologyController::class, 'show'])->name('methodologies.show');
});