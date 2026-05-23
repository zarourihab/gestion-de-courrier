<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Parametre;
use Illuminate\Http\Request;

class AdminParametreController extends Controller
{
    // Generic list for a given type
    public function index(string $type)
    {
        $items = Parametre::where('type', $type)->orderBy('ordre')->orderBy('id')->get();
        return view('admin.parametres.index', compact('items', 'type'));
    }

    public function store(Request $request, string $type)
    {
        $request->validate(['valeur' => 'required|string|max:255']);

        $maxOrdre = Parametre::where('type', $type)->max('ordre') ?? 0;

        Parametre::create([
            'type'   => $type,
            'valeur' => strtoupper(trim($request->valeur)),
            'ordre'  => $maxOrdre + 1,
        ]);

        return back()->with('success', 'Valeur ajoutée.');
    }

    public function update(Request $request, string $type, $id)
    {
        $request->validate(['valeur' => 'required|string|max:255']);
        $item = Parametre::findOrFail($id);
        $item->update(['valeur' => strtoupper(trim($request->valeur))]);
        return back()->with('success', 'Valeur mise à jour.');
    }

    public function destroy(string $type, $id)
    {
        Parametre::findOrFail($id)->delete();
        return back()->with('success', 'Valeur supprimée.');
    }

    // ── Specific named routes ─────────────────────────────────────────────────
    public function typesCourrier()        { return $this->index('type_courrier'); }
    public function motifsRejet()          { return $this->index('motif_rejet'); }
    public function documentsLivres()      { return $this->index('document_livre'); }
    public function remarques()            { return $this->index('remarque'); }
    public function objets()               { return $this->index('objet'); }
}
