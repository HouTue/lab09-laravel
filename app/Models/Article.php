<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // các trường có thể gán hàng loạt
    protected $fillable = [
        'user_id',
        'title',
        'body',
        'image_path',
        'tags',
    ];

    // quan hệ tới user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
