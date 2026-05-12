<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Reaffectation;
use Illuminate\Http\Request;

class ReaffectationController extends Controller
{
    public function index()
    {
        $courriers = Courrier::whereIn('status', ['recu_subdivision', 'recu_gestionnaire'])
                             ->with('reaffectations')
                             ->latest()
                             ->paginate(20);
        return view('reaffectation.index', compact('courriers'));
    }

    public function search(Request $request)
    {
        $courrier = null;

        if ($request->filled('numero_ordre') && $request->filled('annee')) {
            $courrier = Courrier::where('numero_ordre', $request->numero_ordre)
                                ->where('annee', $request->annee)
                                ->whereIn('status', ['recu_subdivision', 'recu_gestionnaire'])
                                ->with('reaffectations')
                                ->first();
        }

        $destinations = \App\Http\Controllers\CourrierController::$destinations;

        return view('reaffectation.search', compact('courrier', 'destinations'));
    }

    public function show($id)
    {
        $courrier     = Courrier::with('reaffectations')->findOrFail($id);
        $destinations = \App\Http\Controllers\CourrierController::$destinations;
        return view('reaffectation.show', compact('courrier', 'destinations'));
    }

    public function store(Request $request, $id)
    {
        $request->validate(['nouvelle_affectation' => 'required|string']);

        $courrier = Courrier::findOrFail($id);

        Reaffectation::create([
            'courrier_id'          => $courrier->id,
            'ancienne_affectation' => $courrier->destination,
            'nouvelle_affectation' => $request->nouvelle_affectation,
            'reaffecte_par'        => auth()->user()->name ?? 'bac',
            'date_reaffectation'   => now()->toDateString(),
        ]);

        $courrier->update([
            'destination' => $request->nouvelle_affectation,
            'status'      => 'reaffecte',
        ]);

        return redirect()->route('reaffectation.show', $courrier->id)
                         ->with('success', "Courrier réaffecté vers : {$request->nouvelle_affectation}");
    }
}