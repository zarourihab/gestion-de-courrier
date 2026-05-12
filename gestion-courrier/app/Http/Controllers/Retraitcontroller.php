<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Retrait;
use Illuminate\Http\Request;

class RetraitController extends Controller
{
    public function index()
    {
        $courriers = Courrier::traite()->with('retrait')->latest()->paginate(20);
        return view('retrait.index', compact('courriers'));
    }

    public function search(Request $request)
    {
        $courrier = null;

        if ($request->filled('numero_ordre')) {
            $courrier = Courrier::where('numero_ordre', $request->numero_ordre)
                                ->where('status', 'traite')
                                ->with(['traitements', 'retrait'])
                                ->first();
        }

        return view('retrait.search', compact('courrier'));
    }

    public function show($id)
    {
        $courrier = Courrier::with(['traitements', 'retrait'])->findOrFail($id);
        return view('retrait.show', compact('courrier'));
    }

    public function store(Request $request, $id)
    {
        $courrier = Courrier::findOrFail($id);

        $numeroDepart = $courrier->numero_ordre; // même que arrivée (convention app)

        Retrait::create([
            'courrier_id'           => $courrier->id,
            'numero_depart'         => $numeroDepart,
            'date_retrait'          => now()->toDateString(),
            'livre_par'             => auth()->user()->name ?? 'bac',
            'livree_interesse'      => $request->boolean('livree_interesse', true),
            'par_poste'             => $request->boolean('par_poste', false),
            'mandataire_nom'        => $request->mandataire_nom,
            'mandataire_cin'        => $request->mandataire_cin,
            'mandataire_procuration'=> $request->mandataire_procuration,
            'mandataire_delivree'   => $request->mandataire_delivree,
            'observations'          => $request->observations,
        ]);

        $courrier->update(['status' => 'retrait']);

        return redirect()->route('retrait.show', $courrier->id)
                         ->with('success', "Départ enregistré pour le courrier {$courrier->numero_ordre}/{$courrier->annee}. Numéro départ : {$numeroDepart}");
    }
}