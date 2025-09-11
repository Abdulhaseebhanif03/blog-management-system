<x-app-layout>
    <x-slot name="header">
        <div class="container mx-auto py-6">
            <h1 class="text-2xl font-bold mb-4">Manage Posts</h1>

            {{-- Success message --}}
            @if(session('success'))
                <div class="bg-green-200 text-green-800 p-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Filter Tabs --}}
            <div class="flex  gap-3 space-x-4 mb-6 ">
                <a href="{{ route('posts.index', ['filter' => 'all']) }}"
                   class="px-4 py-2 rounded {{ $filter === 'all' ? : 'bg-gray-200' }}" style="background: fixed #000; color:  #fff ; padding: 7px 40px;">
                    All
                </a>
                <a href="{{ route('posts.index', ['filter' => 'approved']) }}"
                   class="px-4 py-2 rounded {{ $filter === 'approved' ?  : 'bg-gray-200' }}" style="background: fixed #000; color: #fff; padding: 7px 40px;">
                    Approved
                </a>
                <a href="{{ route('posts.index', ['filter' => 'deleted']) }}"
                   class="px-4 py-2 rounded {{ $filter === 'deleted' ?  : 'bg-gray-200' }}" style="background: fixed #000; color: #fff; padding: 7px 40px; ">
                    Deleted
                </a>
            </div>

            {{-- Posts Table --}}
            <table class="w-full border">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border px-4 py-2">Title</th>
                        <th class="border px-4 py-2">Author</th>
                        <th class="border px-4 py-2">Category</th>
                        <th class="border px-4 py-2">Status</th>
                        
                    </tr>
                </thead>
                <tbody>
                    @forelse($posts as $post)
                        <tr>
                            <td class="border px-4 py-2">{{ $post->title }}</td>
                            <td class="border px-4 py-2">{{ $post->user->name }}</td>
                            <td class="border px-4 py-2">{{ $post->category }}</td>
                            <td class="border px-4 py-2">
                                @if($post->status === 'approved')
                                    <span class="text-green-600 font-bold">✔ Approved</span>
                                @elseif($post->status === 'deleted')
                                    <span class="text-red-600 font-bold">✖ Deleted</span>
                                @else
                                    <span class="text-yellow-600 font-bold">⏳ Pending</span>
                                @endif
                            </td>
    
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 px-4">No posts found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-slot>
</x-app-layout>
