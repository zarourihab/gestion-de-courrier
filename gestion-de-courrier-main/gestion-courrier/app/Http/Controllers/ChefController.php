<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChefController extends Controller
{
    // ── Labels lisibles par rôle ──────────────────────────────────────────────
    const ROLE_LABELS = [
        'chef_service'     => 'Chef de Service',
        'chef_subdivision' => 'Chef de Subdivision',
        'chef_section'     => 'Chef de Section',
        'gestionnaire'     => 'Gestionnaire',
    ];

    // ── Hiérarchie : qui peut réaffecter vers qui + quelle unité ─────────────
    const REASSIGN_TARGETS = [
        'chef_service'     => ['chef_subdivision', 'chef_section', 'gestionnaire'],
        'chef_subdivision' => ['chef_section', 'gestionnaire'],
        'chef_section'     => ['gestionnaire'],
    ];

    // ── Mappage rôle → clé dans config/org_units.php ─────────────────────────
    const ROLE_UNIT_TYPE = [
        'chef_service'     => 'service',
        'chef_subdivision' => 'subdivision',
        'chef_section'     => 'section',
        'gestionnaire'     => 'secteur',
    ];

    // ── Icônes par rôle ───────────────────────────────────────────────────────
    const ROLE_ICONS = [
        'chef_service'     => '👔',
        'chef_subdivision' => '🏢',
        'chef_section'     => '📁',
        'gestionnaire'     => '📋',
    ];

    // ── Couleurs par rôle ─────────────────────────────────────────────────────
    const ROLE_COLORS = [
        'chef_service'     => '#7B1FA2',
        'chef_subdivision' => '#0288D1',
        'chef_section'     => '#7B1FA2',
        'gestionnaire'     => '#2E7D32',
    ];

    // ── Liste des courriers assignés au rôle + unité de l'utilisateur ─────────
    public function index(Request $request)
    {
        $user      = Auth::user();
        $role      = $user->role;
        $userUnite = $user->unite;

        // Règle pour tous les chefs :
        // - Courriers assignés à leur rôle + leur unité précise
        // - OU courriers assignés à leur rôle sans unité spécifique (assigned_unit NULL)
        //   → visibles par tous les chefs de ce rôle jusqu'à ce que l'un d'eux réaffecte
        // - Jamais les courriers traités / rejetés / archivés
        $query = Courrier::query()
            ->where('assigned_role', $role)
            ->where(function ($q) use ($userUnite) {
                $q->whereNull('assigned_unit');
                if ($userUnite) {
                    $q->orWhere('assigned_unit', $userUnite);
                }
            })
            ->whereNotIn('status', ['traite', 'rejete', 'retrait']);

        // Filtre recherche
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qb) use ($q) {
                $qb->where('nom_prenom',    'like', "%$q%")
                   ->orWhere('cin',         'like', "%$q%")
                   ->orWhere('numero_ordre','like', "%$q%");
            });
        }

        $courriers = $query->latest()->paginate(20)->withQueryString();
        $targets   = self::REASSIGN_TARGETS[$role] ?? [];
        $roleLabel = self::ROLE_LABELS[$role]       ?? $role;
        $roleIcon  = self::ROLE_ICONS[$role]        ?? '👤';

        return view('chef.index', compact(
            'courriers', 'role', 'roleLabel', 'roleIcon', 'targets', 'userUnite'
        ));
    }

    // ── Formulaire de réaffectation ───────────────────────────────────────────
    public function reassignForm($id)
    {
        $courrier  = Courrier::findOrFail($id);
        $role      = Auth::user()->role;
        $targets   = self::REASSIGN_TARGETS[$role] ?? [];

        // Récupérer les unités disponibles pour chaque rôle cible
        $allUnits  = config('org_units');
        $unitsByRole = [];
        foreach ($targets as $targetRole) {
            $unitType = self::ROLE_UNIT_TYPE[$targetRole] ?? null;
            if ($unitType && isset($allUnits[$unitType])) {
                $unitsByRole[$targetRole] = [
                    'label' => self::ROLE_LABELS[$targetRole] ?? $targetRole,
                    'icon'  => self::ROLE_ICONS[$targetRole]  ?? '👤',
                    'color' => self::ROLE_COLORS[$targetRole] ?? '#0277BD',
                    'units' => $allUnits[$unitType],
                ];
            }
        }

        return view('chef.reassign', compact('courrier', 'role', 'unitsByRole'));
    }

    // ── Traitement de la réaffectation ────────────────────────────────────────
    public function reassign(Request $request, $id)
    {
        $request->validate([
            'target_role' => 'required|string',
            'target_unit' => 'nullable|string',
            'notes'       => 'nullable|string|max:500',
        ]);

        $courrier    = Courrier::findOrFail($id);
        $user        = Auth::user();
        $currentRole = $user->role;
        $targets     = self::REASSIGN_TARGETS[$currentRole] ?? [];

        if (!in_array($request->target_role, $targets)) {
            return back()->withErrors(['target_role' => 'Réaffectation non autorisée pour votre rôle.']);
        }

        $newRole   = $request->target_role;
        $newUnit   = $request->filled('target_unit') ? $request->target_unit : null;
        $newStatus = ($newRole === 'gestionnaire') ? 'recu_gestionnaire' : 'reaffecte';
        $newLabel  = self::ROLE_LABELS[$newRole] ?? $newRole;
        $fullLabel = $newUnit ? $newLabel . ' – ' . $newUnit : $newLabel;

        // Enregistrer dans la table reaffectations pour le suivi
        $courrier->reaffectations()->create([
            'courrier_id'          => $courrier->id,
            'ancienne_affectation' => (self::ROLE_LABELS[$currentRole] ?? $currentRole)
                                       . ($user->unite ? ' – ' . $user->unite : ''),
            'nouvelle_affectation' => $fullLabel,
            'reaffecte_par'        => $user->name,
            'date_reaffectation'   => now()->toDateString(),
        ]);

        $courrier->update([
            'assigned_role' => $newRole,
            'assigned_unit' => $newUnit,        // NULL si aucune unité précisée
            'destination'   => $newUnit ?? $newLabel,
            'status'        => $newStatus,
        ]);

        return redirect()->route('chef.index')
            ->with('success',
                "Courrier N° {$courrier->numero_ordre}/{$courrier->annee} réaffecté vers {$fullLabel}."
            );
    }
}
