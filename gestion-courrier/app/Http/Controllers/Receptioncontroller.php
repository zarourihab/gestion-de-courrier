<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Reception;
use Illuminate\Http\Request;

class ReceptionController extends Controller
{
    /**
     * Liste des courriers en attente de réception (subdivision ou gestionnaire).
     */
    public function index()
    {
        $courriers = Courrier::whereIn('status', ['en_attente', 'reaffecte'])
                             ->with('receptions')
                             ->latest()
                             ->paginate(20);
        return view('reception.index', compact('courriers'));
    }

    /**
     * Recherche d'un courrier précis par numéro ordre / année.
     */
    public function search(Request $request)
    {
        $courrier = null;

        if ($request->filled('numero_ordre') && $request->filled('annee')) {
            $courrier = Courrier::where('numero_ordre', $request->numero_ordre)
                                ->where('annee', $request->annee)
                                ->with('receptions')
                                ->first();
        }

        return view('reception.search', compact('courrier'));
    }

    public function show($id)
    {
        $courrier = Courrier::with('receptions')->findOrFail($id);
        return view('reception.show', compact('courrier'));
    }

    /**
     * Confirmer la réception électronique d'un courrier.
     */
    public function confirmer(Request $request, $id)
    {
        $courrier = Courrier::findOrFail($id);

        // Déterminer le prochain statut selon l'étape courante
        $nextStatus = match($courrier->status) {
            'en_attente' => 'recu_subdivision',
            'reaffecte'  => 'recu_gestionnaire',
            default      => $courrier->status,
        };

        Reception::create([
            'courrier_id'       => $courrier->id,
            'date_reception'    => now()->toDateString(),
            'recu_par'          => auth()->user()->name ?? 'bac',
            'unite_structurelle'=> $courrier->destination,
        ]);

        $courrier->update(['status' => $nextStatus]);

        return redirect()->route('reception.show', $courrier->id)
                         ->with('success', 'Réception confirmée avec succès.');
    }

    /**
     * Annuler la dernière réception.
     */
    public function annuler($id)
    {
        $courrier = Courrier::findOrFail($id);

        $courrier->receptions()->latest()->first()?->delete();

        $prevStatus = match($courrier->status) {
            'recu_subdivision'  => 'en_attente',
            'recu_gestionnaire' => 'reaffecte',
            default             => $courrier->status,
        };

        $courrier->update(['status' => $prevStatus]);

        return redirect()->route('reception.index')
                         ->with('success', 'Réception annulée.');
    }
}