<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Reaffectation;
use Illuminate\Http\Request;

class ReaffectationController extends Controller
{
    public function index(Request $request)
    {
        $query = Courrier::whereIn('status', ['recu_subdivision', 'recu_gestionnaire'])
                         ->with('reaffectations');

        if ($request->filled('numero_ordre')) {
            $query->where('numero_ordre', $request->numero_ordre);
        }
        if ($request->filled('annee')) {
            $query->where('annee', $request->annee);
        }

        $courriers    = $query->latest()->get();
        $destinations = CourrierController::$destinations;

        return view('courriers.reaffectation', compact('courriers', 'destinations'));
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }

    public function show($id)
    {
        $courrier     = Courrier::with('reaffectations')->findOrFail($id);
        $destinations = CourrierController::$destinations;
        $courriers    = collect([$courrier]);

        return view('courriers.reaffectation', compact('courrier', 'courriers', 'destinations'));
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

        return redirect()->route('reaffectation.index')
                         ->with('success', "Courrier réaffecté vers : {$request->nouvelle_affectation}");
    }
}
