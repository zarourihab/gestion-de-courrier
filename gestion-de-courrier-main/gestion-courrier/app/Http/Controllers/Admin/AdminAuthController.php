<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $validLogin    = env('ADMIN_LOGIN', 'superadmin');
        $validPassword = env('ADMIN_PASSWORD', 'Admin@2026!');

        if ($request->login === $validLogin && $request->password === $validPassword) {
            session(['admin_logged_in' => true, 'admin_login' => $validLogin]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['login' => 'Identifiants incorrects.'])->withInput();
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['admin_logged_in', 'admin_login']);
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
