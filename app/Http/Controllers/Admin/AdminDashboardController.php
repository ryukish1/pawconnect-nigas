<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminDashboardController extends Controller
{
    public function index()
    {
        return view('admin.pages.dashboard');
    }

    public function users()
    {
        $users = User::all(); // fetch all users
        return view('admin.pages.users', compact('users'));
    }

    public function pets()
    {
        // fetch pets if needed
        return view('admin.pages.pets');
    }
    public function editUser(User $user)
    {
      return view('admin.pages.edit-user', compact('user'));
    }

    public function destroyUser(User $user)
    {
    $user->delete();
    return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }


}

