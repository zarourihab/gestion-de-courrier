<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Courrier;
use App\Models\Parametre;
use Illuminate\Http\Request;

class AdminCourriersController extends Controller
{
    private static array $statuses = [
        'en_attente'        => 'En attente',
        'recu_subdivision'  => 'Reçu (Subdivision)',
        'reaffecte'         => 'Réaffecté',
        'recu_gestionnaire' => 'Reçu (Gestionnaire)',
        'en_cours'          => 'En cours',
        'traite'            => 'Traité',
        'rejete'            => 'Rejeté',
        'retrait'           => 'Archivé / Retiré',
    ];

    public function index(Request $request)
    {
        $query = Courrier::query()->orderByDesc('annee')->orderByDesc('numero_ordre');

        if ($q = $request->input('q')) {
            $query->where(function ($sub) use ($q) {
                $sub->where('nom_prenom',    'like', "%{$q}%")
                    ->orWhere('cin',         'like', "%{$q}%")
                    ->orWhere('numero_ordre','like', "%{$q}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($annee = $request->input('annee')) {
            $query->where('annee', $annee);
        }

        if ($type = $request->input('type_courrier')) {
            $query->where('type_courrier', $type);
        }

        $courriers = $query->paginate(20)->withQueryString();
        $statuses  = self::$statuses;
        $types     = Parametre::where('type', 'type_courrier')->orderBy('ordre')->orderBy('id')->get();
        $annees    = Courrier::selectRaw('DISTINCT annee')->orderByDesc('annee')->pluck('annee');

        return view('admin.courriers.index', compact('courriers', 'statuses', 'types', 'annees'));
    }

    public function edit($id)
    {
        $courrier      = Courrier::findOrFail($id);
        $types         = Parametre::where('type', 'type_courrier')->orderBy('ordre')->orderBy('id')->get();
        $objets        = Parametre::where('type', 'objet')->orderBy('ordre')->orderBy('id')->get();
        $remarques     = Parametre::where('type', 'remarque')->orderBy('ordre')->orderBy('id')->get();
        $docLivres     = Parametre::where('type', 'document_livre')->orderBy('ordre')->orderBy('id')->get();
        $motifsRejet   = Parametre::where('type', 'motif_rejet')->orderBy('ordre')->orderBy('id')->get();
        $statuses      = self::$statuses;

        return view('admin.courriers.edit', compact(
            'courrier', 'types', 'objets', 'remarques', 'docLivres', 'motifsRejet', 'statuses'
        ));
    }

    public function update(Request $request, $id)
    {
        $courrier = Courrier::findOrFail($id);

        $request->validate([
            'nom_prenom'    => 'required|string|max:255',
            'cin'           => 'nullable|string|max:50',
            'adresse'       => 'nullable|string|max:255',
            'ville'         => 'nullable|string|max:100',
            'type_courrier' => 'nullable|string|max:100',
            'objet'         => 'nullable|string|max:255',
            'remarque'      => 'nullable|string|max:255',
            'status'        => 'nullable|string|in:' . implode(',', array_keys(self::$statuses)),
            'destination'   => 'nullable|string|max:255',
            'assigned_role' => 'nullable|string|max:100',
            'assigned_unit' => 'nullable|string|max:255',
        ]);

        $courrier->update([
            'nom_prenom'    => $request->input('nom_prenom'),
            'cin'           => $request->input('cin'),
            'adresse'       => $request->input('adresse'),
            'ville'         => $request->input('ville'),
            'type_courrier' => $request->input('type_courrier'),
            'objet'         => $request->input('objet'),
            'remarque'      => $request->input('remarque'),
            'status'        => $request->input('status'),
            'destination'   => $request->input('destination'),
            'assigned_role' => $request->input('assigned_role') ?: null,
            'assigned_unit' => $request->input('assigned_unit'),
        ]);

        return redirect()->route('admin.courriers.index')->with('success', 'Courrier mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $courrier = Courrier::findOrFail($id);
        $courrier->delete();

        return redirect()->route('admin.courriers.index')->with('success', 'Courrier supprimé avec succès.');
    }

    public function resetStatus($id)
    {
        $courrier = Courrier::findOrFail($id);
        $courrier->update([
            'status'        => 'en_attente',
            'assigned_role' => null,
            'assigned_unit' => null,
        ]);

        return redirect()->back()->with('success', 'Statut du courrier réinitialisé.');
    }
}
