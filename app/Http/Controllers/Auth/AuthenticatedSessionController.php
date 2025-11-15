<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use App\Models\User;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
            'remember' => 'sometimes|boolean',
        ]);

        $loginField = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::where($loginField, $request->login)->first();

        if (!$user) {
            return back()->withErrors([
                'login' => ucfirst($loginField) . ' tidak ditemukan',
            ])->onlyInput('login');
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors([
                'password' => 'Password salah',
            ])->onlyInput('login');
        }

        Auth::login($user, $request->remember ?? false);
        $request->session()->regenerate();

        return match($user->role) {
            'admin' => redirect()->route('admin.dashboard')
                        ->with('login_success', 'Selamat datang, ' . $user->name . ' !'),
            'staff' => redirect()->route('staff.dashboard')
                        ->with('login_success', 'Selamat datang, ' . $user->name . ' !'),
            'pengelola' => redirect()->route('pengelola.dashboard')
                        ->with('login_success', 'Selamat datang, ' . $user->name . ' !'),
            default => redirect()->route('user.dashboard')
                        ->with('login_success', 'Selamat datang, ' . $user->name . ' !'),
        };
    }

    /**
     * Logout user.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}