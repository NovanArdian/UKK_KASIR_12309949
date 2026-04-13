<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        if (!auth()->attempt($request->only('username', 'password'))) {
            return back()->withErrors(['username' => 'Username atau password salah'])->withInput();
        }

        $request->session()->regenerate();
        return redirect()->intended('dashboard');
    }

    public function dashboard()
    {
        $role = auth()->user()->role;
        return view($role === 'admin' ? 'admin.dashboard' : 'petugas.dashboard');
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}