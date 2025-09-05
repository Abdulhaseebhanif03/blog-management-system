<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Welcome, {{ Auth::user()->name }} 🎉</h3>

                {{-- Admin Menu --}}
                @role('admin')
                    <div class="mb-6">
                        <h4 class="text-md font-semibold mb-2">🛠️ Admin Panel</h4>
                        <ul class="list-disc ml-5 space-y-2">
                            <li><a href="{{ route('admin.users.index') }}" class="text-blue-600">Manage Users</a></li>
                            <li><a href="{{ route('posts.pending') }}" class="text-blue-600">Approve Pending Posts</a></li>
                            <li><a href="{{ route('posts.index') }}" class="text-blue-600">View All Posts</a></li>
                        </ul>
                    </div>
                @endrole

                {{-- Author Menu --}}
                @role('author')
                    <div class="mb-6">
                        <h4 class="text-md font-semibold mb-2">✍️ Author Panel</h4>
                        <ul class="list-disc ml-5 space-y-2">
                            <li><a href="{{ route('posts.create') }}" class="text-green-600">Create New Post</a></li>
                            <li><a href="{{ route('posts.featured') }}" class="text-green-600">View Featured Posts</a></li>
                        </ul>
                    </div>
                @endrole

                {{-- Normal User Menu --}}
                @role('user')
                    <div class="mb-6">
                        <h4 class="text-md font-semibold mb-2">👤 User Panel</h4>
                        <ul class="list-disc ml-5 space-y-2">
                            <li><a href="{{ route('posts.featured') }}" class="text-purple-600">Browse Featured Posts</a></li>
                        </ul>
                    </div>
                @endrole

                <p class="mt-4 text-gray-700">You're logged in! ✅</p>
            </div>
        </div>
    </div>
</x-app-layout>
