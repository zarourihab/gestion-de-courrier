<?php
// bootstrap/app.php
// Ajoutez l'alias du middleware 'role' dans withMiddleware()

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // ─── Enregistrer l'alias 'role' ─────────────────────────────────
        $middleware->alias([
            'role'       => \App\Http\Middleware\CheckRole::class,
            'admin.auth' => \App\Http\Middleware\AdminMiddleware::class,
            'app.auth'   => \App\Http\Middleware\AppAuth::class,
        ]);
        // ─── Exclure les déconnexions du CSRF ───────────────────────────
        $middleware->validateCsrfTokens(except: [
            'admin/logout',
            'logout',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Rediriger vers le login au lieu d'afficher la page 419
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, \Illuminate\Http\Request $request) {
            return redirect()->route('login')
                ->withErrors(['login' => 'Votre session a expiré. Veuillez vous reconnecter.']);
        });
    })->create();