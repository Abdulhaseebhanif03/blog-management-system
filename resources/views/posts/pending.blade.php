<x-app-layout>
    {{-- Page Header --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pending Posts
        </h2>
    </x-slot>

    {{-- Page Content --}}
    <div class="max-w-7xl mx-auto p-6">
        @if(session('success'))
            <div class="bg-green-200 text-green-800 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden">
            <table class="w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2 text-left">Title</th>
                        <th class="border px-4 py-2 text-left">Author</th>
                        <th class="border px-4 py-2 text-left">Category</th>
                        <th class="border px-4 py-2 text-left">Status</th>
                        <th class="border px-4 py-2 text-left">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                        <tr class="border-b">
                            <td class="border px-4 py-2">{{ $post->title }}</td>
                            <td class="border px-4 py-2">{{ $post->user->name }}</td>
                            <td class="border px-4 py-2">{{ $post->category }}</td>
                            <td class="border px-4 py-2 text-yellow-600 font-bold">⏳ Pending</td>
                            <td class="border px-4 py-2 d-flex gap-2" style="display: flex; gap: 10px;">
                                {{-- Approve button --}}    
                                <form action="{{ route('posts.approve', $post) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                        class="bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded transition " style="background: fixed #000">
                                        ✔ Approve
                                    </button>
                                </form>

                                {{-- Delete button --}}
                                @if($post->status !== 'deleted')
                                    <form action="{{ route('posts.softDelete', $post) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded" style="background: fixed #000">
                                           ✖ Delete
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-500 px-4">
                                No pending posts 🎉
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
