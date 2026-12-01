<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Handle a login request (Mock UI Handler without database).
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $username = $validated['username'];

        // Demo testing: trigger error simulation if username contains "error" or "salah"
        if (str_contains(strtolower($username), 'error') || str_contains(strtolower($username), 'salah')) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors([
                    'username' => 'Username atau password salah.',
                ]);
        }

        session([
            'mock_user' => [
                'name' => ucfirst($username),
                'username' => $username,
                'role' => 'Administrator',
            ]
        ]);

        return redirect()->route('dashboard')->with('success', 'Selamat datang! Login berhasil.');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('mock_user');
        return redirect()->route('login');
    }
}
