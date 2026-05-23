<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\Reception;
use Illuminate\Http\Request;

class ReceptionController extends Controller
{
    public function index(Request $request)
    {
        // Uniquement les courriers en attente de première réception
        $query = Courrier::where('status', 'en_attente')->with('receptions');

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
        return view('courriers.reception', compact('courriers'));
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }

    public function show($id)
    {
        $courrier  = Courrier::with('receptions')->findOrFail($id);
        $courriers = collect([$courrier]);
        return view('courriers.reception', compact('courriers'));
    }

    public function confirmer(Request $request, $id)
    {
        $courrier = Courrier::findOrFail($id);

        // Transition de statut
        $nextStatus = match($courrier->status) {
            'en_attente' => 'recu_subdivision',
            'reaffecte'  => 'recu_gestionnaire',
            default      => 'recu_subdivision',
        };

        Reception::create([
            'courrier_id'        => $courrier->id,
            'date_reception'     => now()->toDateString(),
            'recu_par'           => auth()->user()->name ?? 'BAC',
            'unite_structurelle' => $courrier->destination,
        ]);

        $courrier->update(['status' => $nextStatus]);

        return redirect()->route('courriers.arrive')
                         ->with('success', "Réception confirmée pour le courrier N° {$courrier->numero_ordre}/{$courrier->annee}.");
    }

    public function confirmerMultiple(Request $request)
    {
        $request->validate([
            'ids'   => 'required|array|min:1',
            'ids.*' => 'integer|exists:courriers,id',
        ]);

        $confirmed = 0;

        foreach ($request->ids as $id) {
            $courrier = Courrier::find($id);
            if (!$courrier) continue;

            $nextStatus = match($courrier->status) {
                'en_attente' => 'recu_subdivision',
                'reaffecte'  => 'recu_gestionnaire',
                default      => null,
            };

            if (!$nextStatus) continue;

            Reception::create([
                'courrier_id'        => $courrier->id,
                'date_reception'     => now()->toDateString(),
                'recu_par'           => auth()->user()->name ?? 'BAC',
                'unite_structurelle' => $courrier->destination,
            ]);

            $courrier->update(['status' => $nextStatus]);
            $confirmed++;
        }

        return redirect()->route('courriers.arrive')
            ->with('success', "{$confirmed} courrier(s) confirmé(s) avec succès.");
    }

    public function annuler($id)
    {
        $courrier = Courrier::findOrFail($id);
        $courrier->receptions()->latest()->first()?->delete();

        $prevStatus = match($courrier->status) {
            'recu_subdivision'  => 'en_attente',
            'recu_gestionnaire' => 'reaffecte',
            default             => 'en_attente',
        };

        $courrier->update(['status' => $prevStatus]);
        return redirect()->route('courriers.arrive')->with('success', 'Réception annulée.');
    }
}
