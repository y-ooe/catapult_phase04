<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GithubAPIService
{
    /**
     * GitHubトークンからユーザー名を確認・取得する
     * * @param string $token
     * @return string|null ユーザー名（取得失敗時はnull）
     */
    public function verifyUserName(string $token): ?string
    {
        // GitHub API v3 (REST) の User エンドポイントを叩く
        $response = Http::withHeaders([
            'Authorization' => 'token ' . $token,
            'Accept' => 'application/vnd.github.v3+json',
        ])->get('https://api.github.com/user');

        if ($response->successful()) {
            // レスポンスから 'login' (ユーザー名) を返す
            return $response->json()['login'];
        }

        return null;
    }
    
    
}