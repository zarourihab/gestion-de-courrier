<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Retrait;
use Illuminate\Http\Request;

class RetraitController extends Controller
{
    public function index(Request $request)
    {
        $user      = auth()->user();
        $role      = $user?->role;
        $unite     = $user?->unite;
        $isAdmin   = session('admin_logged_in');
        $chefRoles = ['chef_service', 'chef_subdivision', 'chef_section'];

        $query = Courrier::traite()->with('retrait');

        if (!$isAdmin) {
            if (in_array($role, $chefRoles)) {
                $query->where('assigned_role', $role)
                      ->where(function ($q) use ($unite) {
                          $q->whereNull('assigned_unit');
                          if ($unite) $q->orWhere('assigned_unit', $unite);
                      });
            } elseif ($role === 'gestionnaire') {
                $query->where(function ($q) use ($unite) {
                    $q->where('assigned_role', 'gestionnaire')
                      ->where(function ($q2) use ($unite) {
                          $q2->whereNull('assigned_unit');
                          if ($unite) $q2->orWhere('assigned_unit', $unite);
                      })
                      ->orWhereNull('assigned_role');
                });
            }
        }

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
