<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    // ================= Admin Functions =================
   public function index(Request $request)
{
    $filter = $request->get('filter', 'all'); // default all

    if ($filter === 'approved') {
        $posts = Post::where('status', 'approved')->with('user')->latest()->get();
    } elseif ($filter === 'deleted') {
        $posts = Post::where('status', 'deleted')->with('user')->latest()->get();
    } else {
        $posts = Post::with('user')->latest()->get();
    }

    return view('posts.index', compact('posts', 'filter'));
}

    public function pending()
    {
        $posts = Post::with('user')->pending()->latest()->get();
        return view('posts.pending', compact('posts'));
    }

    public function approve(Post $post)
    {
        $post->update(['status' => 'approved']);
        return back()->with('success', 'Post approved successfully!');
    }

    public function softDelete(Post $post)
    {
        $post->update(['status' => 'deleted']);
        return back()->with('success', 'Post deleted successfully!');
    }

    // ================= Author Functions =================
    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'content'=>'required|string',
            'type'=>'nullable|in:featured,nonfeatured',
            'category'=>'required|string',
        ]);

        Post::create([
            'title' => $request->title,
            'content' => $request->input('content'),
            'type' => $request->type ?? 'nonfeatured',
            'category' => $request->category,
            'status' => 'pending',   // ✅ Default pending
            'user_id'=>Auth::id(),
        ]);

        return redirect()->route('author.posts')->with('success','Post submitted for admin approval.');
    }

    public function myPosts()
    {
        $posts = Post::where('user_id', Auth::id())->latest()->get();
        return view('posts.myPosts', compact('posts'));
    }

    public function edit(Post $post)
    {
        if($post->user_id !== Auth::id()) abort(403);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post)
    {
        if($post->user_id !== Auth::id()) abort(403);
        $request->validate([
            'title'=>'required|string|max:255',
            'content'=>'required|string',
            'featured'=>'nullable|boolean',
        ]);

        $post->update([
            'title'=>$request->title,
            'content'=>$request->input('content'),
            'type'=>$request->featured ? 'featured' : 'nonfeatured',
            'status'=>'pending', // ✅ update hone par fir se pending
        ]);

        return redirect()->route('author.posts')->with('success','Post updated & pending admin approval.');
    }

    public function destroy(Post $post)
    {
        if($post->user_id !== Auth::id()) abort(403);
        $post->delete();
        return back()->with('success','Post deleted permanently.');
    }

    // ================= Public / User Functions =================
    public function featured()
    {
        $posts = Post::where('type','featured')->approved()->latest()->get();
        return view('posts.featured', compact('posts'));
    }

    public function nonFeatured()
    {
        $posts = Post::where('type','nonfeatured')->approved()->latest()->get();
        return view('posts.nonfeatured', compact('posts'));
    }

    public function allPosts()
    {
        $posts = Post::approved()->latest()->get();
        return view('posts.all', compact('posts'));
    }

    // ================= Comments & Likes =================
    public function comment(Request $request, Post $post)
    {
        $request->validate(['comment'=>'required|string|max:1000']);
        $post->comments()->create([
            'user_id'=>Auth::id(),
            'comment'=>$request->comment
        ]);
        return back()->with('success','Comment added!');
    }

    public function like(Post $post)
    {
        $like = $post->likes()->where('user_id', Auth::id())->first();
        if($like){
            $like->delete();
            return back()->with('success','Like removed!');
        }
        $post->likes()->create(['user_id'=>Auth::id()]);
        return back()->with('success','Post liked!');
    }
}
