<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">All Approved Posts</h2>
    </x-slot>

    <div class="p-6 space-y-4">
        @foreach($posts as $post)
            <div class="border p-4 rounded shadow">
                <h3 class="font-bold text-lg">{{ $post->title }}</h3>
                <p class="text-gray-700 mt-1">{{ $post->content }}</p>
                <p class="text-sm text-gray-500">By: {{ $post->user->name }}</p>
                <p class="text-sm text-gray-500">Type: {{ ucfirst($post->type) }}</p>

                <!-- Approve Status / Button -->
                {{-- @role('admin')
                    <div class="mt-2">
                        @if($post->is_approved)
                            <span class="text-green-600 font-bold">✔ Approved</span>
                        @else
                            <form action="{{ route('posts.approve', $post) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">
                                    Approve
                                </button>
                            </form>
                        @endif
                    </div>
                @else
                    <!-- For other users: show approved/pending status -->
                    <div class="mt-2">
                        @if($post->is_approved)
                            <span class="text-green-600 font-bold">✔ Approved</span>
                        @else
                            <span class="text-red-600 font-bold">✖ Pending</span>
                        @endif
                    </div>
                @endrole --}}

                <!-- Like -->
                <form action="{{ route('posts.like', $post) }}" method="POST" class="inline mt-2">
                    @csrf
                    <button type="submit" class="text-blue-500 hover:underline">👍 Like ({{ $post->likes->count() }})</button>
                </form>

                <!-- Comments -->
                <div class="mt-2">
                    <form action="{{ route('posts.comment', $post) }}" method="POST">
                        @csrf
                        <input type="text" name="comment" placeholder="Add a comment..." class="border p-1 w-2/3">
                        <button type="submit" class="bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600" style="background-color: #000">Comment</button>
                    </form>

                    @foreach($post->comments as $comment)
                        <p class="text-gray-700 mt-1"><b>{{ $comment->user->name }}:</b> {{ $comment->comment }}</p>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
