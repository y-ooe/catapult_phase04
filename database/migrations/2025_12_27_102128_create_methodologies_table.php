<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('methodologies', function (Blueprint $table) {
            $table->id();
            
            // どのリポジトリの方法書か？（リポジトリが消えたら道連れで消す設定）
            $table->foreignId('repository_id')->constrained('repositories')->onDelete('cascade');
            
            // PR番号
            $table->integer('pr_number');
            
            // PR情報
            $table->string('pr_title')->nullable();       // PRのタイトル（コメント）
            $table->string('base_branch')->nullable();    // マージ先ブランチ
            $table->string('compare_branch')->nullable(); // 作業ブランチ

            // Gitの差分データ（文字数が多くなるので longText）
            $table->longText('diff_data')->nullable();
            
            // AIが生成した方法書（文字数が多くなるので longText）
            $table->longText('generated_text')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('methodologies');
    }
};