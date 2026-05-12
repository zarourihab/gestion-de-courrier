<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Traitement;
use Illuminate\Http\Request;

class TraitementController extends Controller
{
    private static array $docsLivres = [
        'Attestation', 'Remise gracieuse', 'Remboursement', 'CNI',
        'ATTESTATION TP EXO', 'Exonération', 'Dégrèvement', 'ATTESTATION TP',
        'ATTESTATION REVENU', 'Restitution', 'PPA',
    ];

    private static array $motifsRejet = [
        'INSUFFISANCE DE PAYEMENT',
        'ABSENCE DU DOSSIER PHYSIQUE',
        'MANQUE DE PIECES JUSTIFICATIVES',
        'DECLARATIONS MANQUENTES',
    ];

    public function index()
    {
        $courriers = Courrier::recu_gestionnaire()->with('traitements')->latest()->paginate(20);
        return view('traitement.index', compact('courriers'));
    }

    public function search(Request $request)
    {
        $courrier = null;

        if ($request->filled('numero_ordre')) {
            $courrier = Courrier::where('numero_ordre', $request->numero_ordre)
                                ->where('status', 'recu_gestionnaire')
                                ->first();
        }

        return view('traitement.search', compact('courrier'));
    }

    public function show($id)
    {
        $courrier = Courrier::with('traitements')->findOrFail($id);

        return view('traitement.show', [
            'courrier'     => $courrier,
            'docsLivres'   => self::$docsLivres,
            'motifsRejet'  => self::$motifsRejet,
            'destinations' => \App\Http\Controllers\CourrierController::$destinations,
        ]);
    }

    public function store(Request $request, $id)
    {
        $request->validate(['decision' => 'required|in:traite,rejete']);

        $courrier = Courrier::findOrFail($id);

        if ($request->decision === 'traite') {
            $request->validate(['envoyer_a' => 'required|string']);

            Traitement::create([
                'courrier_id'     => $courrier->id,
                'decision'        => 'traite',
                'date_traitement' => now()->toDateString(),
                'traite_par'      => auth()->user()->name ?? 'bac',
                'documents_livres'=> $request->documents_livres ?? [],
                'notes'           => $request->notes,
                'envoyer_a'       => $request->envoyer_a,
            ]);

            $courrier->update(['status' => 'traite', 'destination' => $request->envoyer_a]);

            return redirect()->route('traitement.show', $courrier->id)
                             ->with('success', "Courrier {$courrier->numero_ordre}/{$courrier->annee} traité et envoyé au {$request->envoyer_a}.");
        }

        // Rejet
        $request->validate(['motifs_rejet' => 'required|array|min:1']);

        Traitement::create([
            'courrier_id'    => $courrier->id,
            'decision'       => 'rejete',
            'date_traitement'=> now()->toDateString(),
            'traite_par'     => auth()->user()->name ?? 'bac',
            'motifs_rejet'   => $request->motifs_rejet,
            'date_rejet'     => $request->date_rejet ?? now()->toDateString(),
            'remarques_rejet'=> $request->remarques_rejet,
            'envoyer_a'      => $request->envoyer_a ?? 'B.ORDRE',
        ]);

        $courrier->update(['status' => 'rejete']);

        return redirect()->route('traitement.show', $courrier->id)
                         ->with('error', "Courrier {$courrier->numero_ordre}/{$courrier->annee} rejeté.");
    }

    // Listes
    public function traiteList()
    {
        $courriers = Courrier::traite()->with('traitements')->latest()->paginate(20);
        return view('courriers.index', compact('courriers'))->with('titre', 'Mon courrier traité');
    }

    public function rejeteList()
    {
        $courriers = Courrier::rejete()->with('traitements')->latest()->paginate(20);
        return view('courriers.index', compact('courriers'))->with('titre', 'Mon courrier rejeté');
    }

    public function listTraite($id) { return $this->traiteList(); }
    public function listRejete($id) { return $this->rejeteList(); }
}