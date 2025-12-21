<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Methodology; // 方法書モデル
use App\Models\Repository;  // リポジトリモデル
use App\Services\GithubAPIService;
use App\Services\AI\Gemini;
use Illuminate\Support\Facades\Auth;

class MethodologyController extends Controller
{
    protected $githubService;
    protected $gemini;

    // サービスを注入
    public function __construct(GithubAPIService $githubService, Gemini $gemini)
    {
        $this->githubService = $githubService;
        $this->gemini = $gemini;
    }

    /**
     * 方法書作成処理
     */
    public function store(Request $request)
    {
        // バリデーション
        $request->validate([
            'repository_id' => 'required|exists:repositories,id',
            'pr_number' => 'required|integer',
        ]);

        $user = Auth::user();
        $repo = Repository::findOrFail($request->repository_id);

        // 1. GitHubトークンの確認（要件：トークン必須）
        // ※Userモデルにgithub_tokenカラムがあると仮定
        if (!$user->github_token) {
            return redirect()->route('tokens.create')->with('error', 'GitHubトークンの登録が必要です。');
        }

        try {
            // 2. 方法書クラス（モデル）を新規作成
            $methodology = new Methodology();
            $methodology->repository_id = $repo->id;
            $methodology->created_at = now();
            $methodology->pr_number = $request->pr_number;
            $methodology->save(); // 一旦保存してID確定

            // 3. GitHubから差分データを取得
            $diffData = $this->githubService->fetchDiff(
                $repo->repository_url, 
                $request->pr_number, 
                $user->github_token
            );
            
            // 差分データを保存
            $methodology->diff_data = $diffData;
            $methodology->save();

            // 4. Geminiで方法書生成
            $generatedText = $this->gemini->generateMethodology($diffData);

            // 5. 生成結果を保存
            $methodology->generated_text = $generatedText;
            $methodology->save();

            // 6. 画面に表示（完了画面へ）
            return redirect()->route('methodologies.show', $methodology->id)
                             ->with('success', '方法書を作成しました！');

        } catch (\Exception $e) {
            return back()->with('error', 'エラーが発生しました: ' . $e->getMessage());
        }
    }
    
    /**
     * 作成結果表示画面
     */
    public function show($id)
    {
        $methodology = Methodology::findOrFail($id);
        return view('methodologies.show', compact('methodology'));
    }
}