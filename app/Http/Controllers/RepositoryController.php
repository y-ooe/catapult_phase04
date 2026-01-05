<?php

namespace App\Http\Controllers;

use App\Models\Repository;
use Illuminate\Http\Request;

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

        $repositories = Repository::orderBy($sort, $direction)
                        ->orderBy('created_at', 'desc') 
                        ->get();

        return view('repositories.dashboard', compact('repositories', 'sort', 'direction'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 入力値のバリデーション
        $validated = $request->validate([
            'url' => 'required|url',
            'name' => 'nullable|string|max:255',
        ]);

        // データの保存
        $repository = Repository::create($validated);

        // 作成されたリポジトリの詳細画面へリダイレクト
        return redirect()->route('repositories.show', $repository)
            ->with('created_repo_name', $repository->name ?? 'リポジトリ');
    }

    /**
     * Display the specified resource.
     */
    public function show(Repository $repository)
    {
        return view('repositories.show', compact('repository'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Repository $repository)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Repository $repository)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // データの更新
        $repository->update($validated);

        // 詳細画面へリダイレクト
        return redirect()->route('repositories.show', $repository);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Repository $repository)
    {
        // 削除対象の名前とIDを一時保存（通知用）
        $name = $repository->name;
        $id = $repository->id;

        // 論理削除実行
        $repository->delete();

        // ダッシュボードへリダイレクトし、フラッシュデータ（一時的なセッション）を渡す
        return redirect()->route('repositories.dashboard')
            ->with('deleted_repo_name', $name)
            ->with('deleted_repo_id', $id);
    }

    //論理削除されたリポジトリを復元する
    public function restore($id)
    {
        // ゴミ箱（withTrashed）も含めて検索し、復元
        $repository = Repository::withTrashed()->findOrFail($id);
        $repository->restore();

        return redirect()->route('repositories.dashboard');
    }
}
