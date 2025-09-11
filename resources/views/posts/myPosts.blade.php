<x-app-layout>
    <x-slot name="header">
        <h2>My Pending Post</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto p-6">
        @if(session('success'))
            <div class="bg-green-200 text-green-800 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden py-4 px-4">
            <table class="w-full border-collapse border text-center">
                <thead>
                    <tr class="bg-gray-200">
                        <th>Title</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($posts as $post)
                        <tr>
                            <td style="text-align: center">{{ $post->title }}</td>
                            <td style="text-align: center">{{ ucfirst($post->type) }}</td>

                            {{-- ✅ Status Column --}}
                            <td style="text-align: center">
                                @if($post->status === 'approved')
                                    <span class="text-green-600 font-bold">Approved by Admin</span>
                                @elseif($post->status === 'deleted')
                                    <span class="text-red-600 font-bold">Deleted by Admin</span>
                                @else
                                    <span class="text-yellow-600 font-bold">⏳ Pending</span>
                                @endif
                            </td>

                            {{-- ✅ Actions --}}
                            <td class="space-x-2" style="text-align: center">
                                <a href="{{ route('posts.edit', $post) }}" 
                                   class="bg-blue-500 text-white px-6 py-2 rounded" 
                                   style="background: #000">Edit</a>

                                <form action="{{ route('posts.destroy', $post) }}" 
                                      method="POST" 
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="bg-red-500 text-white px-4 py-1.5 rounded mt-1" 
                                            style="background: #000"
                                            onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
