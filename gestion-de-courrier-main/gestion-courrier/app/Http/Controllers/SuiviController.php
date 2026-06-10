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

            $this->appliquerFiltreRole($query);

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

        // Vérifier que l'utilisateur a le droit de voir ce courrier
        $query = Courrier::where('id', $id);
        $this->appliquerFiltreRole($query);
        if (!$query->exists()) {
            abort(403, 'Accès non autorisé à ce courrier.');
        }

        $courriers = collect();
        return view('courriers.suivi', compact('courrier', 'courriers'));
    }

    private function appliquerFiltreRole($query): void
    {
        $user      = auth()->user();
        $role      = $user?->role;
        $unite     = $user?->unite;
        $isAdmin   = session('admin_logged_in');
        $chefRoles = ['chef_service', 'chef_subdivision', 'chef_section'];

        if ($isAdmin) return;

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
}
