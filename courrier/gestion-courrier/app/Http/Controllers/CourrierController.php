<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use Illuminate\Http\Request;

class CourrierController extends Controller
{
    public function index()
    {
        $courriers = Courrier::all();
        return view('courriers.index', compact('courriers'));
    }

    public function create()
    {
        return view('courriers.create');
    }

    public function store(Request $request)
    {
        Courrier::create([
            'numero_ordre' => $request->numero_ordre,
            'annee' => $request->annee,
            'impot' => $request->impot,
            'destination' => $request->destination,
            'nom_prenom' => $request->nom_prenom,
            'cin' => $request->cin,
            'adresse' => $request->adresse,
            'ville' => $request->ville,
            'type_courrier' => $request->type_courrier,
            'date_reception' => $request->date_reception,
            'objet' => $request->objet,
            'status' => 'en_attente'
        ]);

        return redirect('/courriers');
    }

    // workflow
    public function valider($id)
    {
        $c = Courrier::findOrFail($id);
        $c->status = 'validé';
        $c->destination = 'Chef service';
        $c->save();

        return back();
    }

    public function reaffecter($id)
    {
        $c = Courrier::findOrFail($id);
        $c->status = 'réaffecté';
        $c->destination = 'Chef section';
        $c->save();

        return back();
    }

    public function traiter($id)
    {
        $c = Courrier::findOrFail($id);
        $c->status = 'traité';
        $c->destination = 'Gestionnaire';
        $c->save();

        return back();
    }

    public function cloturer($id)
    {
        $c = Courrier::findOrFail($id);
        $c->status = 'clôturé';
        $c->save();

        return back();
    }
}