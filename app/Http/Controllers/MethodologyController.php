<?php

namespace App\Http\Controllers;

use App\Jobs\GenerateManualJob;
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
    public function __construct(GithubAPIService $githubService)
    {
        $this->githubService = $githubService;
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
     * 方法書作成処理（SQS非同期実装）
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
            // 1. GitHubからPR詳細情報を取得
            $prDetails = $this->githubService->fetchPullRequestDetails(
                $repo->url,
                $request->pr_number,
                $user->github_token
            );

            // 2. 方法書クラス（モデル）を新規作成（ステータス: pending）
            $methodology = new Methodology();
            $methodology->repository_id = $repo->id;
            $methodology->created_at = now();
            $methodology->pr_number = $request->pr_number;
            $methodology->pr_title = $prDetails['title'] ?? null;
            $methodology->base_branch = $prDetails['base']['ref'] ?? null;
            $methodology->compare_branch = $prDetails['head']['ref'] ?? null;
            $methodology->status = 'pending'; // 初期ステータスを設定
            $methodology->save(); // 一旦保存してID確定

            // 3. GitHubから差分データを取得
            $diffData = $this->githubService->fetchDiff(
                $repo->url, 
                $request->pr_number, 
                $user->github_token
            );
            
            // 差分データを保存
            $methodology->diff_data = $diffData;
            $methodology->save();

            // 4. SQS非同期ジョブをディスパッチ（Geminiでの方法書生成処理）
            GenerateManualJob::dispatch($methodology->id);

            // AJAX リクエストの場合は JSON を返す
            if ($request->expectsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => true,
                    'methodology_id' => $methodology->id,
                    'message' => '方法書を生成中です...',
                ], 200);
            }

            // 4. 画面に表示（処理中画面へ）
            return redirect()->route('methodologies.show', $methodology->id)
                             ->with('success', '方法書を生成中です。少しお待ちください...');

        } catch (\Exception $e) {
            if ($request->expectsJson() || $request->header('X-Requested-With') === 'XMLHttpRequest') {
                return response()->json([
                    'success' => false,
                    'message' => 'エラーが発生しました: ' . $e->getMessage(),
                ], 500);
            }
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
        $reports = Methodology::whereHas('repository', function ($query) use ($user) {
            $query->where('user_id', $user->id);
        })
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('reports.index', compact('reports'));
    }

    /**
     * API: 方法書のステータスを確認
     */
    public function apiStatus($id)
    {
        $methodology = Methodology::findOrFail($id);

        // 認可チェック
        $user = Auth::user();
        if ($methodology->repository->user_id !== $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 403);
        }

        return response()->json([
            'id' => $methodology->id,
            'status' => $methodology->status,
            'generated_text' => $methodology->generated_text,
            'error_message' => $methodology->error_message,
        ]);
    }
}