<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;
use Exception;

class Gemini implements AIEngine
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

        // プロンプト（AIへの命令文）の作成
        $prompt = <<<EOT
        あなたは、開発チームとビジネスサイドの橋渡しをする優秀なプロダクトマネージャーです。
        以下のGitの差分データを読み解き、エンジニアではない関係者（企画、営業、クライアント等）に向けて、
       「何がどう変わったのか」を分かりやすい自然言語で説明するドキュメントを作成してください。

       【制約事項】
        ・専門用語やコードの変数は極力使わず、機能や画面の挙動として説明すること。
        ・「コードが修正されました」のような抽象的な表現は避け、具体的に書くこと。
        ・マークダウン形式で出力すること。

       【出力フォーマット】
        # 作業方法書

        ## 1. どこがどう変わったのか
       （変更の目的と、ユーザーから見た具体的な変化を簡潔に説明してください）

       ## 2. 影響範囲
       （この変更によって影響を受ける画面、機能、またはユーザー層を挙げてください）

       ## 3. デバッグ・確認手順
        各機能ごとに、「必要なアクション（操作）」と「期待する結果（挙動）」を対にして確認できるように、
        以下の表形式を使って記述してください。

      ### 【機能名】
      | アクション | 期待する結果 |
      | :--- | :--- |
      | （例：〇〇画面を開いて保存ボタンを押す） | （例：「保存しました」と表示され、一覧に戻る） |
      | ... | ... |


     ---
     【分析対象の差分データ】（※ここは出力しないでください）
      {$diffData}
      EOT;

        // ▼▼▼ 修正: timeout(120) を追加して待機時間を2分に延長 ▼▼▼
        $response = Http::timeout(120)->post($url, [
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