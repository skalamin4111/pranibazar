<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::withCount('animals');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('phone', 'like', "%{$s}%");
            });
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function ban(User $user)
    {
        if ($user->isAdmin()) abort(403, 'Cannot ban an admin.');
        $user->update(['is_active' => false]);
        return back()->with('success', "User '{$user->name}' banned.");
    }

    public function unban(User $user)
    {
        $user->update(['is_active' => true]);
        return back()->with('success', "User '{$user->name}' unbanned.");
    }

    public function destroy(User $user)
    {
        if ($user->isAdmin()) abort(403, 'Cannot delete an admin.');
        $user->delete();
        return back()->with('success', 'User deleted.');
    }
}
