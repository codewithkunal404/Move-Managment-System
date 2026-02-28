<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect based on role
            try {
                if ($user->canAccessAdmin()) {
                    return redirect()->route('admin.moveout.index');
                }

                if ($user->canSubmitMoveOut()) {
                    return redirect()->route('tenant.moveout.create');
                }

                return redirect('/');
            } catch (\Exception $e) {
                // If there's an error with routing, just go to home
                return redirect('/')->with('success', 'Logged in successfully as ' . $user->role->label());
            }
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

        return redirect('/');
    }
}
