<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use Illuminate\Http\Request;

class SuiviController extends Controller
{
    public function index(Request $request)
    {
        $courrier  = null;
        $courriers = collect();

        if ($request->filled('numero_ordre') || $request->filled('annee') || $request->filled('q')) {
            $query = Courrier::with(['receptions', 'reaffectations', 'traitements', 'retrait']);

            if ($request->filled('numero_ordre')) {
                $query->where('numero_ordre', $request->numero_ordre);
            }
            if ($request->filled('annee')) {
                $query->where('annee', $request->annee);
            }
            if ($request->filled('q')) {
                $q = $request->q;
                $query->where(function ($sub) use ($q) {
                    $sub->where('nom_prenom', 'like', "%$q%")
                        ->orWhere('cin', 'like', "%$q%");
                });
            }

            $results = $query->latest()->get();

            if ($results->count() === 1) {
                $courrier = $results->first();
            } else {
                $courriers = $results;
            }
        }

        return view('courriers.suivi', compact('courrier', 'courriers'));
    }

    public function show($id)
    {
        $courrier  = Courrier::with(['receptions', 'reaffectations', 'traitements', 'retrait'])->findOrFail($id);
        $courriers = collect();
        return view('courriers.suivi', compact('courrier', 'courriers'));
    }
}
