<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Reaffectation;
use Illuminate\Http\Request;

class ReaffectationController extends Controller
{
    /** Statut selon le rôle cible */
    private static function statusForRole(string $role): string
    {
        return match($role) {
            'gestionnaire' => 'recu_gestionnaire',
            default        => 'reaffecte',
        };
    }

    public function index(Request $request)
    {
        $user      = auth()->user();
        $role      = $user?->role;
        $unite     = $user?->unite;
        $isAdmin   = session('admin_logged_in');
        $chefRoles = ['chef_service', 'chef_subdivision', 'chef_section'];

        if (!$isAdmin && in_array($role, $chefRoles)) {
            // Chef : voit ses courriers reçus/réaffectés qu'il peut encore réaffecter vers le bas
            $query = Courrier::whereIn('status', ['reaffecte', 'recu_gestionnaire'])
                             ->where('assigned_role', $role)
                             ->where(function ($q) use ($unite) {
                                 $q->whereNull('assigned_unit');
                                 if ($unite) $q->orWhere('assigned_unit', $unite);
                             })
                             ->with('reaffectations');
        } else {
            // Admin / gestionnaire / accueil : courriers reçus en attente de réaffectation
            $query = Courrier::where('status', 'recu_subdivision')
                             ->with('reaffectations');
        }

        if ($request->filled('numero_ordre')) {
            $query->where('numero_ordre', $request->numero_ordre);
        }
        if ($request->filled('annee')) {
            $query->where('annee', $request->annee);
        }

        $courriers = $query->latest()->get();
        $orgUnits  = config('org_units');

        return view('courriers.reaffectation', compact('courriers', 'orgUnits'));
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }

    /** Nombre de courriers en attente de réaffectation (pour badge sidebar) */
    public static function countEnAttente(): int
    {
        return Courrier::where('status', 'recu_subdivision')->count();
    }

    public function show($id)
    {
        $courrier  = Courrier::with('reaffectations')->findOrFail($id);
        $orgUnits  = config('org_units');
        $courriers = collect([$courrier]);

        return view('courriers.reaffectation', compact('courrier', 'courriers', 'orgUnits'));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'assigned_role' => 'required|string|in:chef_service,chef_subdivision,chef_section,gestionnaire',
            'assigned_unit' => 'nullable|string',
        ]);

        $courrier  = Courrier::findOrFail($id);
        $newRole   = $request->assigned_role;
        $newUnit   = $request->filled('assigned_unit') ? $request->assigned_unit : null;
        $newStatus = self::statusForRole($newRole);

        $roleLabels = [
            'chef_service'     => 'Chef de Service',
            'chef_subdivision' => 'Chef de Subdivision',
            'chef_section'     => 'Chef de Section',
            'gestionnaire'     => 'Gestionnaire',
        ];

        $roleLabel = $roleLabels[$newRole] ?? $newRole;
        $label     = $newUnit ? $roleLabel . ' – ' . $newUnit : $roleLabel;

        Reaffectation::create([
            'courrier_id'          => $courrier->id,
            'ancienne_affectation' => $courrier->destination,
            'nouvelle_affectation' => $label,
            'reaffecte_par'        => auth()->user()->name ?? 'Système',
            'date_reaffectation'   => now()->toDateString(),
        ]);

        $courrier->update([
            'destination'   => $newUnit ?? $roleLabel,
            'assigned_role' => $newRole,
            'assigned_unit' => $newUnit,
            'status'        => $newStatus,
        ]);

        return redirect()->route('reaffectation.index')
                         ->with('success', "Courrier N° {$courrier->numero_ordre} réaffecté vers : {$label}");
    }

    public function storeMultiple(Request $request)
    {
        $request->validate([
            'ids'           => 'required|array|min:1',
            'ids.*'         => 'integer|exists:courriers,id',
            'assigned_role' => 'required|string|in:chef_service,chef_subdivision,chef_section,gestionnaire',
            'assigned_unit' => 'nullable|string',
        ]);

        $roleLabels = [
            'chef_service'     => 'Chef de Service',
            'chef_subdivision' => 'Chef de Subdivision',
            'chef_section'     => 'Chef de Section',
            'gestionnaire'     => 'Gestionnaire',
        ];

        $newRole   = $request->assigned_role;
        $newUnit   = $request->filled('assigned_unit') ? $request->assigned_unit : null;
        $newStatus = self::statusForRole($newRole);
        $roleLabel = $roleLabels[$newRole] ?? $newRole;
        $label     = $newUnit ? $roleLabel . ' – ' . $newUnit : $roleLabel;

        $count = 0;
        foreach ($request->ids as $id) {
            $courrier = Courrier::find($id);
            if (!$courrier || $courrier->status !== 'recu_subdivision') continue;

            Reaffectation::create([
                'courrier_id'          => $courrier->id,
                'ancienne_affectation' => $courrier->destination,
                'nouvelle_affectation' => $label,
                'reaffecte_par'        => auth()->user()->name ?? 'Système',
                'date_reaffectation'   => now()->toDateString(),
            ]);

            $courrier->update([
                'destination'   => $newUnit ?? $roleLabel,
                'assigned_role' => $newRole,
                'assigned_unit' => $newUnit,
                'status'        => $newStatus,
            ]);

            $count++;
        }

        return redirect()->route('reaffectation.index')
                         ->with('success', "{$count} courrier(s) réaffecté(s) vers : {$label}");
    }
}
