<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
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

    public static array $impots = ['IS', 'TVA', 'IR', 'TP', 'TSC/TH'];

    // ── Dashboard ─────────────────────────────────────────────────────────────

    public function dashboard()
    {
        $stats = [
            'total'     => Courrier::count(),
            'attente'   => Courrier::enAttente()->count(),
            'traite'    => Courrier::traite()->count() + Courrier::archive()->count(),
            'rejete'    => Courrier::rejete()->count(),
        ];
        $recents = Courrier::latest()->take(10)->get();

        return view('dashboard', compact('stats', 'recents'));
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
            $query->where('status', $request->status);
        }

        if ($request->filled('type_courrier')) {
            $query->where('type_courrier', $request->type_courrier);
        }

        $courriers = $query->latest()->paginate(20)->withQueryString();

        return view('courriers.index', compact('courriers'));
    }
  
public function arrive()
{
    $courriers = Courrier::where('status', 'en_attente')->latest()->get();

    return view('courriers.arrive', compact('courriers'));
}


    public function archived(Request $request)
    {
        // Archives = courriers traités, rejetés OU retirés
        $query = Courrier::whereIn('status', ['traite', 'rejete', 'retrait'])->with('retrait');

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

    // ── Enregistrement ────────────────────────────────────────────────────────

    public function create()
    {
        return view('courriers.create', [
            'destinations'     => self::$destinations,
            'typesCourrier'    => self::$typesCourrier,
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
        return view('courriers.edit', [
            'courrier'         => $courrier,
            'destinations'     => self::$destinations,
            'typesCourrier'    => self::$typesCourrier,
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