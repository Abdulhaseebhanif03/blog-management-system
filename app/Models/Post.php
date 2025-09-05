<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'type',      // featured / nonfeatured
        'category',
        'is_approved',
        'user_id',
    ];

    // ✅ Author / User relation
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Likes
    public function likes()
    {
        return $this->hasMany(Like::class);
    }
}
