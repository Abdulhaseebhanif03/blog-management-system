<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function approve(User $user)
    {
        $user->update(['is_approved' => 1]);

        return back()->with('success', $user->name . ' has been approved successfully by Admin!');
    }

    public function disapprove(User $user)
    {
        $user->update(['is_approved' => 2]);

        return back()->with('success', $user->name . ' has been disapproved successfully by Admin!');
    }

    public function assignRole(Request $request, User $user)
    {
        $user->syncRoles([$request->role]);
        return back()->with('success', 'Role assigned successfully!');
    }
}
