<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Animal;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total'    => $user->animals()->count(),
            'approved' => $user->animals()->where('status', 'approved')->count(),
            'pending'  => $user->animals()->where('status', 'pending')->count(),
            'rejected' => $user->animals()->where('status', 'rejected')->count(),
            'views'    => $user->animals()->sum('views'),
        ];

        $recentListings = $user->animals()
            ->with(['category', 'primaryImage'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'recentListings'));
    }
}
