<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (!Auth::user()->is_active) {
                Auth::logout();
                return back()->withErrors(['email' => 'Your account has been disabled.']);
            }

            if (Auth::user()->isSurveyOfficer()) {
                $request->session()->put('locale', 'bn');
            }

            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            // Prevent non-admins from being redirected to admin routes via intended URL
            $intended = session()->pull('url.intended', route('dashboard.index'));
            if (str_contains($intended, '/admin')) {
                $intended = route('dashboard.index');
            }

            return redirect($intended);
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'Logged out successfully.');
    }
}
