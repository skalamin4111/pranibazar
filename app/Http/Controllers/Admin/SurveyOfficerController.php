<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SurveyOfficerController extends Controller
{
    public function index()
    {
        $officers = User::where('role', 'survey_officer')
            ->withCount('animals')
            ->latest()
            ->paginate(20);

        return view('admin.survey_officers.index', compact('officers'));
    }

    public function create()
    {
        return view('admin.survey_officers.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'phone'    => $data['phone'],
            'password' => Hash::make($data['password']),
            'role'     => 'survey_officer',
            'is_active' => true,
        ]);

        return redirect()->route('admin.survey_officers.index')
            ->with('success', 'Survey Officer account created successfully.');
    }

    public function ban(User $user)
    {
        $user->update(['is_active' => false]);
        return back()->with('success', "Survey Officer {$user->name} has been suspended.");
    }

    public function unban(User $user)
    {
        $user->update(['is_active' => true]);
        return back()->with('success', "Survey Officer {$user->name} has been restored.");
    }

    public function destroy(User $user)
    {
        $user->animals()->delete();
        $user->delete();
        return back()->with('success', 'Survey Officer deleted.');
    }
}
