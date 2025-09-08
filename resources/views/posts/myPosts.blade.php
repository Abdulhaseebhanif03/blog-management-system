<x-app-layout>
<x-slot name="header"><h2>My Posts</h2></x-slot>

<div class="p-6">
    @if(session('success'))
        <div class="p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    <table class="w-full border-collapse border">
        <thead>
            <tr class="bg-gray-200">
                <th>Title</th>
                <th>Type</th>
                <th>Approved</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr class="border-b">
                <td>{{ $post->title }}</td>
                <td>{{ ucfirst($post->type) }}</td>
                <td>{{ $post->is_approved ? '✅' : '❌' }}</td>
                <td class="space-x-2">
                    <a href="{{ route('posts.edit', $post) }}" class="bg-blue-500 text-white px-2 py-1 rounded" style="background: #000">Edit</a>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded"
                            onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</x-app-layout>
