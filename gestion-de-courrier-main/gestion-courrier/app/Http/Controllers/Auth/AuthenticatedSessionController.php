<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ]);

        $login    = trim($request->login);
        $password = $request->password;

        // ── 1. Vérifier si c'est le Super Admin ──────────────────────
        $adminLogin    = env('ADMIN_LOGIN', 'superadmin');
        $adminPassword = env('ADMIN_PASSWORD', 'Admin@2026!');

        if ($login === $adminLogin && $password === $adminPassword) {
            session([
                'admin_logged_in' => true,
                'admin_login'     => $adminLogin,
            ]);
            return redirect()->route('admin.dashboard');
        }

        // ── 2. Connexion utilisateur normal (email + password) ────────
        if (Auth::attempt(['email' => $login, 'password' => $password], $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            // Redirection spécifique selon le rôle
            if (in_array($user->role, ['chef_service', 'chef_subdivision', 'chef_section'])) {
                return redirect()->route('chef.index');
            }
            return redirect()->intended(route('dashboard'));
        }

        // ── 3. Échec ──────────────────────────────────────────────────
        return back()
            ->withInput($request->only('login'))
            ->withErrors(['login' => 'Identifiant ou mot de passe incorrect.']);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->forget(['admin_logged_in', 'admin_login']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
