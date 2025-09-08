<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage Users
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <table class="table-auto w-full border">
                    <thead>
                        <tr>
                            <th class="px-4 py-2 border">Name</th>
                            <th class="px-4 py-2 border">Email</th>
                            <th class="px-4 py-2 border">Roles</th>
                            <th class="px-4 py-2 border">Approval</th>
                            <th class="px-4 py-2 border">Assign Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td class="border px-4 py-2">{{ $user->name }}</td>
                                <td class="border px-4 py-2">{{ $user->email }}</td>
                                <td class="border px-4 py-2">
                                    {{ implode(', ', $user->getRoleNames()->toArray()) }}
                                </td>

                                {{-- ✅ Approval Status + Buttons --}}
                                <td class="border px-4 py-2">
                                    @if($user->is_approved === 1)
                                        <span class="text-green-600 font-bold">✔ Approved</span>
                                    @elseif($user->is_approved === 0)
                                        <span class="text-red-600 font-bold">✖ Disapproved</span>
                                    @else
                                        {{-- Pending → Show Approve/Disapprove buttons --}}
                                        <div class="flex gap-2">
                                            <form action="{{ route('admin.users.approve', $user) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="bg-green-500 text-white px-2 py-1 rounded" style="background-color: black; color: white; padding: 0.5rem 1rem; border-radius: 0.25rem; ">
                                                    Approve
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.users.disapprove', $user) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded" style="background-color: black; color: white; padding: 0.5rem 1rem; border-radius: 0.25rem; ">
                                                    Disapprove
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </td>

                                {{-- ✅ Assign Role Form --}}
                                <td class="border px-4 py-2">
                                    <form action="{{ route('admin.users.assignRole', $user) }}" method="POST">
                                        @csrf
                                        <select name="role" class="border rounded px-2 py-1">
                                            @foreach($roles as $role)
                                                <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="bg-black text-white px-2 py-1 rounded" style="background-color: black; color: white; padding: 0.5rem 1rem; border-radius: 0.25rem; ">
                                            Assign
                                        </button>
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
