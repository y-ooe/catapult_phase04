<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Methodology;
use App\Models\Repository;
use App\Models\Report;
use App\Services\GithubAPIService;
use App\Services\AI\AIEngine;
use Illuminate\Support\Facades\Auth;

class MethodologyController extends Controller
{
    protected $githubService;
    protected $aiEngine;

    // サービスを注入
    public function __construct(GithubAPIService $githubService, AIEngine $aiEngine)
    {
        $this->githubService = $githubService;
        $this->aiEngine = $aiEngine;
    }

    /**
     * PR選択画面（方法書作成の準備）
     */
    public function create($repository_id)
    {
        $user = Auth::user();
        $repo = Repository::findOrFail($repository_id);

        if ($repo->user_id !== $user->id) abort(403);
        // GitHubトークンの確認
        // トークンがない場合はプロフィール編集画面（トークン登録場所）へ飛ばす想定
        if (!$user->github_token) {
             return redirect()->route('profile.show')->with('error', '先にGitHubトークンを登録してください。');
        }

        // PR一覧をGitHubから取得
        // ※DBのカラム名は 'url' なので $repo->url を使用
        $pullRequests = $this->githubService->fetchOpenPullRequests(
            $repo->url, 
            $user->github_token
        );

        return view('methodologies.create', compact('repo', 'pullRequests'));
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

        if ($repo->user_id !== $user->id) abort(403);

        if (!$user->github_token) {
            return redirect()->route('profile.show')->with('error', 'GitHubトークンの登録が必要です。');
        }

        try {
            // 1. 方法書クラス（モデル）を新規作成
            $methodology = new Methodology();
            $methodology->repository_id = $repo->id;
            $methodology->created_at = now();
            $methodology->pr_number = $request->pr_number;
            $methodology->save(); // 一旦保存してID確定

            // 2. GitHubから差分データを取得
            $diffData = $this->githubService->fetchDiff(
                $repo->url, 
                $request->pr_number, 
                $user->github_token
            );
            
            // 差分データを保存
            $methodology->diff_data = $diffData;
            $methodology->save();

            // 3. Geminiで方法書生成
            $generatedText = $this->aiEngine->generateMethodology($diffData);

            // 4. 生成結果を保存
            $methodology->generated_text = $generatedText;
            $methodology->save();

            // 5. 生成結果を保存（報告書としてDBにも保存）
            $methodology->generated_text = $generatedText;
            $methodology->save();

            Report::create([
                'user_id' => $user->id,
                'methodology_id' => $methodology->id,
                'content' => $generatedText,
            ]);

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
        
        // ▼▼▼ 修正箇所: ここで $user を定義します ▼▼▼
        $user = Auth::user();

        // 所有者チェック
        if ($methodology->repository->user_id !== $user->id) abort(403);
        
        // 画面表示のたびにGitHub APIから最新情報を取得
        $prInfo = null;
        if ($user->github_token) {
            try {
                $prInfo = $this->githubService->fetchPullRequestDetails(
                    $methodology->repository->url,
                    $methodology->pr_number,
                    $user->github_token
                );
            } catch (\Exception $e) {
                // 取得失敗時（PR削除済みなど）はエラーにせず、情報なしとして表示する
                // 必要ならログ出力: \Log::error($e->getMessage());
            }
        }

        return view('methodologies.show', compact('methodology', 'prInfo'));
    }

    /**
     * 作成済み報告書一覧（ログインユーザー）
     */
    public function reportsIndex()
    {
        $user = Auth::user();
        $reports = Report::where('user_id', $user->id)
            ->with('methodology')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('reports.index', compact('reports'));
    }
}