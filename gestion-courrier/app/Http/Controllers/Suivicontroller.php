<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use Illuminate\Http\Request;

class SuiviController extends Controller
{
    public function index(Request $request)
    {
        $courrier = null;

        if ($request->filled('numero_ordre') && $request->filled('annee')) {
            $courrier = Courrier::where('numero_ordre', $request->numero_ordre)
                                ->where('annee', $request->annee)
                                ->with(['receptions', 'reaffectations', 'traitements', 'retrait'])
                                ->first();
        }

        return view('suivi.index', compact('courrier'));
    }

    public function show($id)
    {
        $courrier = Courrier::with(['receptions', 'reaffectations', 'traitements', 'retrait'])
                            ->findOrFail($id);
        return view('suivi.show', compact('courrier'));
    }
}