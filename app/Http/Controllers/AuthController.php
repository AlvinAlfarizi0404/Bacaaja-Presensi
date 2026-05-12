<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'superadmin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/dashboard');
        }
        return view('user.loginuser');
    }

    public function showAdminLoginForm()
    {
        if (Auth::check()) {
            if (Auth::user()->role === 'superadmin') {
                return redirect('/admin/dashboard');
            }
            return redirect('/dashboard');
        }
        return view('superadmin.loginsuperadmin');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->role === 'superadmin') {
                return redirect()->intended('/admin/dashboard');
            }

            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'username' => 'Kredensial yang diberikan tidak cocok dengan catatan kami.',
        ])->onlyInput('username');
    }

    public function showRegistrationForm()
    {
        if (Auth::check()) {
            return redirect('/dashboard');
        }
        return view('user.registeruser');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nik' => ['required', 'string', 'unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'no_hp' => ['required', 'string', 'max:20'],
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'jabatan' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'nik' => $request->nik,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'username' => $request->username,
            'name' => $request->username, // Default fallback
            'jabatan' => $request->jabatan,
            'role' => 'user',
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
