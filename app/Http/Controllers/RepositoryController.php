<?php

namespace App\Http\Controllers;

use App\Models\Repository;
use Illuminate\Http\Request;

class RepositoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //データベースから登録されたリポジトリを取得
        $repositories = Repository::orderBy('created_at', 'desc')->get();

        return view('repositories.dashboard', compact('repositories'));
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
        return redirect()->route('repositories.show', $repository);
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Repository $repository)
    {
        //
    }
}
