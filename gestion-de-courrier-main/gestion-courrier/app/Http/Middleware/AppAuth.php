<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AppAuth
{
    /**
     * Accepte les utilisateurs connectés via Laravel Auth
     * OU via la session admin (superadmin).
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() || session('admin_logged_in')) {
            return $next($request);
        }

        return redirect()->route('login');
    }
}
