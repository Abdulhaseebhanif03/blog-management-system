<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        $roles = \Spatie\Permission\Models\Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

public function approve(User $user)
{
    $user->update(['is_approved' => true]);
    return back()->with('success', 'User approved successfully!');
}

    public function reject(User $user)
{
    $user->update(['is_approved' => false]);

    return back()->with('error', 'User has been rejected/blocked.');
}


    public function assignRole(Request $request, User $user)
    {
        $user->syncRoles([$request->role]);
        return back()->with('success', 'Role assigned successfully!');
    }
}
