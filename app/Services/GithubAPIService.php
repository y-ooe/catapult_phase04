<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class GithubAPIService
{
    /**
     * GitHubトークンからユーザー名を確認・取得する
     */
    public function verifyUserName(string $token): ?string
    {
        $response = Http::withHeaders([
            'Authorization' => 'token ' . $token,
            'Accept' => 'application/vnd.github.v3+json',
        ])->get('https://api.github.com/user');

        if ($response->successful()) {
            return $response->json()['login'];
        }

        return null;
    }

    /**
     * オープンなプルリクエスト一覧を取得する
     */
    public function fetchOpenPullRequests(string $repoUrl, string $token): array
    {
        $path = parse_url($repoUrl, PHP_URL_PATH);
        $repoPath = trim($path, '/');

        $url = "https://api.github.com/repos/{$repoPath}/pulls?state=all";

        // ▼▼▼ ここが修正ポイント ▼▼▼
        // トークンがある時だけヘッダーを作る（空の場合は認証なしでアクセスする）
        $headers = [
            'Accept' => 'application/vnd.github.v3+json',
        ];

        if (!empty($token)) {
            $headers['Authorization'] = 'token ' . $token;
        }

        $response = Http::withHeaders($headers)->get($url);
        // ▲▲▲ ここまで ▲▲▲

        if ($response->failed()) {
            return [];
        }

        return $response->json();
    }

    public function fetchPullRequestDetails(string $repoUrl, int $prNumber, string $token): array
    {
        $path = parse_url($repoUrl, PHP_URL_PATH);
        $repoPath = trim($path, '/');

        $url = "https://api.github.com/repos/{$repoPath}/pulls/{$prNumber}";

        $headers = [
            'Accept' => 'application/vnd.github.v3+json',
        ];

        if (!empty($token)) {
            $headers['Authorization'] = 'token ' . $token;
        }

        $response = Http::withHeaders($headers)->get($url);

        if ($response->failed()) {
            throw new Exception("GitHubからのPR情報取得に失敗しました: " . $response->status());
        }

        return $response->json();
    }

    /**
     * 指定されたPRの差分データ（Diff）を取得する
     */
    public function fetchDiff(string $repoUrl, int $prNumber, string $token): string
    {
        $path = parse_url($repoUrl, PHP_URL_PATH);
        $repoPath = trim($path, '/');

        $url = "https://api.github.com/repos/{$repoPath}/pulls/{$prNumber}";

        // ▼▼▼ Diff取得も同様に修正 ▼▼▼
        $headers = [
            'Accept' => 'application/vnd.github.v3.diff',
        ];

        if (!empty($token)) {
            $headers['Authorization'] = 'token ' . $token;
        }

        $response = Http::withHeaders($headers)->get($url);
        // ▲▲▲ ここまで ▲▲▲

        if ($response->failed()) {
            throw new Exception("GitHubからの差分取得に失敗しました: " . $response->status());
        }

        return $response->body();
    }
}