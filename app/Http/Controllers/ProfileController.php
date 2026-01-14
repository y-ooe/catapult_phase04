<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse; 
use App\Services\GithubAPIService;  
use Illuminate\Support\Facades\Hash;


class ProfileController extends Controller
{
    //プロフィール画面を表示する
    public function show(): View
    {
        // ログイン中のユーザー情報を取得
        $user = Auth::user();

        return view('profile.show', compact('user'));
    }

    //GitHubトークンを登録する 
    public function updateGithubToken(Request $request, GithubAPIService $githubService): RedirectResponse
    {
        $request->validate([
            'github_token' => 'required|string',
        ]);

        $token = $request->input('github_token');

        // Serviceを使ってGitHubユーザー名を確認
        $githubUserName = $githubService->verifyUserName($token);

        if ($githubUserName) {
            /** @var \App\Models\User $user */
            $user = Auth::user();

            $user->update([
                'github_token' => $token,
                'github_username' => $githubUserName,
            ]);

            return back()
                ->with('success', 'GitHubアカウント(' . $githubUserName . ')を連携しました。');
        }

        // 失敗時
        return back()->withErrors(['github_token' => '無効なトークン、または通信エラーです。']);
    }

    //GitHub連携を解除する
    public function destroyGithubToken(): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $user->update([
            'github_token' => null,
            'github_username' => null,
        ]);

        return back()->with('success', 'GitHub連携を解除しました。');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'min:8'],
        ]);

        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('status', 'password-updated');
    }
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

}