<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Traitement;
use App\Models\Parametre;
use Illuminate\Http\Request;

class TraitementController extends Controller
{
    private function getDocsLivres(): array
    {
        $vals = Parametre::valeurs('document_livre');
        return $vals ?: ['Attestation', 'PPA', 'Certificat', 'Récépissé', 'Copie dossier', 'Avis d\'imposition', 'Décision', 'Lettre de réponse'];
    }

    private function getMotifsRejet(): array
    {
        $vals = Parametre::valeurs('motif_rejet');
        return $vals ?: ['INSUFISANCE DE PAYEMENT', 'ABSENCE DU DOSSIER PHYSIQUE', 'MANQUE DE PIECES JUSTIFICATIVES', 'DECLARATIONS MANQUENTES'];
    }

    // Courriers disponibles pour traitement = tout sauf en_attente et retrait
    private static array $statusTraitables = [
        'recu_subdivision',
        'reaffecte',
        'recu_gestionnaire',
        'en_cours',
    ];

    public function index(Request $request)
    {
        $courrier  = null;
        $notFound  = false;

        if ($request->filled('numero_ordre') || $request->filled('annee')) {
            $user      = auth()->user();
            $role      = $user?->role;
            $unite     = $user?->unite;
            $isAdmin   = session('admin_logged_in');
            $chefRoles = ['chef_service', 'chef_subdivision', 'chef_section'];

            $query = Courrier::whereIn('status', self::$statusTraitables);

            // Filtrer par rôle/unité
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
            if ($request->filled('date_debut')) {
                $query->whereDate('date_reception', '>=', $request->date_debut);
            }
            if ($request->filled('date_fin')) {
                $query->whereDate('date_reception', '<=', $request->date_fin);
            }

            $courrier = $query->with('traitements')->first();
            if (!$courrier) {
                $notFound = true;
            }
        }

        return view('courriers.traitement', [
            'courrier'    => $courrier,
            'notFound'    => $notFound,
            'docsLivres'  => $this->getDocsLivres(),
            'motifsRejet' => $this->getMotifsRejet(),
            'destinations'=> CourrierController::$destinations,
        ]);
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }

    public function show($id)
    {
        $courrier = Courrier::with('traitements')->findOrFail($id);

        return view('courriers.traitement', [
            'courrier'    => $courrier,
            'notFound'    => false,
            'docsLivres'  => $this->getDocsLivres(),
            'motifsRejet' => $this->getMotifsRejet(),
            'destinations'=> CourrierController::$destinations,
        ]);
    }

    public function store(Request $request, $id)
    {
        $request->validate(['decision' => 'required|in:traite,rejete,suspendre']);

        $courrier = Courrier::findOrFail($id);

        if ($request->action_finale === 'suspendre') {
            $courrier->update(['status' => 'en_cours']);
            return redirect()->route('traitement.index')
                             ->with('success', "Courrier {$courrier->numero_ordre}/{$courrier->annee} suspendu — statut : En cours de traitement.");
        }

        if ($request->decision === 'traite') {
            Traitement::create([
                'courrier_id'      => $courrier->id,
                'decision'         => 'traite',
                'date_traitement'  => now()->toDateString(),
                'traite_par'       => auth()->user()->name ?? 'gestionnaire',
                'documents_livres' => $request->documents_livres ?? [],
                'notes'            => $request->notes,
                'envoyer_a'        => $request->envoyer_a ?? $courrier->destination,
            ]);
            $courrier->update(['status' => 'traite', 'destination' => $request->envoyer_a ?? $courrier->destination]);

            return redirect()->route('traitement.index')
                             ->with('success', "Courrier {$courrier->numero_ordre}/{$courrier->annee} traité et envoyé au {$request->envoyer_a}.");
        }

        // Rejet
        $request->validate(['motifs_rejet' => 'required|array|min:1']);

        Traitement::create([
            'courrier_id'     => $courrier->id,
            'decision'        => 'rejete',
            'date_traitement' => now()->toDateString(),
            'traite_par'      => auth()->user()->name ?? 'gestionnaire',
            'motifs_rejet'    => $request->motifs_rejet,
            'date_rejet'      => $request->date_rejet ?? now()->toDateString(),
            'remarques_rejet' => $request->remarques_rejet,
            'envoyer_a'       => $request->envoyer_a ?? 'B.ORDRE',
        ]);
        $courrier->update(['status' => 'rejete']);

        return redirect()->route('traitement.index')
                         ->with('success', "Courrier {$courrier->numero_ordre}/{$courrier->annee} rejeté.");
    }

    public function traiteList()
    {
        $courriers = $this->filtreParRole(Courrier::traite()->with('traitements'))->latest()->paginate(20);
        return view('courriers.index', compact('courriers'))->with('titre', 'Courriers traités');
    }

    public function rejeteList()
    {
        $courriers = $this->filtreParRole(Courrier::rejete()->with('traitements'))->latest()->paginate(20);
        return view('courriers.index', compact('courriers'))->with('titre', 'Courriers rejetés');
    }

    private function filtreParRole($query)
    {
        $user      = auth()->user();
        $role      = $user?->role;
        $unite     = $user?->unite;
        $isAdmin   = session('admin_logged_in');
        $chefRoles = ['chef_service', 'chef_subdivision', 'chef_section'];

        if ($isAdmin) return $query;

        if (in_array($role, $chefRoles)) {
            return $query->where('assigned_role', $role)
                         ->where(function ($q) use ($unite) {
                             $q->whereNull('assigned_unit');
                             if ($unite) $q->orWhere('assigned_unit', $unite);
                         });
        }

        if ($role === 'gestionnaire') {
            return $query->where(function ($q) use ($unite) {
                $q->where('assigned_role', 'gestionnaire')
                  ->where(function ($q2) use ($unite) {
                      $q2->whereNull('assigned_unit');
                      if ($unite) $q2->orWhere('assigned_unit', $unite);
                  })
                  ->orWhereNull('assigned_role');
            });
        }

        return $query;
    }
}
