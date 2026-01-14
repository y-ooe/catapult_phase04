<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Models\User;
use App\Models\Methodology;

class Report extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id',
        'methodology_id',
        'content',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function methodology()
    {
        return $this->belongsTo(Methodology::class);
    }
}
