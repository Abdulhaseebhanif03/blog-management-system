<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage Users
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- ✅ Success Message --}}
            @if(session('success'))
                <div class="bg-green-200 text-green-800 p-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <table class="table-auto w-full border">
                    <thead>
                        <tr style="text-align: center">
                            <th class="px-4 py-2 border">Name</th>
                            <th class="px-4 py-2 border">Email</th>
                            <th class="px-4 py-2 border">Roles</th>
                            <th class="px-4 py-2 border">Approval</th>
                            <th class="px-4 py-2 border">Assign Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                            <tr style="text-align: center">
                                <td class="border px-4 py-2">{{ $user->name }}</td>
                                <td class="border px-4 py-2">{{ $user->email }}</td>
                                <td class="border px-4 py-2">
                                    {{ implode(', ', $user->getRoleNames()->toArray()) }}
                                </td>

                                {{-- ✅ Approval Status + Buttons --}}
                                {{-- ✅ Approval Status + Buttons --}}
                                    <td class="border px-4 py-2">
                                        @if($user->hasRole('admin'))
                                            <span class="text-blue-600 font-bold">Admin</span>
                                        @else
                                            @if($user->is_approved == 1)
                                                <span class="text-green-600 font-bold">✔ Approved by Admin</span>
                                            @elseif($user->is_approved == 2)
                                                <span class="text-red-600 font-bold">✖ Disapproved by Admin</span>
                                            @elseif($user->is_approved == 0)
                                                {{-- Pending case → Buttons show karo --}}
                                                <div class="flex gap-2">
                                                    <form action="{{ route('admin.users.approve', $user) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" 
                                                                class="text-white px-2 py-1 rounded " style="margin-right: 5px; background: fixed #000 ">
                                                            Approve
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('admin.users.disapprove', $user) }}" method="POST">
                                                        @csrf
                                                        <button type="submit" 
                                                                class="text-white px-2 py-1 rounded" style="background: fixed #000">
                                                            Disapprove
                                                        </button>
                                                    </form>
                                                </div>
                                            @endif
                                        @endif
                                    </td>


                                {{-- ✅ Assign Role Form --}}
                                {{-- ✅ Assign Role Form --}}
                            <td class="border px-4 py-2" style="text-align: center;">
                                @if(!$user->hasRole('admin'))
                                    <form action="{{ route('admin.users.assignRole', $user) }}" method="POST" style="text-align: center; display: flex;justify-content: center;gap: 10px;" >
                                        @csrf
                                        <select name="role" class="border rounded px-2 py-1 role-assign" style="padding: 5px 30px;">
                                            @foreach($roles as $role)
                                                <option value="{{ $role->name }}" 
                                                    {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                                    {{ ucfirst($role->name) }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" 
                                                class="bg-black text-white px-2 py-1 rounded role-assign"
                                                style="background-color: black; color: white; padding: 5px 30px;">
                                            Assign
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-500" >Not Editable</span>
                                @endif
                            </td>

                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
