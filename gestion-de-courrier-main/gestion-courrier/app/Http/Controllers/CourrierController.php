<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Parametre;
use Illuminate\Http\Request;
use Carbon\Carbon;

class CourrierController extends Controller
{
    // ── Constantes partagées ──────────────────────────────────────────────────

    public static array $destinations = [
        'SUB PART GUELIZ-TARGA-HM',
        'SUB PART AIN ITTI',
        'SUB PART GUÉLIZ-MED V',
        'SECTEUR DES PART TARGA',
        'SECTEUR CENTRE VILLE',
        'B.ORDRE',
    ];

    public static array $typesCourrier = [
        'ATTESTATION', 'RECLAMATION', 'DEMANDE', 'CORRESPONDANCE', 'RAPPORT',
    ];

    public static array $typesAttestation = [
        'ATTESTATION IPPA', 'ATTESTATION REVENU', 'ATTESTATION TP EXO', 'ATTESTATION TP',
    ];

    public static array $impots = ['IS', 'TVA', 'IR', 'TP', 'TSC/TH', 'Stylo'];

    // ── Dashboard ─────────────────────────────────────────────────────────────

    public function dashboard()
    {
        $user      = \Illuminate\Support\Facades\Auth::user();
        $role      = $user?->role;
        $unite     = $user?->unite;
        $chefRoles = ['chef_service', 'chef_subdivision', 'chef_section'];

        // Dashboard personnalisé pour les chefs
        if ($role && in_array($role, $chefRoles)) {
            $mesQuery = Courrier::where('assigned_role', $role)
                ->where(function ($q) use ($unite) {
                    $q->whereNull('assigned_unit');
                    if ($unite) {
                        $q->orWhere('assigned_unit', $unite);
                    }
                });

            $stats = [
                'total'    => (clone $mesQuery)->count(),
                'attente'  => (clone $mesQuery)->whereNotIn('status', ['traite', 'rejete', 'retrait'])->count(),
                'traite'   => (clone $mesQuery)->where('status', 'traite')->count(),
                'rejete'   => (clone $mesQuery)->where('status', 'rejete')->count(),
            ];

            $recents = (clone $mesQuery)
                ->whereNotIn('status', ['traite', 'rejete', 'retrait'])
                ->latest()
                ->take(10)
                ->get();

            $roleLabels = [
                'chef_service'     => 'Chef de Service',
                'chef_subdivision' => 'Chef de Subdivision',
                'chef_section'     => 'Chef de Section',
            ];
            $roleLabel = $roleLabels[$role] ?? $role;
            $roleIcon  = ['chef_service' => '👔', 'chef_subdivision' => '🏢', 'chef_section' => '📁'][$role] ?? '👤';

            return view('chef.dashboard', compact('stats', 'recents', 'roleLabel', 'roleIcon', 'unite'));
        }

        // Dashboard global pour accueil / gestionnaire / admin
        $stats = [
            'total'   => Courrier::count(),
            'attente' => Courrier::whereIn('status', [
                             'en_attente', 'recu_subdivision',
                             'reaffecte', 'recu_gestionnaire', 'en_cours',
                         ])->count(),
            'traite'  => Courrier::traite()->count() + Courrier::archive()->count(),
            'rejete'  => Courrier::rejete()->count(),
        ];
        $recents       = Courrier::latest()->take(10)->get();
        $typesCourrier = Parametre::where('type', 'type_courrier')->orderBy('ordre')->orderBy('id')->pluck('valeur')->toArray();

        return view('dashboard', compact('stats', 'recents', 'typesCourrier'));
    }

    // ── Liste / Recherche ─────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $query = Courrier::query();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($q2) use ($q) {
                $q2->where('nom_prenom', 'like', "%$q%")
                   ->orWhere('cin', 'like', "%$q%")
                   ->orWhere('numero_ordre', 'like', "%$q%")
                   ->orWhere('objet', 'like', "%$q%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'en_attente') {
                $query->whereIn('status', ['en_attente', 'en_cours']);
            } elseif (in_array($request->status, ['traite', 'retrait'])) {
                $query->whereIn('status', ['traite', 'retrait']);
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->filled('type_courrier')) {
            $query->where('type_courrier', $request->type_courrier);
        }

