<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

use App\Http\Controllers\CourrierController;
use App\Http\Controllers\ReceptionController;
use App\Http\Controllers\ReaffectationController;
use App\Http\Controllers\TraitementController;
use App\Http\Controllers\RetraitController;
use App\Http\Controllers\SuiviController;
use App\Http\Controllers\ChefController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminUtilisateurController;
use App\Http\Controllers\Admin\AdminParametreController;
use App\Http\Controllers\Admin\AdminCourriersController;


// Redirect root to login if not authenticated, else to dashboard
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::middleware('app.auth')->group(function () {

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [CourrierController::class, 'dashboard'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| COURRIERS — routes statiques AVANT {id}
|--------------------------------------------------------------------------
*/
Route::get('/courriers/create', [CourrierController::class, 'create'])->name('courriers.create');
Route::get('/courriers/arrive', [CourrierController::class, 'arrive'])->name('courriers.arrive');
Route::get('/courriers/search-contribuable', [CourrierController::class, 'searchContribuable'])->name('courriers.searchContribuable');
Route::get('/courriers', [CourrierController::class, 'index'])->name('courriers.index');
Route::post('/courriers', [CourrierController::class, 'store'])->name('courriers.store');

Route::get('/courriers/{id}/recu', [CourrierController::class, 'recu'])->name('courriers.recu');
Route::get('/courriers/{id}/edit', [CourrierController::class, 'edit'])->name('courriers.edit');
Route::put('/courriers/{id}', [CourrierController::class, 'update'])->name('courriers.update');
Route::delete('/courriers/{id}', [CourrierController::class, 'destroy'])->name('courriers.destroy');
Route::post('/courriers/{id}/annuler-reception', [CourrierController::class, 'annulerReception'])->name('courriers.annulerReception');
Route::get('/courriers/{id}', [CourrierController::class, 'show'])->name('courriers.show');

/*
|--------------------------------------------------------------------------
| RECEPTION
|--------------------------------------------------------------------------
*/
Route::get('/reception', [ReceptionController::class, 'index'])->name('reception.index');
Route::get('/reception/search', [ReceptionController::class, 'search'])->name('reception.search');
Route::get('/reception/{id}', [ReceptionController::class, 'show'])->name('reception.show');
Route::post('/reception/{id}/confirmer', [ReceptionController::class, 'confirmer'])->name('reception.confirmer');
Route::post('/reception/confirmer-multiple', [ReceptionController::class, 'confirmerMultiple'])->name('reception.confirmer-multiple');
Route::post('/reception/{id}/annuler', [ReceptionController::class, 'annuler'])->name('reception.annuler');

/*
|--------------------------------------------------------------------------
| REAFFECTATION
|--------------------------------------------------------------------------
*/
Route::get('/reaffectation', [ReaffectationController::class, 'index'])->name('reaffectation.index');
Route::get('/reaffectation/search', [ReaffectationController::class, 'search'])->name('reaffectation.search');
Route::post('/reaffectation/multiple', [ReaffectationController::class, 'storeMultiple'])->name('reaffectation.multiple');
Route::get('/reaffectation/{id}', [ReaffectationController::class, 'show'])->name('reaffectation.show');
Route::post('/reaffectation/{id}', [ReaffectationController::class, 'store'])->name('reaffectation.store');

/*
|--------------------------------------------------------------------------
| TRAITEMENT
|--------------------------------------------------------------------------
*/
Route::get('/traitement', [TraitementController::class, 'index'])->name('traitement.index');
Route::get('/traitement/search', [TraitementController::class, 'search'])->name('traitement.search');
Route::get('/traitement/{id}', [TraitementController::class, 'show'])->name('traitement.show');
Route::post('/traitement/{id}', [TraitementController::class, 'store'])->name('traitement.store');

/*
|--------------------------------------------------------------------------
| RETRAIT
|--------------------------------------------------------------------------
*/
Route::get('/retrait', [RetraitController::class, 'index'])->name('retrait.index');
Route::get('/retrait/search', [RetraitController::class, 'search'])->name('retrait.search');
Route::get('/retrait/{id}', [RetraitController::class, 'show'])->name('retrait.show');
Route::post('/retrait/{id}', [RetraitController::class, 'store'])->name('retrait.store');

/*
|--------------------------------------------------------------------------
| SUIVI
|--------------------------------------------------------------------------
*/
Route::get('/suivi', [SuiviController::class, 'index'])->name('suivi.index');
Route::get('/suivi/{id}', [SuiviController::class, 'show'])->name('suivi.show');

/*
|--------------------------------------------------------------------------
| ARCHIVES
|--------------------------------------------------------------------------
*/
Route::get('/courriers-traites', [TraitementController::class, 'traiteList'])->name('courriers.traites');
Route::get('/courriers-rejetes', [TraitementController::class, 'rejeteList'])->name('courriers.rejetes');
Route::get('/courriers-archives', [CourrierController::class, 'archived'])->name('courriers.archived');

/*
|--------------------------------------------------------------------------
| EXPORT EXCEL / CSV — Selon le rôle de l'utilisateur connecté
|--------------------------------------------------------------------------
*/
Route::get('/export',             function () { return view('courriers.export'); })->name('export.page');
Route::get('/export/general',     [ExportController::class, 'exportGeneral'])->name('export.general');
Route::get('/export/chef',        [ExportController::class, 'exportChef'])->name('export.chef');
Route::get('/export/gestionnaire',[ExportController::class, 'exportGestionnaire'])->name('export.gestionnaire');
Route::get('/export/status',      [ExportController::class, 'exportByStatus'])->name('export.status');

/*
|--------------------------------------------------------------------------
| CHEF — Routes pour chef_service, chef_subdivision, chef_section
|--------------------------------------------------------------------------
*/
Route::middleware('role:chef_service,chef_subdivision,chef_section')->prefix('chef')->name('chef.')->group(function () {
    Route::get('/',                [ChefController::class, 'index'])->name('index');
    Route::get('/{id}/reassign',   [ChefController::class, 'reassignForm'])->name('reassign.form');
    Route::post('/{id}/reassign',  [ChefController::class, 'reassign'])->name('reassign');
});

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('login');
})->name('logout');

}); // end auth middleware group

