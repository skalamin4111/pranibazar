<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Animal;
use App\Models\Category;
use App\Models\Report;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users'          => User::where('role', 'user')->count(),
            'total_animals'  => Animal::count(),
            'pending'        => Animal::where('status', 'pending')->count(),
            'approved'       => Animal::where('status', 'approved')->count(),
            'rejected'       => Animal::where('status', 'rejected')->count(),
            'reports'        => Report::where('status', 'pending')->count(),
            'categories'     => Category::count(),
        ];

        $recentAnimals = Animal::with(['user', 'category'])->latest()->take(8)->get();
        $recentUsers   = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentAnimals', 'recentUsers'));
    }
}
