<x-app-layout>
    <x-slot name="header"><h2>Create New Post</h2></x-slot>

    <div class="p-6">
        @if(session('success'))
            <div class="p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('posts.store') }}">
            @csrf
            <div>
                <label>Title</label>
                <input type="text" name="title" class="border w-full p-2">
            </div>

            <div class="mt-3">
                <label>Content</label>
                <textarea name="content" class="border w-full p-2"></textarea>
            </div>

            <div class="mt-3">
                <label>Category</label>
                <input type="text" name="category" class="border w-full p-2">
            </div>

            <div class="mt-3">
                <label><input type="checkbox" name="type" value="featured"> Featured Post?</label>
            </div>

            <button type="submit" class="mt-3 bg-blue-500 text-white px-4 py-2 rounded" style="background: black">
                Submit
            </button>
        </form>
    </div>
</x-app-layout>
