<x-app-layout>
    <x-slot name="header">
        <h2>Edit Post</h2>
    </x-slot>

    <div class="p-6">
        @if(session('success'))
            <div class="p-3 bg-green-100 text-green-700 rounded mb-4">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="p-3 bg-red-100 text-red-700 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('posts.update', $post) }}">
            @csrf
            @method('PUT')
            <div>
                <label>Title</label>
                <input type="text" name="title" class="border w-full p-2" value="{{ old('title', $post->title) }}">
            </div>
            <div class="mt-3">
                <label>Content</label>
                <textarea name="content" class="border w-full p-2">{{ old('content', $post->content) }}</textarea>
            </div>
            <div class="mt-3">
                <label><input type="checkbox" name="featured" value="1" {{ old('featured', $post->type=='featured' ? 1 : 0) ? 'checked' : '' }}> Featured Post?</label>
            </div>
            <button type="submit" class="mt-3 bg-blue-500 text-white px-4 py-2 rounded" style="background: fixed #000">Update</button>
        </form>
    </div>
</x-app-layout>
