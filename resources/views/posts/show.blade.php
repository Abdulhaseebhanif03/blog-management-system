<h2>{{ $post->title }}</h2>
<p>{{ $post->content }}</p>
<p>Category: {{ $post->category }} | Type: {{ ucfirst($post->type) }}</p>

<hr>
<h3>Likes: {{ $post->likes->count() }}</h3>

<form action="{{ route('posts.like', $post) }}" method="POST">
    @csrf
    <button type="submit">
        @if($post->likes->where('user_id', auth()->id())->count())
            Unlike
        @else
            Like
        @endif
    </button>
</form>

<hr>
<h3>Comments ({{ $post->comments->count() }})</h3>

<form action="{{ route('posts.comment', $post) }}" method="POST">
    @csrf
    <textarea name="comment" required></textarea>
    <button type="submit">Add Comment</button>
</form>

@foreach($post->comments as $comment)
    <p><strong>{{ $comment->user->name }}:</strong> {{ $comment->comment }}</p>
@endforeach
