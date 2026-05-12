<?php

namespace App\Http\Controllers;

use App\Models\Courrier;

class CourrierWorkflowController extends Controller
{

    public function sendToChefService($id)
    {
        $courrier = Courrier::findOrFail($id);

        $courrier->previous_role = 'accueil';

        $courrier->current_role = 'chef_service';

        $courrier->etat = 'envoye';

        $courrier->save();

        return back()->with('success', 'Envoyé au chef service');
    }

    public function sendToSubdivision($id)
    {
        $courrier = Courrier::findOrFail($id);

        $courrier->previous_role = 'chef_service';

        $courrier->current_role = 'chef_subdivision';

        $courrier->save();

        return back()->with('success', 'Envoyé subdivision');
    }

    public function sendToSection($id)
    {
        $courrier = Courrier::findOrFail($id);

        $courrier->previous_role = 'chef_subdivision';

        $courrier->current_role = 'chef_section';

        $courrier->save();

        return back()->with('success', 'Envoyé section');
    }

    public function sendToGestionnaire($id)
    {
        $courrier = Courrier::findOrFail($id);

        $courrier->previous_role = 'chef_section';

        $courrier->current_role = 'gestionnaire';

        $courrier->save();

        return back()->with('success', 'Envoyé gestionnaire');
    }

    public function retour($id)
    {
        $courrier = Courrier::findOrFail($id);

        $courrier->current_role =
            $courrier->previous_role;

        $courrier->etat = 'retour';

        $courrier->save();

        return back()->with('success', 'Courrier retourné');
    }
}