/*
|--------------------------------------------------------------------------
| ADMIN PANEL — authentification séparée
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {

    // Login admin → redirige vers la page de login unifiée
    Route::get('/login', function () {
        return redirect()->route('login');
    })->name('login');
    Route::match(['get', 'post'], '/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // Toutes les routes admin protégées
    Route::middleware('admin.auth')->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Export admin complet
        Route::get('/export', [ExportController::class, 'exportAdmin'])->name('export');

        // ── Utilisateurs ──────────────────────────────────────────────
        Route::get('/utilisateurs',               [AdminUtilisateurController::class, 'index'])->name('utilisateurs.index');
        Route::get('/utilisateurs/create',        [AdminUtilisateurController::class, 'create'])->name('utilisateurs.create');
        Route::post('/utilisateurs',              [AdminUtilisateurController::class, 'store'])->name('utilisateurs.store');
        Route::get('/utilisateurs/{id}/edit',     [AdminUtilisateurController::class, 'edit'])->name('utilisateurs.edit');
        Route::put('/utilisateurs/{id}',          [AdminUtilisateurController::class, 'update'])->name('utilisateurs.update');
        Route::delete('/utilisateurs/{id}',       [AdminUtilisateurController::class, 'destroy'])->name('utilisateurs.destroy');

        // ── Courriers ─────────────────────────────────────────────────
        Route::get('/courriers',              [AdminCourriersController::class, 'index'])->name('courriers.index');
        Route::get('/courriers/{id}/edit',    [AdminCourriersController::class, 'edit'])->name('courriers.edit');
        Route::put('/courriers/{id}',         [AdminCourriersController::class, 'update'])->name('courriers.update');
        Route::delete('/courriers/{id}',      [AdminCourriersController::class, 'destroy'])->name('courriers.destroy');
        Route::post('/courriers/{id}/reset',  [AdminCourriersController::class, 'resetStatus'])->name('courriers.reset');

        // ── Paramètres : pages nommées ────────────────────────────────
        Route::get('/types-courrier',  [AdminParametreController::class, 'typesCourrier'])->name('types-courrier');
        Route::get('/motifs-rejet',    [AdminParametreController::class, 'motifsRejet'])->name('motifs-rejet');
        Route::get('/documents',       [AdminParametreController::class, 'documentsLivres'])->name('documents');
        Route::get('/remarques',       [AdminParametreController::class, 'remarques'])->name('remarques');
        Route::get('/objets',          [AdminParametreController::class, 'objets'])->name('objets');

        // ── Paramètres : CRUD générique ───────────────────────────────
        Route::post('/parametres/{type}',         [AdminParametreController::class, 'store'])->name('parametres.store');
        Route::put('/parametres/{type}/{id}',     [AdminParametreController::class, 'update'])->name('parametres.update');
        Route::delete('/parametres/{type}/{id}',  [AdminParametreController::class, 'destroy'])->name('parametres.destroy');

    });
});

require __DIR__.'/auth.php';
