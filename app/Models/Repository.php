<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Repository extends Model
{
    /** @use HasFactory<\Database\Factories\RepositoryFactory> */
    use HasFactory,SoftDeletes;
    protected $fillable = ['user_id','name', 'url'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
