<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pending Posts
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">

                @if(session('success'))
                    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
                        {{ session('success') }}
                    </div>
                @endif

                @forelse($posts as $post)
                    <div class="border-b border-gray-300 mb-4 pb-4">
                        <h3 class="text-lg font-bold">{{ $post->title }}</h3>
                        <p class="text-gray-600 mb-2">By: {{ $post->user->name ?? 'Unknown' }}</p>
                        <p class="mb-3">{{ $post->content }}</p>

                        <form action="{{ route('admin.posts.approve', $post->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-green-600 text-white px-3 py-1 rounded hover:bg-green-700">
                                Approve
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-gray-600">No pending posts found.</p>
                @endforelse

            </div>
        </div>
    </div>
</x-app-layout>
