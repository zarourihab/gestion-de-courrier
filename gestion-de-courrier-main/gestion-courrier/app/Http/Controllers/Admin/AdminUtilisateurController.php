<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUtilisateurController extends Controller
{
    /**
     * Retourne toutes les unités organisées par type pour le formulaire utilisateur.
     * Permet de choisir l'unité précise selon le rôle.
     */
    private function destinations(): array
    {
        return \App\Http\Controllers\CourrierController::$destinations;
    }

    private function allUnites(): array
    {
        $cfg   = config('org_units');
        $units = [];
        foreach ($cfg as $type => $list) {
            $typeName = match($type) {
                'service'     => '👔 Services',
                'subdivision' => '🏢 Subdivisions',
                'section'     => '📁 Sections',
                'secteur'     => '📋 Secteurs / Bureaux',
                default       => $type,
            };
            $units[$typeName] = array_filter($list, fn($u) => !str_starts_with($u, '──'));
        }
        return $units;
    }

    public function index()
    {
        $users = User::orderBy('role')->orderBy('name')->get();
        return view('admin.utilisateurs.index', compact('users'));
    }

    public function create()
    {
        $destinations = $this->destinations();
        $allUnites    = $this->allUnites();
        return view('admin.utilisateurs.create', compact('destinations', 'allUnites'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role'     => 'nullable|string|in:admin,gestionnaire,accueil,chef_service,chef_subdivision,chef_section',
        ]);

        User::create([
            'name'           => $request->name,
            'email'          => $request->email,
            'password'       => Hash::make($request->password),
            'role'           => $request->role ?? 'accueil',
            'unite'          => $request->unite,
            'bureau_ordre'   => $request->bureau_ordre,
            'forcer_retrait' => $request->forcer_retrait == '1',
            'deuxieme_us'    => $request->deuxieme_us,
        ]);

        return redirect()->route('admin.utilisateurs.index')
                         ->with('success', "Utilisateur « {$request->name} » créé avec succès.");
    }

    public function edit($id)
    {
        $user         = User::findOrFail($id);
        $destinations = $this->destinations();
        $allUnites    = $this->allUnites();
        return view('admin.utilisateurs.edit', compact('user', 'destinations', 'allUnites'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role'  => 'nullable|string|in:admin,gestionnaire,accueil,chef_service,chef_subdivision,chef_section',
        ]);

        $data = [
            'name'           => $request->name,
            'email'          => $request->email,
            'role'           => $request->role ?? 'accueil',
            'unite'          => $request->unite,
            'bureau_ordre'   => $request->bureau_ordre,
            'forcer_retrait' => $request->forcer_retrait == '1',
            'deuxieme_us'    => $request->deuxieme_us,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6|confirmed']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.utilisateurs.index')
                         ->with('success', "Utilisateur mis à jour.");
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.utilisateurs.index')
                         ->with('success', "Utilisateur supprimé.");
    }
}
