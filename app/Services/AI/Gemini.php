<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Exception;

class Gemini
{
    private $apiKey;

    public function __construct()
    {
        // .env から APIキーを取得
        $this->apiKey = env('GEMINI_API_KEY');
    }

    /**
     * 差分データを受け取り、方法書を生成する
     *
     * @param string $diffData 差分データ
     * @return string 生成された方法書
     */
    public function generateMethodology(string $diffData): string
    {
        // 修正後（リストにあった gemini-2.5-flash を指定）
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$this->apiKey}";

        // AIへの命令（プロンプト）
        $prompt = "以下のGitの差分データを元に、開発者がどのような変更を行ったかを説明する「作業方法書」を作成してください。\n" .
                  "マークダウン形式で見やすく記述してください。\n\n" .
                  "## 差分データ\n" . $diffData;

        $response = Http::post($url, [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $prompt]
                    ]
                ]
            ]
        ]);

        if ($response->failed()) {
            throw new Exception("Gemini APIエラー: " . $response->body());
        }

        // レスポンスからテキスト部分を取り出す
        return $response->json('candidates.0.content.parts.0.text');
    }
}