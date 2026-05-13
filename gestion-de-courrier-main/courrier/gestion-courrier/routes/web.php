<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourrierController;

Route::get('/', fn () => redirect('/courriers'));

Route::get('/dashboard', fn () => redirect('/courriers'))
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::get('/courriers', [CourrierController::class, 'index'])->name('courriers.index');
    Route::get('/courriers/create', [CourrierController::class, 'create'])->name('courriers.create');
    Route::post('/courriers', [CourrierController::class, 'store'])->name('courriers.store');

    Route::get('/courriers/{id}/recu-impression', [CourrierController::class, 'recuImpression'])->name('courriers.recuImpression');
    Route::get('/courriers/{id}/recu', [CourrierController::class, 'recu'])->name('courriers.recu');

    Route::get('/courriers/{id}/reaffectation', [CourrierController::class, 'formReaffectation'])->name('courriers.formReaffectation');
    Route::post('/courriers/{id}/reaffectation', [CourrierController::class, 'reaffecter'])->name('courriers.reaffecter');

    Route::get('/courriers/{id}/traitement', [CourrierController::class, 'formTraitement'])->name('courriers.formTraitement');
    Route::post('/courriers/{id}/traitement', [CourrierController::class, 'traiter'])->name('courriers.traiter');

    Route::get('/courriers/{id}/retrait', [CourrierController::class, 'formRetrait'])->name('courriers.formRetrait');
    Route::post('/courriers/{id}/retrait', [CourrierController::class, 'retrait'])->name('courriers.retrait');

    Route::get('/courriers/{id}/suivi', [CourrierController::class, 'suivi'])->name('courriers.suivi');

    // workflow simple
    Route::get('/courriers/{id}/valider', [CourrierController::class, 'valider'])->name('courriers.valider');
    Route::get('/courriers/{id}/cloturer', [CourrierController::class, 'cloturer'])->name('courriers.cloturer');
});

require __DIR__.'/auth.php';