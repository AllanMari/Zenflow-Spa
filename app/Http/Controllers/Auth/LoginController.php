<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm(Request $request)
    {
        if ($request->input('secure') === '1') {
            return view('login');
        }
        if (Auth::check()) {
            return $this->redirectUserByRole(Auth::user());
        }

        return view('login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Check if user has ANY roles before redirecting
            if (Auth::user()->roles->isEmpty()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                
                return back()->withErrors([
                    'username' => 'No role assigned. Please contact administrator.',
                ]);
            }

            return $this->redirectUserByRole(Auth::user());
        }

        return back()->withErrors([
            'username' => 'Invalid credentials.',
        ]);
    }

    /**
     * Logout the user.
     */
    public function logout(Request $request)
    {
        if ($request->hasCookie('remember_web_'.Auth::getDefaultDriver())) {
            Cookie::queue(Cookie::forget('remember_web_'.Auth::getDefaultDriver()));
        }
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        if ($request->input('secure') === '1' || $request->input('redirect') === 'login') {
            return redirect()->route('login', ['secure' => 1]);
        }
        return redirect('/login');
    }

    /**
     * Helper: Redirect based on role.
     */
    protected function redirectUserByRole($user)
    {
        // Safety check - should never reach here if no roles, but just in case
        if ($user->roles->isEmpty()) {
            Auth::logout();
            return redirect('/login')->withErrors([
                'username' => 'No role assigned. Please contact administrator.',
            ]);
        }

        $role = $user->roles->first()->name;

        return match($role) {
            'admin' => redirect('/admin-dashboard'),
            'receptionist' => redirect('/receptionist-dashboard'),
            'staff' => redirect('/staff-dashboard'),
            'customer' => redirect('/customer/dashboard'),
            default => redirect('/login')->withErrors([
                'username' => 'Unknown role: ' . $role . '. Contact admin.'
            ]),
        };
    }
}