        $courriers = $query->latest()->paginate(20)->withQueryString();

        return view('courriers.index', compact('courriers'));
    }
  
public function arrive(Request $request)
{
    $user      = \Illuminate\Support\Facades\Auth::user();
    $role      = $user?->role;
    $unite     = $user?->unite;
    $isAdmin   = session('admin_logged_in');
    $chefRoles = ['chef_service', 'chef_subdivision', 'chef_section'];

    $query = Courrier::with('receptions');

    if ($isAdmin) {
        // Admin : voit tout
        $query->whereIn('status', ['en_attente', 'reaffecte']);

    } elseif ($role === 'gestionnaire') {
        // Gestionnaire : courriers en_attente sans affectation + réaffectés vers lui
        $query->where(function ($q) use ($unite) {
            $q->where(function ($q2) {
                $q2->where('status', 'en_attente')->whereNull('assigned_role');
            })->orWhere(function ($q2) use ($unite) {
                $q2->where('status', 'reaffecte')
                   ->where('assigned_role', 'gestionnaire')
                   ->where(function ($q3) use ($unite) {
                       $q3->whereNull('assigned_unit');
                       if ($unite) $q3->orWhere('assigned_unit', $unite);
                   });
            });
        });

    } elseif (in_array($role, $chefRoles)) {
        // Chef : seulement les courriers réaffectés vers son rôle et son unité
        $query->where('status', 'reaffecte')
              ->where('assigned_role', $role)
              ->where(function ($q) use ($unite) {
                  $q->whereNull('assigned_unit');
                  if ($unite) $q->orWhere('assigned_unit', $unite);
              });

    } else {
        // Accueil / autre : courriers en_attente non encore affectés
        $query->where('status', 'en_attente')->whereNull('assigned_role');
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

    $courriers = $query->latest()->get();
    return view('courriers.arrive', compact('courriers'));
}


    public function archived(Request $request)
    {
        $user      = \Illuminate\Support\Facades\Auth::user();
        $role      = $user?->role;
        $unite     = $user?->unite;
        $isAdmin   = session('admin_logged_in');
        $chefRoles = ['chef_service', 'chef_subdivision', 'chef_section'];

        $query = Courrier::whereIn('status', ['traite', 'retrait'])->with('retrait');

        if (!$isAdmin) {
            if (in_array($role, $chefRoles)) {
                // Chef : seulement les courriers traités qu'il a reçus (assigned à son rôle/unité)
                $query->where('assigned_role', $role)
                      ->where(function ($q) use ($unite) {
                          $q->whereNull('assigned_unit');
                          if ($unite) $q->orWhere('assigned_unit', $unite);
                      });
            } elseif ($role === 'gestionnaire') {
                // Gestionnaire : courriers traités qui lui étaient affectés
                $query->where(function ($q) use ($unite) {
                    $q->where('assigned_role', 'gestionnaire')
                      ->where(function ($q2) use ($unite) {
                          $q2->whereNull('assigned_unit');
                          if ($unite) $q2->orWhere('assigned_unit', $unite);
                      });
                });
            }
        }

        if ($request->filled('numero_ordre')) {
            $query->where('numero_ordre', $request->numero_ordre);
        }
        if ($request->filled('annee')) {
            $query->where('annee', $request->annee);
        }
        if ($request->filled('nom_prenom')) {
            $query->where('nom_prenom', 'like', '%' . $request->nom_prenom . '%');
        }
        if ($request->filled('date_debut')) {
            $query->whereDate('date_reception', '>=', $request->date_debut);
        }
        if ($request->filled('date_fin')) {
            $query->whereDate('date_reception', '<=', $request->date_fin);
        }

        $courriers = $query->latest()->get();
        return view('courriers.archive', compact('courriers'));
    }

    // ── Recherche AJAX contribuable (avec suivi complet) ──────────────────────

    public function searchContribuable(Request $request)
    {
        $q = trim($request->get('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }

        $courriers = Courrier::where(function ($query) use ($q) {
                $query->where('cin', 'like', "%{$q}%")
                      ->orWhere('nom_prenom', 'like', "%{$q}%");
            })
            ->with(['receptions', 'reaffectations', 'traitements', 'retrait'])
            ->latest()
            ->get();

        // Grouper par contribuable unique (CIN ou nom)
        $grouped = $courriers->groupBy(function ($item) {
            return strtoupper(trim($item->cin ?: $item->nom_prenom));
        });

        $results = $grouped->map(function ($group) {
            $latest = $group->first();
            return [
                'cin'         => $latest->cin,
                'nom_prenom'  => $latest->nom_prenom,
                'adresse'     => $latest->adresse,
                'ville'       => $latest->ville,
                'identifiant' => $latest->identifiant,
                'courriers'   => $group->map(function ($c) {
                    return [
                        'id'             => $c->id,
                        'numero_ordre'   => $c->numero_ordre,
                        'annee'          => $c->annee,
                        'type_courrier'  => $c->type_courrier,
                        'destination'    => $c->destination,
                        'status'         => $c->status,
                        'status_label'   => $c->statusLabel(),
                        'status_badge'   => $c->statusBadgeClass(),
                        'date_reception' => $c->date_reception?->format('d/m/Y'),
                        'receptions'     => $c->receptions->map(fn($r) => [
                            'date'  => \Carbon\Carbon::parse($r->date_reception)->format('d/m/Y'),
                            'par'   => $r->recu_par,
                            'unite' => $r->unite_structurelle,
                        ])->values(),
                        'reaffectations' => $c->reaffectations->map(fn($ra) => [
                            'date'     => \Carbon\Carbon::parse($ra->date_reaffectation)->format('d/m/Y'),
                            'par'      => $ra->reaffecte_par,
                            'ancienne' => $ra->ancienne_affectation,
                            'nouvelle' => $ra->nouvelle_affectation,
                        ])->values(),
                        'traitements'    => $c->traitements->map(fn($t) => [
                            'date'      => \Carbon\Carbon::parse($t->date_traitement)->format('d/m/Y'),
                            'decision'  => $t->decision,
                            'par'       => $t->traite_par,
                            'notes'     => $t->notes,
                            'envoyer_a' => $t->envoyer_a,
                            'motifs'    => $t->motifs_rejet,
                        ])->values(),
                        'retrait'        => $c->retrait ? [
                            'date' => \Carbon\Carbon::parse($c->retrait->date_retrait)->format('d/m/Y'),
                            'par'  => $c->retrait->livre_par ?? '',
                            'mode' => $c->retrait->par_poste ? 'Par poste'
                                    : ($c->retrait->mandataire_nom ? 'Mandataire : ' . $c->retrait->mandataire_nom
                                    : 'À l\'intéressé'),
                        ] : null,
                    ];
                })->values()->all(),
            ];
        })->take(8)->values();

        return response()->json($results);
    }

    // ── Enregistrement ────────────────────────────────────────────────────────

    public function create()
    {
        $typesDB = Parametre::valeurs('type_courrier');
        return view('courriers.create', [
            'destinations'     => self::$destinations,
            'typesCourrier'    => $typesDB ?: self::$typesCourrier,
            'typesAttestation' => self::$typesAttestation,
            'impots'           => self::$impots,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom_prenom'    => 'required|string|max:255',
            'type_courrier' => 'required|string',
            'destination'   => 'required|string',
        ]);

        // ── Contrôle doublon exact ─────────────────────────────────────────────
        // Doublon = même CIN + même type de courrier + même année
        if (!empty($request->cin)) {
            $doublon = Courrier::where('cin', strtoupper($request->cin))
                ->where('type_courrier', $request->type_courrier)
                ->where('annee', now()->year)
                ->first();

            if ($doublon) {
                return back()
                    ->withInput()
                    ->with('doublon', $doublon)
                    ->withErrors([
                        'cin' => "Un courrier « {$request->type_courrier} » pour ce CIN existe déjà cette année (N° {$doublon->numero_ordre}/{$doublon->annee}).",
                    ]);
            }
        }

        // Contrôle doublon par nom exact (sans CIN)
        if (empty($request->cin)) {
            $doublonNom = Courrier::whereRaw('UPPER(nom_prenom) = ?', [strtoupper($request->nom_prenom)])
                ->where('type_courrier', $request->type_courrier)
                ->where('annee', now()->year)
                ->first();

            if ($doublonNom) {
                return back()
                    ->withInput()
                    ->with('doublon', $doublonNom)
                    ->withErrors([
                        'nom_prenom' => "Un courrier « {$request->type_courrier} » pour ce contribuable existe déjà cette année (N° {$doublonNom->numero_ordre}/{$doublonNom->annee}).",
                    ]);
            }
        }

        $courrier = Courrier::create([
            'numero_ordre'      => Courrier::nextNumeroOrdre(),
            'annee'             => now()->year,
            'identifiant'       => $request->identifiant,
            'impot'             => $request->impot ?? 'Non Identifié',
            'destination'       => $request->destination,
            'nom_prenom'        => strtoupper($request->nom_prenom),
            'cin'               => strtoupper($request->cin ?? ''),
            'adresse'           => strtoupper($request->adresse ?? ''),
            'ville'             => strtoupper($request->ville ?? ''),
            'type_courrier'     => $request->type_courrier,
            'type_attestation'  => $request->type_attestation,
            'impots_concernes'  => $request->impots_concernes ?? [],
            'annees_concernees' => $request->annees_concernees ?? [],
            'objet'             => strtoupper($request->objet ?? ''),
            'remarque'          => $request->remarque,
            'reponse_au'        => $request->reponse_au,
            'date_reception'    => now()->toDateString(),
            'status'            => 'en_attente',
        ]);

        return redirect()->route('courriers.recu', $courrier->id)
                         ->with('success', "Courrier N° {$courrier->numero_ordre}/{$courrier->annee} enregistré avec succès.");
    }

    public function show($id)
    {
        $courrier = Courrier::with(['receptions','reaffectations','traitements','retrait'])->findOrFail($id);
        return view('courriers.show', compact('courrier'));
    }

    public function recu($id)
    {
        $courrier = Courrier::findOrFail($id);
        return view('courriers.recu', compact('courrier'));
    }

    public function edit($id)
    {
        $courrier = Courrier::findOrFail($id);
        $typesDB  = Parametre::valeurs('type_courrier');
        return view('courriers.edit', [
            'courrier'         => $courrier,
            'destinations'     => self::$destinations,
            'typesCourrier'    => $typesDB ?: self::$typesCourrier,
            'typesAttestation' => self::$typesAttestation,
            'impots'           => self::$impots,
        ]);
    }

    public function update(Request $request, $id)
    {
        $courrier = Courrier::findOrFail($id);
        $request->validate(['nom_prenom' => 'required|string|max:255']);

        $courrier->update([
            'identifiant'       => $request->identifiant,
            'impot'             => $request->impot,
            'destination'       => $request->destination,
            'nom_prenom'        => strtoupper($request->nom_prenom),
            'cin'               => strtoupper($request->cin ?? ''),
            'adresse'           => strtoupper($request->adresse ?? ''),
            'ville'             => strtoupper($request->ville ?? ''),
            'type_courrier'     => $request->type_courrier,
            'type_attestation'  => $request->type_attestation,
            'impots_concernes'  => $request->impots_concernes ?? [],
            'annees_concernees' => $request->annees_concernees ?? [],
            'objet'             => strtoupper($request->objet ?? ''),
            'remarque'          => $request->remarque,
        ]);

        return redirect()->route('courriers.show', $courrier->id)
                         ->with('success', 'Courrier mis à jour.');
    }

    public function destroy($id)
    {
        $courrier = Courrier::findOrFail($id);
        $courrier->delete();
        return redirect()->route('courriers.index')->with('success', 'Courrier supprimé.');
    }

    public function annulerReception($id)
    {
        $courrier = Courrier::findOrFail($id);
        if ($courrier->status === 'recu_subdivision') {
            $courrier->receptions()->latest()->first()?->delete();
            $courrier->update(['status' => 'en_attente']);
        }
        return redirect()->route('reception.index')->with('success', 'Réception annulée.');
    }
}