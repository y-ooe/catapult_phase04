<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Methodology extends Model
{
    use HasFactory;

    // 書き込みを許可する項目
    protected $fillable = [
        'repository_id',
        'pr_number',
        'pr_title',       
        'base_branch',   
        'compare_branch', 
        'diff_data',
        'generated_text',
        'status',
        'error_message',
    ];

    // キャスト
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // リポジトリとの関係（MethodologyはRepositoryに属する）
    public function repository()
    {
        return $this->belongsTo(Repository::class);
    }
}