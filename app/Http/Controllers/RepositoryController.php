<?php

namespace App\Http\Controllers;

use App\Models\Repository;
use Illuminate\Http\Request;
use App\Services\GithubAPIService; 
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class RepositoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        /// ソートの基準を取得（デフォルトは登録日時の降順）
        $sort = $request->input('sort', 'created_at');
        $direction = $request->input('direction', 'desc');

        // 許可するソートカラムを制限（セキュリティ対策）
        $validSorts = ['name', 'created_at'];
        $validDirections = ['asc', 'desc'];

        if (!in_array($sort, $validSorts)) {
            $sort = 'created_at';
        }

        if (!in_array($direction, $validDirections)) {
            $direction = 'desc';
        }

        $repositories = Repository::where('user_id', Auth::id())
                        ->orderBy($sort, $direction)
                        ->orderBy('created_at', 'desc') 
                        ->get();

        return view('repositories.dashboard', compact('repositories', 'sort', 'direction'));
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'url' => 'required|url',
            'name' => 'nullable|string|max:255',
        ]);

        $validated['user_id'] = Auth::id();
        $repository = Repository::create($validated);

        return redirect()->route('repositories.show', $repository)
            ->with('created_repo_name', $repository->name ?? 'リポジトリ');
    }

    public function show(Repository $repository)
    {
        if ($repository->user_id !== Auth::id()) {
            abort(403);
        }

        $pullRequests = [];
        
        try {
        
            $githubService = new GithubAPIService();
            $user = Auth::user();
            $token = $user->github_token ?? env('GITHUB_TOKEN', '');

            $pullRequests = $githubService->fetchOpenPullRequests($repository->url, $token);
            // ▲▲▲ 修正ここまで ▲▲▲

        } catch (\Exception $e) {
            
            Log::error("GitHub API Error: " . $e->getMessage());
        }

        return view('repositories.show', compact('repository', 'pullRequests'));
    }

    public function edit(Repository $repository)
    {
        //
    }

    public function update(Request $request, Repository $repository)
    {
        if ($repository->user_id !== Auth::id()) abort(403);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $repository->update($validated);

        return redirect()->route('repositories.show', $repository);
    }

    public function destroy(Repository $repository)
    {
        if ($repository->user_id !== Auth::id()) abort(403);
        $name = $repository->name;
        $id = $repository->id;

        $repository->delete();

        return redirect()->route('repositories.dashboard')
            ->with('deleted_repo_name', $name)
            ->with('deleted_repo_id', $id);
    }

    public function restore($id)
    {
        $repository = Repository::withTrashed()->findOrFail($id);
        $repository->restore();

        return redirect()->route('repositories.dashboard');
    }
}