<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    // Remove constructor completely or keep only auth middleware for authors if you want
    // public function __construct() {
    //     $this->middleware('auth')->except(['nonFeatured','featured']);
    // }

    // ================= Admin Functions =================
    public function index() {
        $posts = Post::with('user')->latest()->get();
        return view('posts.index', compact('posts'));
    }

    public function pending() {
        $posts = Post::where('is_approved', false)->latest()->get();
        return view('posts.pending', compact('posts'));
    }

    public function approve(Post $post) {
        $post->update(['is_approved' => true]);
        return back()->with('success', 'Post approved successfully!');
    }

    // ================= Author Functions =================
    public function create() { return view('posts.create'); }

    public function store(Request $request) {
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
            'is_approved'=>false,
            'user_id'=>Auth::id(),
        ]);

        return redirect()->route('author.posts')->with('success','Post submitted for admin approval.');
    }

    public function myPosts() {
        $posts = Post::where('user_id', Auth::id())->latest()->get();
        return view('posts.myPosts', compact('posts'));
    }

    public function edit(Post $post) {
        if($post->user_id !== Auth::id()) abort(403);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, Post $post) {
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
            'is_approved'=>false,
        ]);
        return redirect()->route('author.posts')->with('success','Post updated & pending admin approval.');
    }

    public function destroy(Post $post) {
        if($post->user_id !== Auth::id()) abort(403);
        $post->delete();
        return back()->with('success','Post deleted successfully.');
    }

    // ================= Public / User Functions =================
    public function featured() {
        $posts = Post::where('type','featured')->where('is_approved',true)->latest()->get();
        return view('posts.featured', compact('posts'));
    }

    public function nonFeatured() {
        $posts = Post::where('type','nonfeatured')->where('is_approved',true)->latest()->get();
        return view('posts.nonfeatured', compact('posts'));
    }

    public function allPosts() {
        $posts = Post::where('is_approved',true)->get();
        return view('posts.all', compact('posts'));
    }

    // ================= Comments & Likes =================
    public function comment(Request $request, Post $post) {
        $request->validate(['comment'=>'required|string|max:1000']);
        $post->comments()->create([
            'user_id'=>Auth::id(),
            'comment'=>$request->comment
        ]);
        return back()->with('success','Comment added!');
    }

    public function like(Post $post) {
        $like = $post->likes()->where('user_id', Auth::id())->first();
        if($like){
            $like->delete();
            return back()->with('success','Like removed!');
        }
        $post->likes()->create(['user_id'=>Auth::id()]);
        return back()->with('success','Post liked!');
    }
}
