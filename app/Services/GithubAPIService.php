<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class GithubAPIService
{
    /**
     * GitHubトークンからユーザー名を確認・取得する
     * @param string $token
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

    /**
     * 【追加】オープンなプルリクエスト一覧を取得する
     * @param string $repoUrl
     * @param string $token
     * @return array
     */
    public function fetchOpenPullRequests(string $repoUrl, string $token): array
    {
        // URLから "user/repo" の部分を取り出す
        $path = parse_url($repoUrl, PHP_URL_PATH);
        $repoPath = trim($path, '/');

        // PR一覧取得API (state=openで開いているものだけ)
        $url = "https://api.github.com/repos/{$repoPath}/pulls?state=open";

        $response = Http::withHeaders([
            'Authorization' => 'token ' . $token,
            'Accept' => 'application/vnd.github.v3+json',
        ])->get($url);

        if ($response->failed()) {
            return []; // 失敗したら空の配列を返す
        }

        return $response->json();
    }

    /**
     * 【追加】指定されたPRの差分データ（Diff）を取得する
     * @param string $repoUrl
     * @param int $prNumber
     * @param string $token
     * @return string
     */
    public function fetchDiff(string $repoUrl, int $prNumber, string $token): string
    {
        $path = parse_url($repoUrl, PHP_URL_PATH);
        $repoPath = trim($path, '/');

        // PRの詳細取得API
        $url = "https://api.github.com/repos/{$repoPath}/pulls/{$prNumber}";

        // 重要: ヘッダーに '.diff' を指定することで、差分テキストをもらう
        $response = Http::withHeaders([
            'Authorization' => 'token ' . $token,
            'Accept' => 'application/vnd.github.v3.diff', 
        ])->get($url);

        if ($response->failed()) {
            throw new Exception("GitHubからの差分取得に失敗しました: " . $response->status());
        }

        return $response->body(); // 差分のテキストデータを返す
    }
}