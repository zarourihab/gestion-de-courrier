<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Retrait;
use Illuminate\Http\Request;

class RetraitController extends Controller
{
    public function index(Request $request)
    {
        $query = Courrier::traite()->with('retrait');

        if ($request->filled('numero_ordre')) {
            $query->where('numero_ordre', $request->numero_ordre);
        }
        if ($request->filled('annee')) {
            $query->where('annee', $request->annee);
        }

        $courriers = $query->latest()->get();

        return view('courriers.retrait', compact('courriers'));
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }

    public function show($id)
    {
        $courrier = Courrier::with(['traitements', 'retrait'])->findOrFail($id);
        return view('courriers.retrait', compact('courrier'));
    }

    public function store(Request $request, $id)
    {
        $courrier = Courrier::findOrFail($id);

        $numeroDepart = $courrier->numero_ordre;

        Retrait::create([
            'courrier_id'            => $courrier->id,
            'numero_depart'          => $numeroDepart,
            'date_retrait'           => now()->toDateString(),
            'livre_par'              => auth()->user()->name ?? 'bac',
            'livree_interesse'       => $request->boolean('livree_interesse', true),
            'par_poste'              => $request->boolean('par_poste', false),
            'mandataire_nom'         => $request->mandataire_nom,
            'mandataire_cin'         => $request->mandataire_cin,
            'mandataire_procuration' => $request->mandataire_procuration,
            'mandataire_delivree'    => $request->mandataire_delivree,
            'observations'           => $request->observations,
        ]);

        $courrier->update(['status' => 'retrait']);

        return redirect()->route('retrait.index')
                         ->with('success', "Départ enregistré pour le courrier {$courrier->numero_ordre}/{$courrier->annee}. Numéro départ : {$numeroDepart}");
    }
}
