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

// Redirect root to login if not authenticated, else to dashboard
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {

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
Route::post('/reception/{id}/annuler', [ReceptionController::class, 'annuler'])->name('reception.annuler');

/*
|--------------------------------------------------------------------------
| REAFFECTATION
|--------------------------------------------------------------------------
*/
Route::get('/reaffectation', [ReaffectationController::class, 'index'])->name('reaffectation.index');
Route::get('/reaffectation/search', [ReaffectationController::class, 'search'])->name('reaffectation.search');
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

require __DIR__.'/auth.php';
