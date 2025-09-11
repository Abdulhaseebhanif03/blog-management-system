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
        'status',    // pending / approved / deleted
        'user_id',
    ];

    // ✅ Author / User relation
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // ✅ Comments relation
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // ✅ Likes relation
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    // ✅ Query scopes for filters
   public function scopeApproved($query)
{
    return $query->where('status', 'approved');
}

public function scopePending($query)
{
    return $query->where('status', 'pending');
}

public function scopeDeleted($query)
{
    return $query->where('status', 'deleted');
}

}

