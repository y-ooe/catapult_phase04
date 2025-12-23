<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * プロフィール画面を表示する
     */
    public function show(): View
    {
        // ログイン中のユーザー情報を取得
        $user = Auth::user();

        return view('profile.show', compact('user'));
    }
}