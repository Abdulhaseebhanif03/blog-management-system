<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            All Posts (Admin)
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <p class="text-green-600 mb-4">{{ session('success') }}</p>
                @endif

                <table class="w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border px-4 py-2">Title</th>
                            <th class="border px-4 py-2">Author</th>
                            <th class="border px-4 py-2">Type</th>
                            <th class="border px-4 py-2">Approved</th>
                            <th class="border px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                        <tr class="border-b">
                            <td class="border px-4 py-2">{{ $post->title }}</td>
                            <td class="border px-4 py-2">{{ $post->user->name }}</td>
                            <td class="border px-4 py-2">{{ $post->featured ? 'Featured' : 'Non-Featured' }}</td>
                            <td class="border px-4 py-2">{{ $post->approved ? '✅' : '❌' }}</td>
                            <td class="border px-4 py-2 space-x-2">

                                {{-- Approve button --}}
                                @if(!$post->approved)
                                    <form action="{{ route('posts.approve', $post) }}" method="POST" style="display:inline;">
                                        @csrf
                                        <button type="submit" style="background:black" class="bg-green-500 text-white px-2 py-1 rounded">Approve</button>
                                    </form>
                                @endif

                                {{-- Edit button --}}
                                <a href="{{ route('posts.edit', $post) }}" style="background:black" class="bg-blue-500 text-white px-2 py-1 rounded">Edit</a>

                                {{-- Delete button --}}
                                <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-black px-2 py-1 rounded"
                                        onclick="return confirm('Are you sure you want to delete this post?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

            </div>
        </div>
    </div>
</x-app-layout>
