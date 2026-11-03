<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        if ($user && $user->canAccessAdmin()) {
            return redirect()->route($user->canSection('dashboard') ? 'admin.dashboard' : $user->defaultAdminRoute());
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            if (! auth()->user()->canAccessAdmin()) {
                Auth::logout();

                return back()->withInput()->with('error', 'This account has no admin access.');
            }

            $request->session()->regenerate();

            $loggedIn = auth()->user();
            $target = $loggedIn->canSection('dashboard') ? route('admin.dashboard') : route($loggedIn->defaultAdminRoute());

            return redirect()->intended($target);
        }

        return back()->withInput()->with('error', 'Invalid email or password.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
