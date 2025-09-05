<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class LikeController extends Controller
{
    public function toggle($postId)
    {
        $like = Like::where('user_id', Auth::id())
                    ->where('post_id', $postId)
                    ->first();

        if ($like) {
            $like->delete(); // unlike
        } else {
            Like::create([
                'user_id' => Auth::id(),
                'post_id' => $postId,
            ]);
        }

        return back();
    }
}

