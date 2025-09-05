<x-app-layout>
<x-slot name="header"><h2>Non-Featured Posts</h2></x-slot>

<div class="p-6">
    @foreach($posts as $post)
        <div class="border p-4 mb-4 rounded shadow">
            <h3 class="font-bold text-lg">{{ $post->title }}</h3>
            <p class="text-gray-700 mt-1">{{ $post->content }}</p>
            <p class="text-sm text-gray-500">By: {{ $post->user->name }}</p>
            <p class="text-sm text-gray-500">Type: {{ ucfirst($post->type) }}</p>

            <!-- Like Button -->
            <form action="{{ route('posts.like', $post) }}" method="POST" class="inline">
                @csrf
                <button type="submit" class="text-blue-500">
                    👍 Like ({{ $post->likes->count() }})
                </button>
            </form>

            <!-- Comments -->
            <div class="mt-2">
                <form action="{{ route('posts.comment', $post) }}" method="POST">
                    @csrf
                    <input type="text" name="comment" placeholder="Add a comment..." class="border p-1 w-2/3">
                    <button type="submit" class="bg-blue-500 text-white px-2 py-1 rounded">Comment</button>
                </form>

                @foreach($post->comments as $comment)
                    <p class="text-gray-700 mt-1"><b>{{ $comment->user->name }}:</b> {{ $comment->comment }}</p>
                @endforeach
            </div>
        </div>
    @endforeach
</div>
</x-app-layout>
